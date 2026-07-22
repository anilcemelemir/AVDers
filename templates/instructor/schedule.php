<div class="page-header">
    <h1 class="page-title"><?= e(__('instructor.my_schedule')) ?></h1>
    <p class="page-subtitle"><?= e(__('instructor.schedule_subtitle')) ?></p>
</div>

<div class="card card-glass">
    <div class="card-body">
        <div id="schedule-container" class="schedule-container">
            <div class="loading-state">
                <div class="spinner"></div>
            </div>
        </div>
    </div>
</div>

<script>
const dayFullNames = {
    1: '<?= e(__('day.monday')) ?>',
    2: '<?= e(__('day.tuesday')) ?>',
    3: '<?= e(__('day.wednesday')) ?>',
    4: '<?= e(__('day.thursday')) ?>',
    5: '<?= e(__('day.friday')) ?>',
    6: '<?= e(__('day.saturday')) ?>'
};

document.addEventListener('DOMContentLoaded', loadMySchedule);

async function loadMySchedule() {
    const container = document.getElementById('schedule-container');
    
    try {
        const res = await fetch('/api/instructor/sections');
        const data = await res.json();
        const sections = data.sections || [];
        
        if (sections.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <p><?= e(__('instructor.no_sections')) ?></p>
                </div>
            `;
            return;
        }
        
        container.innerHTML = renderWeekGrid(sections);
    } catch (e) {
        console.error('Failed to load schedule:', e);
        container.innerHTML = '<div class="empty-state"><p><?= e(__('msg.error')) ?></p></div>';
    }
}

function renderWeekGrid(sections) {
    // Collect all time slots by day
    const daySlots = {};
    sections.forEach(section => {
        const course = section.course || {};
        (section.times || []).forEach(time => {
            if (!daySlots[time.day_of_week]) {
                daySlots[time.day_of_week] = [];
            }
            daySlots[time.day_of_week].push({
                ...time,
                courseCode: course.code || section.section_code,
                courseName: course.name || '',
                color: course.color || '#3B82F6',
                location: section.location,
                sectionCode: section.section_code
            });
        });
    });
    
    let html = '<div class="week-grid week-grid-large">';
    
    // Header
    html += '<div class="week-header"><div class="time-col"></div>';
    for (let d = 1; d <= 5; d++) {
        html += `<div class="day-col">${dayFullNames[d]}</div>`;
    }
    html += '</div>';
    
    // Grid
    html += '<div class="week-body">';
    
    // Time labels
    const hours = [];
    for (let h = 8; h <= 20; h++) {
        hours.push(h);
    }
    
    html += '<div class="time-labels">';
    hours.forEach(h => {
        html += `<div class="time-label">${h}:00</div>`;
    });
    html += '</div>';
    
    // Day columns
    for (let d = 1; d <= 5; d++) {
        html += `<div class="day-column" data-day="${d}">`;
        
        const slots = daySlots[d] || [];
        slots.forEach(slot => {
            const startParts = slot.start_time.split(':');
            const endParts = slot.end_time.split(':');
            const startHour = parseInt(startParts[0]) + parseInt(startParts[1])/60;
            const endHour = parseInt(endParts[0]) + parseInt(endParts[1])/60;
            
            const top = (startHour - 8) * 50; // 50px per hour
            const height = (endHour - startHour) * 50;
            
            html += `
                <div class="slot-block slot-block-large" style="top: ${top}px; height: ${height}px; background: ${slot.color}">
                    <span class="slot-code">${slot.courseCode} ${slot.sectionCode}</span>
                    <span class="slot-name">${slot.courseName}</span>
                    <span class="slot-time">${slot.start_time.slice(0,5)} - ${slot.end_time.slice(0,5)}</span>
                    ${slot.location ? `<span class="slot-location">${slot.location}</span>` : ''}
                </div>
            `;
        });
        
        html += '</div>';
    }
    
    html += '</div></div>';
    return html;
}
</script>

<style>
.week-grid-large .week-body {
    height: 650px; /* 50px * 13 hours */
}

.week-grid-large .time-label {
    height: 50px;
}

.week-grid-large .day-column {
    background: 
        repeating-linear-gradient(
            to bottom,
            transparent 0px,
            transparent 49px,
            var(--color-border) 49px,
            var(--color-border) 50px
        );
}

.slot-block-large {
    padding: 0.5rem;
}

.slot-block-large .slot-code {
    font-weight: 700;
    font-size: 0.75rem;
}

.slot-block-large .slot-name {
    font-size: 0.6875rem;
    opacity: 0.9;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.slot-block-large .slot-time {
    font-size: 0.625rem;
    opacity: 0.8;
}

.slot-block-large .slot-location {
    font-size: 0.5625rem;
    opacity: 0.7;
    margin-top: auto;
}
</style>
