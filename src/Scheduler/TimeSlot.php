<?php

declare(strict_types=1);

namespace App\Scheduler;

/**
 * Represents a time block for conflict detection
 */
readonly class TimeSlot
{
    public function __construct(
        public int $dayOfWeek,      // 1-7 (Monday-Sunday)
        public int $startMinutes,   // Minutes from midnight
        public int $endMinutes,     // Minutes from midnight
        public int $sectionId,
    ) {}

    /**
     * Check if two time slots overlap
     */
    public function conflictsWith(TimeSlot $other): bool
    {
        // Different days = no conflict
        if ($this->dayOfWeek !== $other->dayOfWeek) {
            return false;
        }

        // Check for time overlap on same day
        // Slots conflict if one starts before the other ends
        return !($this->endMinutes <= $other->startMinutes 
              || $this->startMinutes >= $other->endMinutes);
    }

    /**
     * Get the gap in minutes between this slot and another (on same day)
     * Returns null if different days or overlapping
     */
    public function gapTo(TimeSlot $other): ?int
    {
        if ($this->dayOfWeek !== $other->dayOfWeek) {
            return null;
        }

        if ($this->conflictsWith($other)) {
            return null;
        }

        if ($this->endMinutes <= $other->startMinutes) {
            return $other->startMinutes - $this->endMinutes;
        }

        return $this->startMinutes - $other->endMinutes;
    }

    /**
     * Get duration in minutes
     */
    public function getDuration(): int
    {
        return $this->endMinutes - $this->startMinutes;
    }

    /**
     * Format start time as HH:MM
     */
    public function getStartTimeFormatted(): string
    {
        $hours = intdiv($this->startMinutes, 60);
        $mins = $this->startMinutes % 60;
        return sprintf('%02d:%02d', $hours, $mins);
    }

    /**
     * Format end time as HH:MM
     */
    public function getEndTimeFormatted(): string
    {
        $hours = intdiv($this->endMinutes, 60);
        $mins = $this->endMinutes % 60;
        return sprintf('%02d:%02d', $hours, $mins);
    }
}
