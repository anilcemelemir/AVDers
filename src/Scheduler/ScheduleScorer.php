<?php

declare(strict_types=1);

namespace App\Scheduler;

use App\Models\UserPreferences;

/**
 * Schedule scoring system with multiple weighted criteria
 */
class ScheduleScorer
{
    /** Default scoring weights */
    private const DEFAULT_WEIGHTS = [
        'gap' => 0.30,
        'time_pref' => 0.25,
        'day_balance' => 0.20,
        'compactness' => 0.15,
        'morning' => 0.10,
    ];

    private array $weights;
    private array $lastBreakdown = [];

    public function __construct(?array $weights = null)
    {
        $this->weights = $weights ?? self::DEFAULT_WEIGHTS;
    }

    /**
     * Calculate overall schedule score (0-100)
     */
    public function calculate(GeneratedSchedule $schedule, UserPreferences $prefs): float
    {
        $scores = [
            'gap' => $this->scoreGaps($schedule, $prefs),
            'time_pref' => $this->scoreTimePreference($schedule, $prefs),
            'day_balance' => $this->scoreDayBalance($schedule),
            'compactness' => $this->scoreCompactness($schedule, $prefs),
            'morning' => $this->scoreMorningAvoidance($schedule),
        ];

        $this->lastBreakdown = $scores;

        $totalScore = 0;
        foreach ($scores as $key => $score) {
            $totalScore += $score * $this->weights[$key];
        }

        return round($totalScore, 2);
    }

    /**
     * Get the breakdown of individual scores from last calculation
     */
    public function getLastBreakdown(): array
    {
        return array_map(fn($score) => round($score, 2), $this->lastBreakdown);
    }

    /**
     * Score based on gaps between classes (lower gaps = higher score)
     * Penalizes excessive gaps between consecutive classes
     */
    private function scoreGaps(GeneratedSchedule $schedule, UserPreferences $prefs): float
    {
        $totalGapMinutes = 0;
        $gapCount = 0;

        $dayGroups = $schedule->getTimeSlotsByDay();

        foreach ($dayGroups as $slots) {
            if (count($slots) < 2) {
                continue;
            }

            // Slots are already sorted by start time
            for ($i = 1; $i < count($slots); $i++) {
                $gap = $slots[$i]->startMinutes - $slots[$i - 1]->endMinutes;
                if ($gap > 0) {
                    $totalGapMinutes += $gap;
                    $gapCount++;
                }
            }
        }

        if ($gapCount === 0) {
            return 100; // Perfect score if no gaps (back-to-back or only one class)
        }

        $avgGap = $totalGapMinutes / $gapCount;
        $maxAcceptableGap = $prefs->maxGapMinutes;

        // Score decreases as average gap increases
        // 0 gap = 100, maxAcceptableGap = 50, 2x maxAcceptableGap = 0
        $score = 100 - (($avgGap / $maxAcceptableGap) * 50);
        
        return max(0, min(100, $score));
    }

    /**
     * Score based on matching preferred time window
     * Classes within preferred hours get higher scores
     */
    private function scoreTimePreference(GeneratedSchedule $schedule, UserPreferences $prefs): float
    {
        $prefStart = $prefs->getStartTimeMinutes();
        $prefEnd = $prefs->getEndTimeMinutes();

        $totalSlots = 0;
        $fullyWithinPreference = 0;
        $partiallyWithin = 0;

        foreach ($schedule->getAllTimeSlots() as $slot) {
            $totalSlots++;
            
            if ($slot->startMinutes >= $prefStart && $slot->endMinutes <= $prefEnd) {
                $fullyWithinPreference++;
            } elseif ($slot->endMinutes > $prefStart && $slot->startMinutes < $prefEnd) {
                // Partially within
                $partiallyWithin++;
            }
        }

        if ($totalSlots === 0) {
            return 100;
        }

        // Full matches get 100%, partial get 50%
        $score = (($fullyWithinPreference * 100) + ($partiallyWithin * 50)) / $totalSlots;
        
        return max(0, min(100, $score));
    }

    /**
     * Score based on even distribution across days
     * Prefers balanced workload across days
     */
    private function scoreDayBalance(GeneratedSchedule $schedule): float
    {
        $dayGroups = $schedule->getTimeSlotsByDay();
        $daysWithClasses = count($dayGroups);

        if ($daysWithClasses <= 1) {
            return 100; // Only one day - perfectly balanced
        }

        // Calculate total minutes per day
        $minutesPerDay = [];
        foreach ($dayGroups as $day => $slots) {
            $minutesPerDay[$day] = array_sum(
                array_map(fn($s) => $s->getDuration(), $slots)
            );
        }

        $avgMinutes = array_sum($minutesPerDay) / $daysWithClasses;
        
        if ($avgMinutes === 0.0) {
            return 100;
        }

        // Calculate coefficient of variation (relative standard deviation)
        $variance = 0;
        foreach ($minutesPerDay as $minutes) {
            $variance += pow($minutes - $avgMinutes, 2);
        }
        $stdDev = sqrt($variance / $daysWithClasses);
        $cv = $stdDev / $avgMinutes; // Coefficient of variation

        // CV of 0 = perfect balance (100), CV of 1 = 0 score
        $score = (1 - $cv) * 100;

        return max(0, min(100, $score));
    }

    /**
     * Score based on total number of days with classes
     * Prefers compact schedules (fewer days at school)
     */
    private function scoreCompactness(GeneratedSchedule $schedule, UserPreferences $prefs): float
    {
        if (!$prefs->preferCompact) {
            return 100; // User doesn't prefer compact, so give full score
        }

        $daysWithClasses = $schedule->getDaysWithClasses();

        // Fewer days = higher score
        return match ($daysWithClasses) {
            0, 1 => 100,
            2 => 95,
            3 => 75,
            4 => 50,
            5 => 25,
            default => 0,
        };
    }

    /**
     * Score for avoiding early morning classes
     * Earlier classes get lower scores
     */
    private function scoreMorningAvoidance(GeneratedSchedule $schedule): float
    {
        $earlyThreshold = 9 * 60;  // 9:00 AM
        $veryEarlyThreshold = 8 * 60; // 8:00 AM
        
        $totalClasses = 0;
        $penaltyPoints = 0;

        foreach ($schedule->getAllTimeSlots() as $slot) {
            $totalClasses++;
            
            if ($slot->startMinutes < $veryEarlyThreshold) {
                $penaltyPoints += 2; // Double penalty for very early (before 8 AM)
            } elseif ($slot->startMinutes < $earlyThreshold) {
                $penaltyPoints += 1; // Single penalty for early (8-9 AM)
            }
        }

        if ($totalClasses === 0) {
            return 100;
        }

        // Max penalty would be 2 points per class
        $maxPenalty = $totalClasses * 2;
        $score = ((($maxPenalty - $penaltyPoints) / $maxPenalty) * 100);

        return max(0, min(100, $score));
    }
}
