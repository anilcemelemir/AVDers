<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * Section model (a specific class time/instructor for a course)
 */
class Section
{
    /** @var SectionTime[] */
    public array $times = [];

    /** @var Course|null */
    public ?Course $course = null;

    public function __construct(
        public ?int $id = null,
        public int $courseId = 0,
        public string $sectionCode = '',
        public ?string $instructor = null,
        public ?int $instructorId = null,
        public int $capacity = 0,
        public int $enrolled = 0,
        public ?string $location = null,
    ) {}

    /**
     * Find section by ID
     */
    public static function find(int $id): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM sections WHERE id = ?',
            [$id]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find section with times loaded
     */
    public static function findWithTimes(int $id): ?self
    {
        $section = self::find($id);
        if ($section) {
            $section->loadTimes();
        }
        return $section;
    }

    /**
     * Find all sections for a course
     * @return self[]
     */
    public static function findByCourseId(int $courseId): array
    {
        $rows = Connection::query(
            'SELECT * FROM sections WHERE course_id = ? ORDER BY section_code',
            [$courseId]
        );

        $sections = array_map(fn($row) => self::fromArray($row), $rows);
        
        // Load times for all sections
        foreach ($sections as $section) {
            $section->loadTimes();
        }

        return $sections;
    }

    /**
     * Find all sections assigned to an instructor
     * @return self[]
     */
    public static function findByInstructorId(int $instructorId): array
    {
        $rows = Connection::query(
            'SELECT s.*, c.code AS course_code, c.name AS course_name, c.color AS course_color 
             FROM sections s 
             JOIN courses c ON c.id = s.course_id 
             WHERE s.instructor_id = ? 
             ORDER BY c.code, s.section_code',
            [$instructorId]
        );

        $sections = [];
        foreach ($rows as $row) {
            $section = self::fromArray($row);
            $section->course = new Course(
                id: (int)$row['course_id'],
                code: $row['course_code'] ?? '',
                name: $row['course_name'] ?? '',
                color: $row['course_color'] ?? '#3B82F6',
            );
            $section->loadTimes();
            $sections[] = $section;
        }

        return $sections;
    }

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            courseId: (int) ($data['course_id'] ?? 0),
            sectionCode: $data['section_code'] ?? '',
            instructor: $data['instructor'] ?? null,
            instructorId: isset($data['instructor_id']) ? (int)$data['instructor_id'] : null,
            capacity: (int) ($data['capacity'] ?? 0),
            enrolled: (int) ($data['enrolled'] ?? 0),
            location: $data['location'] ?? null,
        );
    }

    /**
     * Save section
     */
    public function save(): bool
    {
        if ($this->id === null) {
            return $this->insert();
        }
        return $this->update();
    }

    /**
     * Insert new section
     */
    private function insert(): bool
    {
        Connection::execute(
            'INSERT INTO sections (course_id, section_code, instructor, instructor_id, capacity, enrolled, location) 
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $this->courseId,
                $this->sectionCode,
                $this->instructor,
                $this->instructorId,
                $this->capacity,
                $this->enrolled,
                $this->location,
            ]
        );

        $this->id = Connection::lastInsertId();
        return $this->id > 0;
    }

    /**
     * Update existing section
     */
    private function update(): bool
    {
        return Connection::execute(
            'UPDATE sections 
             SET section_code = ?, instructor = ?, instructor_id = ?, capacity = ?, enrolled = ?, location = ? 
             WHERE id = ?',
            [
                $this->sectionCode,
                $this->instructor,
                $this->instructorId,
                $this->capacity,
                $this->enrolled,
                $this->location,
                $this->id,
            ]
        ) > 0;
    }

    /**
     * Delete section (cascades to times)
     */
    public function delete(): bool
    {
        if ($this->id === null) {
            return false;
        }

        return Connection::execute(
            'DELETE FROM sections WHERE id = ?',
            [$this->id]
        ) > 0;
    }

    /**
     * Load times for this section
     */
    public function loadTimes(): void
    {
        if ($this->id !== null) {
            $this->times = SectionTime::findBySectionId($this->id);
        }
    }

    /**
     * Get times (loads if not loaded)
     * @return SectionTime[]
     */
    public function getTimes(): array
    {
        if (empty($this->times) && $this->id !== null) {
            $this->loadTimes();
        }
        return $this->times;
    }

    /**
     * Check if section is full
     */
    public function isFull(): bool
    {
        return $this->capacity > 0 && $this->enrolled >= $this->capacity;
    }

    /**
     * Get availability percentage
     */
    public function getAvailabilityPercent(): float
    {
        if ($this->capacity === 0) {
            return 100.0;
        }
        return max(0, (($this->capacity - $this->enrolled) / $this->capacity) * 100);
    }

    /**
     * Convert to array for JSON
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->courseId,
            'section_code' => $this->sectionCode,
            'instructor' => $this->instructor,
            'instructor_id' => $this->instructorId,
            'capacity' => $this->capacity,
            'enrolled' => $this->enrolled,
            'location' => $this->location,
            'times' => array_map(fn($t) => $t->toArray(), $this->times),
            'course' => $this->course ? $this->course->toArray() : null,
        ];
    }
}
