<?php

declare(strict_types=1);

namespace App\Scheduler;

use App\Models\Course;
use App\Models\Section;
use App\Models\UserPreferences;

/**
 * Main scheduling engine using backtracking algorithm
 */
class ScheduleGenerator
{
    /** @var GeneratedSchedule[] */
    private array $validSchedules = [];

    /** @var array<int, TimeSlot[]> Time slots indexed by day */
    private array $timeSlotIndex = [];

    private int $maxResults;
    private int $combinationsChecked = 0;

    public function __construct(
        private readonly ScheduleScorer $scorer,
        int $maxResults = 100
    ) {
        $this->maxResults = $maxResults;
    }

    /**
     * Generate all valid schedule combinations
     * 
     * @param Course[] $courses Courses with their sections loaded
     * @param UserPreferences $preferences User preferences for scoring
     * @return GeneratedSchedule[] Sorted list of valid schedules (best first)
     */
    public function generate(array $courses, UserPreferences $preferences): array
    {
        $this->validSchedules = [];
        $this->timeSlotIndex = [];
        $this->combinationsChecked = 0;

        // Build section groups (one section per course required)
        $sectionGroups = [];
        foreach ($courses as $course) {
            if (empty($course->sections)) {
                continue; // Skip courses without sections
            }
            
            // Filter out sections on blocked days
            $validSections = $this->filterBlockedDays($course->sections, $preferences->blockedDays);
            
            if (empty($validSections)) {
                continue; // No valid sections after filtering
            }
            
            $sectionGroups[] = [
                'course' => $course,
                'sections' => $validSections,
            ];
        }

        if (empty($sectionGroups)) {
            return [];
        }

        // Start backtracking from first course
        $this->backtrack($sectionGroups, 0, [], $preferences);

        // Sort by score descending
        usort($this->validSchedules, fn($a, $b) => $b->score <=> $a->score);

        return array_slice($this->validSchedules, 0, $this->maxResults);
    }

    /**
     * Get number of combinations checked
     */
    public function getCombinationsChecked(): int
    {
        return $this->combinationsChecked;
    }

    /**
     * Filter sections that occur on blocked days
     * @param Section[] $sections
     * @param int[] $blockedDays
     * @return Section[]
     */
    private function filterBlockedDays(array $sections, array $blockedDays): array
    {
        if (empty($blockedDays)) {
            return $sections;
        }

        return array_filter($sections, function (Section $section) use ($blockedDays) {
            foreach ($section->getTimes() as $time) {
                if (in_array($time->dayOfWeek, $blockedDays, true)) {
                    return false; // This section has a blocked day
                }
            }
            return true;
        });
    }

    /**
     * Recursive backtracking with conflict pruning
     * @param array[] $sectionGroups
     * @param Section[] $selectedSections
     */
    private function backtrack(
        array $sectionGroups,
        int $courseIndex,
        array $selectedSections,
        UserPreferences $preferences
    ): void {
        $this->combinationsChecked++;

        // Base case: all courses have been assigned a section
        if ($courseIndex >= count($sectionGroups)) {
            $schedule = new GeneratedSchedule($selectedSections);
            $schedule->score = $this->scorer->calculate($schedule, $preferences);
            $schedule->scoreBreakdown = $this->scorer->getLastBreakdown();
            $this->validSchedules[] = $schedule;
            return;
        }

        // Early termination if we have enough good results
        if (count($this->validSchedules) >= $this->maxResults * 3) {
            return;
        }

        $group = $sectionGroups[$courseIndex];

        // Try each section for the current course
        foreach ($group['sections'] as $section) {
            $sectionTimeSlots = $this->getSectionTimeSlots($section);

            // Check for conflicts with already selected sections
            if ($this->hasConflict($sectionTimeSlots)) {
                continue; // Prune this branch
            }

            // Add this section's time slots to the index
            $this->addToIndex($sectionTimeSlots);
            $selectedSections[] = $section;

            // Recurse to next course
            $this->backtrack(
                $sectionGroups,
                $courseIndex + 1,
                $selectedSections,
                $preferences
            );

            // Backtrack: remove section
            array_pop($selectedSections);
            $this->removeFromIndex($sectionTimeSlots);
        }
    }

    /**
     * Check if new time slots conflict with existing ones
     * @param TimeSlot[] $newSlots
     */
    private function hasConflict(array $newSlots): bool
    {
        foreach ($newSlots as $newSlot) {
            $daySlots = $this->timeSlotIndex[$newSlot->dayOfWeek] ?? [];
            foreach ($daySlots as $existingSlot) {
                if ($newSlot->conflictsWith($existingSlot)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Add time slots to the day index
     * @param TimeSlot[] $slots
     */
    private function addToIndex(array $slots): void
    {
        foreach ($slots as $slot) {
            $this->timeSlotIndex[$slot->dayOfWeek][] = $slot;
        }
    }

    /**
     * Remove time slots from the day index
     * @param TimeSlot[] $slots
     */
    private function removeFromIndex(array $slots): void
    {
        foreach ($slots as $slot) {
            if (!isset($this->timeSlotIndex[$slot->dayOfWeek])) {
                continue;
            }

            $daySlots = &$this->timeSlotIndex[$slot->dayOfWeek];
            foreach ($daySlots as $key => $existingSlot) {
                if ($existingSlot->sectionId === $slot->sectionId) {
                    unset($daySlots[$key]);
                }
            }
            $daySlots = array_values($daySlots);
        }
    }

    /**
     * Get time slots for a section
     * @return TimeSlot[]
     */
    private function getSectionTimeSlots(Section $section): array
    {
        $slots = [];
        foreach ($section->getTimes() as $time) {
            $slots[] = new TimeSlot(
                dayOfWeek: $time->dayOfWeek,
                startMinutes: $time->getStartMinutes(),
                endMinutes: $time->getEndMinutes(),
                sectionId: $section->id ?? 0,
            );
        }
        return $slots;
    }
}
