<?php
/**
 * Public shared schedule viewer
 * Variables: $schedule (Schedule), $isPublicView (bool), $user (?User)
 */
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($schedule->name ?: 'Paylaşılan Program') ?> - AVDers</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .shared-page {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
            padding: 2rem;
        }
        
        .shared-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .shared-header h1 {
            font-size: 2rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .shared-header p {
            color: var(--text-secondary);
        }
        
        .shared-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .schedule-calendar {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: 60px repeat(6, 1fr);
            gap: 2px;
            background: var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .calendar-header {
            background: var(--primary-color);
            color: white;
            padding: 0.75rem;
            text-align: center;
            font-weight: 600;
        }
        
        .time-column {
            background: var(--bg-secondary);
            padding: 0.5rem;
            text-align: center;
            font-size: 0.75rem;
            color: var(--text-secondary);
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .calendar-cell {
            background: var(--bg-primary);
            min-height: 40px;
            position: relative;
        }
        
        .course-block {
            position: absolute;
            left: 2px;
            right: 2px;
            border-radius: 4px;
            padding: 0.25rem 0.5rem;
            font-size: 0.7rem;
            overflow: hidden;
            z-index: 1;
        }
        
        .course-block .course-code {
            font-weight: 600;
            display: block;
        }
        
        .course-block .course-section {
            opacity: 0.9;
            font-size: 0.65rem;
        }
        
        .cta-banner {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            margin-top: 2rem;
        }
        
        .cta-banner h2 {
            margin-bottom: 0.5rem;
        }
        
        .cta-banner p {
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }
        
        .cta-banner .btn {
            background: white;
            color: var(--primary-color);
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
        }
        
        .cta-banner .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .score-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--success-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-weight: 600;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="shared-page">
        <div class="shared-container">
            <header class="shared-header">
                <h1>📅 <?= e($schedule->name ?: 'Paylaşılan Program') ?></h1>
                <p>Bu program AVDers ile oluşturuldu</p>
                <?php if ($schedule->score > 0): ?>
                <div class="score-badge">
                    ⭐ Puan: <?= number_format($schedule->score, 1) ?>
                </div>
                <?php endif; ?>
            </header>
            
            <div class="schedule-calendar">
                <div class="calendar-grid">
                    <!-- Header row -->
                    <div class="calendar-header"></div>
                    <div class="calendar-header">Pazartesi</div>
                    <div class="calendar-header">Salı</div>
                    <div class="calendar-header">Çarşamba</div>
                    <div class="calendar-header">Perşembe</div>
                    <div class="calendar-header">Cuma</div>
                    <div class="calendar-header">Cumartesi</div>
                    
                    <?php
                    // Generate time slots from 8:00 to 20:00
                    $startHour = 8;
                    $endHour = 20;
                    
                    // Pre-process sections by day and time
                    $slotsByDayHour = [];
                    foreach ($schedule->sections as $section) {
                        foreach ($section->times as $time) {
                            $day = $time->dayOfWeek;
                            $startMinutes = $time->getStartMinutes();
                            $endMinutes = $time->getEndMinutes();
                            $startHourSlot = floor($startMinutes / 60);
                            $duration = ($endMinutes - $startMinutes) / 60;
                            
                            $slotsByDayHour[$day][$startHourSlot] = [
                                'section' => $section,
                                'time' => $time,
                                'duration' => $duration,
                            ];
                        }
                    }
                    
                    for ($hour = $startHour; $hour < $endHour; $hour++):
                    ?>
                        <div class="time-column"><?= sprintf('%02d:00', $hour) ?></div>
                        <?php for ($day = 1; $day <= 6; $day++): ?>
                            <div class="calendar-cell">
                                <?php if (isset($slotsByDayHour[$day][$hour])): 
                                    $slot = $slotsByDayHour[$day][$hour];
                                    $section = $slot['section'];
                                    $height = $slot['duration'] * 40 - 4;
                                    $color = $section->course->color ?? '#6366f1';
                                ?>
                                <div class="course-block" style="
                                    background: <?= $color ?>20;
                                    border-left: 3px solid <?= $color ?>;
                                    height: <?= $height ?>px;
                                    color: <?= $color ?>;
                                ">
                                    <span class="course-code"><?= e($section->course->code ?? '') ?></span>
                                    <span class="course-section"><?= e($section->sectionCode) ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    <?php endfor; ?>
                </div>
            </div>
            
            <?php if (!$user): ?>
            <!-- CTA for non-logged in users -->
            <div class="cta-banner">
                <h2>🚀 Kendi Programını Oluştur!</h2>
                <p>AVDers ile ders programını otomatik olarak optimize et, çakışmaları önle.</p>
                <a href="/register" class="btn">Ücretsiz Kayıt Ol</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
