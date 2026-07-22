<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * Schedule model (a saved combination of sections)
 */
class Schedule
{
    /** @var Section[] */
    public array $sections = [];

    public function __construct(
        public ?int $id = null,
        public int $userId = 0,
        public ?string $name = null,
        public float $score = 0.0,
        public array $metadata = [],
        public bool $isFavorite = false,
        public ?string $shareToken = null,
        public bool $isPublic = false,
        public ?string $createdAt = null,
    ) {}

    /**
     * Find schedule by ID
     */
    public static function find(int $id): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM schedules WHERE id = ?',
            [$id]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find schedule with sections loaded
     */
    public static function findWithSections(int $id): ?self
    {
        $schedule = self::find($id);
        if ($schedule) {
            $schedule->loadSections();
        }
        return $schedule;
    }

    /**
     * Find schedule by share token (for public view)
     */
    public static function findByShareToken(string $token): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM schedules WHERE share_token = ? AND is_public = 1',
            [$token]
        );

        if (!$row) {
            return null;
        }

        $schedule = self::fromArray($row);
        $schedule->loadSections();
        return $schedule;
    }

    /**
     * Find all schedules for a user
     * @return self[]
     */
    public static function findByUserId(int $userId, bool $favoritesOnly = false): array
    {
        $sql = 'SELECT * FROM schedules WHERE user_id = ?';
        $params = [$userId];

        if ($favoritesOnly) {
            $sql .= ' AND is_favorite = 1';
        }

        $sql .= ' ORDER BY score DESC, created_at DESC';

        $rows = Connection::query($sql, $params);

        return array_map(fn($row) => self::fromArray($row), $rows);
    }

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        $metadata = $data['metadata'] ?? '{}';
        if (is_string($metadata)) {
            $metadata = json_decode($metadata, true) ?? [];
        }

        return new self(
            id: (int) ($data['id'] ?? 0),
            userId: (int) ($data['user_id'] ?? 0),
            name: $data['name'] ?? null,
            score: (float) ($data['score'] ?? 0.0),
            metadata: $metadata,
            isFavorite: (bool) ($data['is_favorite'] ?? false),
            shareToken: $data['share_token'] ?? null,
            isPublic: (bool) ($data['is_public'] ?? false),
            createdAt: $data['created_at'] ?? null,
        );
    }

    /**
     * Save schedule
     */
    public function save(): bool
    {
        if ($this->id === null) {
            return $this->insert();
        }
        return $this->update();
    }

    /**
     * Insert new schedule with sections
     */
    private function insert(): bool
    {
        Connection::beginTransaction();

        try {
            Connection::execute(
                'INSERT INTO schedules (user_id, name, score, metadata, is_favorite) 
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $this->userId,
                    $this->name,
                    $this->score,
                    json_encode($this->metadata),
                    $this->isFavorite ? 1 : 0,
                ]
            );

            $this->id = Connection::lastInsertId();

            // Save section associations
            foreach ($this->sections as $section) {
                Connection::execute(
                    'INSERT INTO schedule_sections (schedule_id, section_id) VALUES (?, ?)',
                    [$this->id, $section->id]
                );
            }

            Connection::commit();
            return $this->id > 0;
        } catch (\Exception $e) {
            Connection::rollback();
            throw $e;
        }
    }

    /**
     * Update existing schedule
     */
    private function update(): bool
    {
        return Connection::execute(
            'UPDATE schedules SET name = ?, score = ?, metadata = ?, is_favorite = ? 
             WHERE id = ?',
            [
                $this->name,
                $this->score,
                json_encode($this->metadata),
                $this->isFavorite ? 1 : 0,
                $this->id,
            ]
        ) > 0;
    }

    /**
     * Delete schedule
     */
    public function delete(): bool
    {
        if ($this->id === null) {
            return false;
        }

        return Connection::execute(
            'DELETE FROM schedules WHERE id = ?',
            [$this->id]
        ) > 0;
    }

    /**
     * Toggle favorite status
     */
    public function toggleFavorite(): bool
    {
        $this->isFavorite = !$this->isFavorite;
        return $this->update();
    }

    /**
     * Load sections for this schedule
     */
    public function loadSections(): void
    {
        if ($this->id === null) {
            return;
        }

        $rows = Connection::query(
            'SELECT s.*, c.code as course_code, c.name as course_name, c.color as course_color
             FROM sections s
             JOIN schedule_sections ss ON s.id = ss.section_id
             JOIN courses c ON s.course_id = c.id
             WHERE ss.schedule_id = ?
             ORDER BY c.code, s.section_code',
            [$this->id]
        );

        $this->sections = [];
        foreach ($rows as $row) {
            $section = Section::fromArray($row);
            $section->course = new Course(
                id: (int) $row['course_id'],
                code: $row['course_code'],
                name: $row['course_name'],
                color: $row['course_color'],
            );
            $section->loadTimes();
            $this->sections[] = $section;
        }
    }

    /**
     * Get all time slots from all sections
     * @return \App\Scheduler\TimeSlot[]
     */
    public function getAllTimeSlots(): array
    {
        $slots = [];
        foreach ($this->sections as $section) {
            foreach ($section->getTimes() as $time) {
                $slots[] = new \App\Scheduler\TimeSlot(
                    dayOfWeek: $time->dayOfWeek,
                    startMinutes: $time->getStartMinutes(),
                    endMinutes: $time->getEndMinutes(),
                    sectionId: $section->id ?? 0,
                );
            }
        }
        return $slots;
    }

    /**
     * Get time slots grouped by day
     * @return array<int, \App\Scheduler\TimeSlot[]>
     */
    public function getTimeSlotsByDay(): array
    {
        $grouped = [];
        foreach ($this->getAllTimeSlots() as $slot) {
            $grouped[$slot->dayOfWeek][] = $slot;
        }
        ksort($grouped);
        return $grouped;
    }

    /**
     * Generate a unique share token for public access
     */
    public function generateShareToken(): string
    {
        $this->shareToken = bin2hex(random_bytes(16));
        $this->isPublic = true;
        
        Connection::execute(
            'UPDATE schedules SET share_token = ?, is_public = 1 WHERE id = ?',
            [$this->shareToken, $this->id]
        );
        
        return $this->shareToken;
    }

    /**
     * Toggle public sharing status
     */
    public function togglePublic(): bool
    {
        $this->isPublic = !$this->isPublic;
        
        // Generate token if making public for first time
        if ($this->isPublic && !$this->shareToken) {
            $this->shareToken = bin2hex(random_bytes(16));
        }
        
        Connection::execute(
            'UPDATE schedules SET share_token = ?, is_public = ? WHERE id = ?',
            [$this->shareToken, $this->isPublic ? 1 : 0, $this->id]
        );
        
        return $this->isPublic;
    }

    /**
     * Get the public share URL
     */
    public function getShareUrl(): ?string
    {
        if (!$this->shareToken || !$this->isPublic) {
            return null;
        }
        return '/shared/' . $this->shareToken;
    }

    /**
     * Convert to array for JSON
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'name' => $this->name,
            'score' => $this->score,
            'metadata' => $this->metadata,
            'is_favorite' => $this->isFavorite,
            'share_token' => $this->shareToken,
            'is_public' => $this->isPublic,
            'share_url' => $this->getShareUrl(),
            'created_at' => $this->createdAt,
            'sections' => array_map(fn($s) => $s->toArray(), $this->sections),
        ];
    }
}
