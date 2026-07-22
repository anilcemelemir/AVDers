<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * User preferences model
 */
class UserPreferences
{
    public function __construct(
        public ?int $id = null,
        public int $userId = 0,
        public string $preferredStartTime = '09:00:00',
        public string $preferredEndTime = '17:00:00',
        public array $blockedDays = [],
        public int $maxGapMinutes = 120,
        public bool $preferCompact = true,
        public ?string $createdAt = null,
    ) {}

    /**
     * Find preferences by user ID
     */
    public static function findByUserId(int $userId): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM user_preferences WHERE user_id = ?',
            [$userId]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Get or create preferences for user
     */
    public static function getOrCreate(int $userId): self
    {
        $prefs = self::findByUserId($userId);
        
        if ($prefs === null) {
            $prefs = new self(userId: $userId);
            $prefs->save();
        }

        return $prefs;
    }

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        $blockedDays = $data['blocked_days'] ?? '[]';
        if (is_string($blockedDays)) {
            $blockedDays = json_decode($blockedDays, true) ?? [];
        }

        return new self(
            id: (int) ($data['id'] ?? 0),
            userId: (int) ($data['user_id'] ?? 0),
            preferredStartTime: $data['preferred_start_time'] ?? '09:00:00',
            preferredEndTime: $data['preferred_end_time'] ?? '17:00:00',
            blockedDays: $blockedDays,
            maxGapMinutes: (int) ($data['max_gap_minutes'] ?? 120),
            preferCompact: (bool) ($data['prefer_compact'] ?? true),
            createdAt: $data['created_at'] ?? null,
        );
    }

    /**
     * Save preferences
     */
    public function save(): bool
    {
        if ($this->id === null) {
            return $this->insert();
        }
        return $this->update();
    }

    /**
     * Insert new preferences
     */
    private function insert(): bool
    {
        Connection::execute(
            'INSERT INTO user_preferences 
             (user_id, preferred_start_time, preferred_end_time, blocked_days, max_gap_minutes, prefer_compact) 
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $this->userId,
                $this->preferredStartTime,
                $this->preferredEndTime,
                json_encode($this->blockedDays),
                $this->maxGapMinutes,
                $this->preferCompact ? 1 : 0,
            ]
        );

        $this->id = Connection::lastInsertId();
        return $this->id > 0;
    }

    /**
     * Update existing preferences
     */
    private function update(): bool
    {
        return Connection::execute(
            'UPDATE user_preferences 
             SET preferred_start_time = ?, preferred_end_time = ?, blocked_days = ?, 
                 max_gap_minutes = ?, prefer_compact = ? 
             WHERE id = ?',
            [
                $this->preferredStartTime,
                $this->preferredEndTime,
                json_encode($this->blockedDays),
                $this->maxGapMinutes,
                $this->preferCompact ? 1 : 0,
                $this->id,
            ]
        ) > 0;
    }

    /**
     * Convert time string to minutes from midnight
     */
    public function getStartTimeMinutes(): int
    {
        return $this->timeToMinutes($this->preferredStartTime);
    }

    /**
     * Convert time string to minutes from midnight
     */
    public function getEndTimeMinutes(): int
    {
        return $this->timeToMinutes($this->preferredEndTime);
    }

    /**
     * Convert HH:MM:SS to minutes
     */
    private function timeToMinutes(string $time): int
    {
        $parts = explode(':', $time);
        return (int) $parts[0] * 60 + (int) ($parts[1] ?? 0);
    }
}
