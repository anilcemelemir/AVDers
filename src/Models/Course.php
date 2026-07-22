<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * Course model
 */
class Course
{
    /** @var Section[] */
    public array $sections = [];

    public function __construct(
        public ?int $id = null,
        public int $userId = 0,
        public string $code = '',
        public string $name = '',
        public int $credits = 3,
        public string $color = '#3B82F6',
        public bool $isRequired = true,
        public ?string $createdAt = null,
    ) {}

    /**
     * Find course by ID
     */
    public static function find(int $id): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM courses WHERE id = ?',
            [$id]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find all courses for a user
     * @return self[]
     */
    public static function findByUserId(int $userId): array
    {
        $rows = Connection::query(
            'SELECT * FROM courses WHERE user_id = ? ORDER BY code',
            [$userId]
        );

        return array_map(fn($row) => self::fromArray($row), $rows);
    }

    /**
     * Find courses with sections loaded
     * @return self[]
     */
    public static function findWithSections(int $userId): array
    {
        $courses = self::findByUserId($userId);
        
        foreach ($courses as $course) {
            $course->loadSections();
        }

        return $courses;
    }

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            userId: (int) ($data['user_id'] ?? 0),
            code: $data['code'] ?? '',
            name: $data['name'] ?? '',
            credits: (int) ($data['credits'] ?? 3),
            color: $data['color'] ?? '#3B82F6',
            isRequired: (bool) ($data['is_required'] ?? true),
            createdAt: $data['created_at'] ?? null,
        );
    }

    /**
     * Save course
     */
    public function save(): bool
    {
        if ($this->id === null) {
            return $this->insert();
        }
        return $this->update();
    }

    /**
     * Insert new course
     */
    private function insert(): bool
    {
        Connection::execute(
            'INSERT INTO courses (user_id, code, name, credits, color, is_required) 
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $this->userId,
                $this->code,
                $this->name,
                $this->credits,
                $this->color,
                $this->isRequired ? 1 : 0,
            ]
        );

        $this->id = Connection::lastInsertId();
        return $this->id > 0;
    }

    /**
     * Update existing course
     */
    private function update(): bool
    {
        return Connection::execute(
            'UPDATE courses SET code = ?, name = ?, credits = ?, color = ?, is_required = ? 
             WHERE id = ?',
            [
                $this->code,
                $this->name,
                $this->credits,
                $this->color,
                $this->isRequired ? 1 : 0,
                $this->id,
            ]
        ) > 0;
    }

    /**
     * Delete course (cascades to sections)
     */
    public function delete(): bool
    {
        if ($this->id === null) {
            return false;
        }

        return Connection::execute(
            'DELETE FROM courses WHERE id = ?',
            [$this->id]
        ) > 0;
    }

    /**
     * Load sections for this course
     */
    public function loadSections(): void
    {
        if ($this->id !== null) {
            $this->sections = Section::findByCourseId($this->id);
        }
    }

    /**
     * Get sections (loads if not loaded)
     * @return Section[]
     */
    public function getSections(): array
    {
        if (empty($this->sections) && $this->id !== null) {
            $this->loadSections();
        }
        return $this->sections;
    }

    /**
     * Convert to array for JSON
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'code' => $this->code,
            'name' => $this->name,
            'credits' => $this->credits,
            'color' => $this->color,
            'is_required' => $this->isRequired,
            'sections' => array_map(fn($s) => $s->toArray(), $this->sections),
        ];
    }
}
