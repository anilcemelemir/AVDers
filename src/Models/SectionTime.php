<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * Section time model (specific day/time for a section)
 */
class SectionTime
{
    public const DAYS = [
        1 => 'monday',
        2 => 'tuesday',
        3 => 'wednesday',
        4 => 'thursday',
        5 => 'friday',
        6 => 'saturday',
        7 => 'sunday',
    ];

    public function __construct(
        public ?int $id = null,
        public int $sectionId = 0,
        public int $dayOfWeek = 1,
        public string $startTime = '09:00:00',
        public string $endTime = '10:00:00',
    ) {}

    /**
     * Find time by ID
     */
    public static function find(int $id): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM section_times WHERE id = ?',
            [$id]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find all times for a section
     * @return self[]
     */
    public static function findBySectionId(int $sectionId): array
    {
        $rows = Connection::query(
            'SELECT * FROM section_times WHERE section_id = ? ORDER BY day_of_week, start_time',
            [$sectionId]
        );

        return array_map(fn($row) => self::fromArray($row), $rows);
    }

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            sectionId: (int) ($data['section_id'] ?? 0),
            dayOfWeek: (int) ($data['day_of_week'] ?? 1),
            startTime: $data['start_time'] ?? '09:00:00',
            endTime: $data['end_time'] ?? '10:00:00',
        );
    }

    /**
     * Save time
     */
    public function save(): bool
    {
        if ($this->id === null) {
            return $this->insert();
        }
        return $this->update();
    }

    /**
     * Insert new time
     */
    private function insert(): bool
    {
        Connection::execute(
            'INSERT INTO section_times (section_id, day_of_week, start_time, end_time) 
             VALUES (?, ?, ?, ?)',
            [
                $this->sectionId,
                $this->dayOfWeek,
                $this->startTime,
                $this->endTime,
            ]
        );

        $this->id = Connection::lastInsertId();
        return $this->id > 0;
    }

    /**
     * Update existing time
     */
    private function update(): bool
    {
        return Connection::execute(
            'UPDATE section_times SET day_of_week = ?, start_time = ?, end_time = ? 
             WHERE id = ?',
            [
                $this->dayOfWeek,
                $this->startTime,
                $this->endTime,
                $this->id,
            ]
        ) > 0;
    }

    /**
     * Delete time
     */
    public function delete(): bool
    {
        if ($this->id === null) {
            return false;
        }

        return Connection::execute(
            'DELETE FROM section_times WHERE id = ?',
            [$this->id]
        ) > 0;
    }

    /**
     * Get start time as minutes from midnight
     */
    public function getStartMinutes(): int
    {
        return $this->timeToMinutes($this->startTime);
    }

    /**
     * Get end time as minutes from midnight
     */
    public function getEndMinutes(): int
    {
        return $this->timeToMinutes($this->endTime);
    }

    /**
     * Get duration in minutes
     */
    public function getDurationMinutes(): int
    {
        return $this->getEndMinutes() - $this->getStartMinutes();
    }

    /**
     * Get day name (localized key)
     */
    public function getDayKey(): string
    {
        return 'day.' . (self::DAYS[$this->dayOfWeek] ?? 'monday');
    }

    /**
     * Get formatted time range (e.g., "09:00 - 10:30")
     */
    public function getTimeRange(): string
    {
        return substr($this->startTime, 0, 5) . ' - ' . substr($this->endTime, 0, 5);
    }

    /**
     * Check if this time overlaps with another
     */
    public function overlapsWith(SectionTime $other): bool
    {
        // Different days = no overlap
        if ($this->dayOfWeek !== $other->dayOfWeek) {
            return false;
        }

        $thisStart = $this->getStartMinutes();
        $thisEnd = $this->getEndMinutes();
        $otherStart = $other->getStartMinutes();
        $otherEnd = $other->getEndMinutes();

        // Check for time overlap on same day
        return !($thisEnd <= $otherStart || $thisStart >= $otherEnd);
    }

    /**
     * Convert HH:MM:SS to minutes
     */
    private function timeToMinutes(string $time): int
    {
        $parts = explode(':', $time);
        return (int) $parts[0] * 60 + (int) ($parts[1] ?? 0);
    }

    /**
     * Convert to array for JSON
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'section_id' => $this->sectionId,
            'day_of_week' => $this->dayOfWeek,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'day_name' => self::DAYS[$this->dayOfWeek] ?? 'monday',
        ];
    }
}
