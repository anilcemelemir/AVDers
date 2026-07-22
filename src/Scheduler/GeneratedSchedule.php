<?php

declare(strict_types=1);

namespace App\Scheduler;

use App\Models\Section;

/**
 * Represents a generated schedule (before saving to database)
 */
class GeneratedSchedule
{
    public float $score = 0.0;
    public array $scoreBreakdown = [];

    /**
     * @param Section[] $sections Selected sections for this schedule
     */
    public function __construct(
        public array $sections = [],
    ) {}

    /**
     * Get all time slots from all sections
     * @return TimeSlot[]
     */
    public function getAllTimeSlots(): array
    {
        $slots = [];
        foreach ($this->sections as $section) {
            foreach ($section->getTimes() as $time) {
                $slots[] = new TimeSlot(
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
     * @return array<int, TimeSlot[]>
     */
    public function getTimeSlotsByDay(): array
    {
        $grouped = [];
        foreach ($this->getAllTimeSlots() as $slot) {
            $grouped[$slot->dayOfWeek][] = $slot;
        }
        
        // Sort slots within each day by start time
        foreach ($grouped as $day => &$slots) {
            usort($slots, fn($a, $b) => $a->startMinutes <=> $b->startMinutes);
        }
        
        ksort($grouped);
        return $grouped;
    }

    /**
     * Get number of days with classes
     */
    public function getDaysWithClasses(): int
    {
        return count($this->getTimeSlotsByDay());
    }

    /**
     * Get total class hours
     */
    public function getTotalHours(): float
    {
        $totalMinutes = 0;
        foreach ($this->getAllTimeSlots() as $slot) {
            $totalMinutes += $slot->getDuration();
        }
        return $totalMinutes / 60;
    }

    /**
     * Get earliest class start time (minutes from midnight)
     */
    public function getEarliestStart(): ?int
    {
        $earliest = null;
        foreach ($this->getAllTimeSlots() as $slot) {
            if ($earliest === null || $slot->startMinutes < $earliest) {
                $earliest = $slot->startMinutes;
            }
        }
        return $earliest;
    }

    /**
     * Get latest class end time (minutes from midnight)
     */
    public function getLatestEnd(): ?int
    {
        $latest = null;
        foreach ($this->getAllTimeSlots() as $slot) {
            if ($latest === null || $slot->endMinutes > $latest) {
                $latest = $slot->endMinutes;
            }
        }
        return $latest;
    }

    /**
     * Convert to array for JSON
     */
    public function toArray(): array
    {
        return [
            'score' => round($this->score, 2),
            'score_breakdown' => $this->scoreBreakdown,
            'sections' => array_map(fn($s) => $s->toArray(), $this->sections),
            'stats' => [
                'days_with_classes' => $this->getDaysWithClasses(),
                'total_hours' => round($this->getTotalHours(), 1),
                'earliest_start' => $this->getEarliestStart(),
                'latest_end' => $this->getLatestEnd(),
            ],
        ];
    }
}
