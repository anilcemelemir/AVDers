<div class="page-header">
    <h1 class="page-title"><?= e(__('nav.schedules')) ?></h1>
    <div class="page-actions">
        <button class="btn btn-secondary" onclick="openInstructorInviteModal()" id="invite-instructor-btn">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
                <line x1="20" y1="8" x2="20" y2="14"/>
                <line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
            <?= e(__('instructor.invite')) ?>
        </button>
        <button class="btn btn-primary" onclick="generateSchedules()" id="generate-btn">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="5 3 19 12 5 21 5 3"/>
            </svg>
            <?= e(__('schedule.generate')) ?>
        </button>
    </div>
</div>

<!-- Schedule View Tabs -->
<div class="tabs">
    <button class="tab-btn active" data-tab="generated"><?= e(__('schedule.generate')) ?></button>
    <button class="tab-btn" data-tab="saved"><?= e(__('schedule.saved')) ?></button>
</div>

<!-- Generated Schedules Tab -->
<div id="tab-generated" class="tab-content active">
    <div id="schedules-info" class="schedules-info hidden">
        <span id="schedules-count"></span>
    </div>
    
    <div id="schedules-container" class="schedules-container">
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <p>Henüz program oluşturulmadı</p>
            <p class="text-muted">Ders ekledikten sonra "<?= e(__('schedule.generate')) ?>" butonuna tıklayın.</p>
        </div>
    </div>
</div>

<!-- Saved Schedules Tab -->
<div id="tab-saved" class="tab-content">
    <div id="saved-container" class="schedules-container">
        <div class="loading-state">
            <div class="spinner"></div>
        </div>
    </div>
</div>

<script>
const dayNames = {
    1: '<?= e(__('day.mon')) ?>',
    2: '<?= e(__('day.tue')) ?>',
    3: '<?= e(__('day.wed')) ?>',
    4: '<?= e(__('day.thu')) ?>',
    5: '<?= e(__('day.fri')) ?>',
    6: '<?= e(__('day.sat')) ?>',
    7: '<?= e(__('day.sun')) ?>'
};

const dayFullNames = {
    1: '<?= e(__('day.monday')) ?>',
    2: '<?= e(__('day.tuesday')) ?>',
    3: '<?= e(__('day.wednesday')) ?>',
    4: '<?= e(__('day.thursday')) ?>',
    5: '<?= e(__('day.friday')) ?>',
    6: '<?= e(__('day.saturday')) ?>'
};

let generatedSchedules = [];

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        
        if (btn.dataset.tab === 'saved') {
            loadSavedSchedules();
        }
    });
});

async function generateSchedules() {
    const btn = document.getElementById('generate-btn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner spinner-sm"></div> <?= e(__('schedule.generating')) ?>';
    
    try {
        const res = await fetch('/api/generate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({})
        });
        
        const data = await res.json();
        
        if (data.error) {
            alert(data.error);
            return;
        }
        
        generatedSchedules = data.schedules || [];
        renderGeneratedSchedules(data);
    } catch (e) {
        console.error('Failed to generate:', e);
    } finally {
        btn.disabled = false;
        btn.innerHTML = `
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="5 3 19 12 5 21 5 3"/>
            </svg>
            <?= e(__('schedule.generate')) ?>
        `;
    }
}

function renderGeneratedSchedules(data) {
    const container = document.getElementById('schedules-container');
    const info = document.getElementById('schedules-info');
    
    if (generatedSchedules.length === 0) {
        info.classList.add('hidden');
        container.innerHTML = `
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <p><?= e(__('schedule.no_results')) ?></p>
            </div>
        `;
        return;
    }
    
    info.classList.remove('hidden');
    document.getElementById('schedules-count').textContent = 
        '<?= e(__('schedule.results_count')) ?>'.replace(':count', data.count);
    
    container.innerHTML = '';
    
    generatedSchedules.forEach((schedule, index) => {
        const card = createScheduleCard(schedule, index);
        container.appendChild(card);
    });
}

function createScheduleCard(schedule, index) {
    const card = document.createElement('div');
    card.className = 'card card-glass schedule-card';
    
    // Score breakdown
    const breakdown = schedule.score_breakdown || {};
    
    card.innerHTML = `
        <div class="schedule-header">
            <div class="schedule-rank">#${index + 1}</div>
            <div class="schedule-score">
                <span class="score-value">${schedule.score.toFixed(1)}</span>
                <span class="score-label">puan</span>
            </div>
            <div class="schedule-stats">
                <span>${schedule.stats.days_with_classes} gün</span>
                <span>${schedule.stats.total_hours} saat</span>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="saveThisSchedule(${index})">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                <?= e(__('schedule.save')) ?>
            </button>
        </div>
        
        <div class="schedule-breakdown">
            <div class="breakdown-item" title="Boşluk">
                <div class="breakdown-bar" style="width: ${breakdown.gap || 0}%"></div>
                <span>${(breakdown.gap || 0).toFixed(0)}%</span>
            </div>
            <div class="breakdown-item" title="Zaman">
                <div class="breakdown-bar" style="width: ${breakdown.time_pref || 0}%"></div>
                <span>${(breakdown.time_pref || 0).toFixed(0)}%</span>
            </div>
            <div class="breakdown-item" title="Denge">
                <div class="breakdown-bar" style="width: ${breakdown.day_balance || 0}%"></div>
                <span>${(breakdown.day_balance || 0).toFixed(0)}%</span>
            </div>
        </div>
        
        <div class="schedule-grid">
            ${renderWeekGrid(schedule.sections)}
        </div>
    `;
    
    return card;
}

function renderWeekGrid(sections) {
    // Create a weekly view
    const hours = [];
    for (let h = 8; h <= 20; h++) {
        hours.push(h);
    }
    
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
                color: course.color || '#3B82F6',
                location: section.location,
                sectionCode: section.section_code
            });
        });
    });
    
    let html = '<div class="week-grid">';
    
    // Header
    html += '<div class="week-header"><div class="time-col"></div>';
    for (let d = 1; d <= 5; d++) {
        html += `<div class="day-col">${dayFullNames[d]}</div>`;
    }
    html += '</div>';
    
    // Grid
    html += '<div class="week-body">';
    
    // Time labels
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
            
            const top = (startHour - 8) * 40; // 40px per hour
            const height = (endHour - startHour) * 40;
            
            html += `
                <div class="slot-block" style="top: ${top}px; height: ${height}px; background: ${slot.color}">
                    <span class="slot-code">${slot.courseCode} ${slot.sectionCode}</span>
                    <span class="slot-time">${slot.start_time.slice(0,5)}-${slot.end_time.slice(0,5)}</span>
                </div>
            `;
        });
        
        html += '</div>';
    }
    
    html += '</div></div>';
    return html;
}

async function saveThisSchedule(index) {
    const schedule = generatedSchedules[index];
    if (!schedule) return;
    
    const sectionIds = schedule.sections.map(s => s.id);
    
    try {
        const res = await fetch('/api/schedules', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                section_ids: sectionIds,
                score: schedule.score,
                name: `Program #${index + 1}`,
                metadata: schedule.score_breakdown
            })
        });
        
        const result = await res.json();
        if (result.success) {
            alert('<?= e(__('msg.saved')) ?>');
        } else {
            alert(result.error || 'Error');
        }
    } catch (e) {
        console.error('Failed to save:', e);
    }
}

async function loadSavedSchedules() {
    const container = document.getElementById('saved-container');
    
    try {
        const res = await fetch('/api/schedules');
        const data = await res.json();
        const schedules = data.schedules || [];
        
        if (schedules.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <p><?= e(__('schedule.empty')) ?></p>
                </div>
            `;
            return;
        }
        
        container.innerHTML = '';
        schedules.forEach((schedule, index) => {
            const card = createSavedScheduleCard(schedule);
            container.appendChild(card);
        });
    } catch (e) {
        console.error('Failed to load saved:', e);
    }
}

function createSavedScheduleCard(schedule) {
    const card = document.createElement('div');
    card.className = 'card card-glass schedule-card';
    card.dataset.scheduleId = schedule.id;
    
    const isPublic = schedule.is_public;
    const shareUrl = schedule.share_url ? window.location.origin + schedule.share_url : '';
    
    card.innerHTML = `
        <div class="schedule-header">
            <div class="schedule-name">${schedule.name || 'Program'}</div>
            <div class="schedule-score">
                <span class="score-value">${schedule.score.toFixed(1)}</span>
                <span class="score-label">puan</span>
            </div>
            <div class="schedule-actions">
                <!-- Share Button -->
                <button class="btn btn-secondary btn-sm share-btn ${isPublic ? 'active' : ''}" 
                        onclick="toggleShare(${schedule.id}, this)" 
                        title="<?= e(__('share.with_classmates')) ?>">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                </button>
                <!-- Export Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-secondary btn-sm" onclick="toggleExportMenu(this)">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu">
                        <a href="#" onclick="exportSchedule(${schedule.id}, 'pdf', this); return false;">
                            📄 <?= e(__('export.pdf')) ?>
                        </a>
                        <a href="#" onclick="exportSchedule(${schedule.id}, 'png', this); return false;">
                            🖼️ <?= e(__('export.png')) ?>
                        </a>
                        <a href="#" onclick="exportSchedule(${schedule.id}, 'wallpaper', this); return false;">
                            📱 <?= e(__('export.wallpaper')) ?>
                        </a>
                    </div>
                </div>
                <!-- Delete Button -->
                <button class="btn btn-danger btn-sm" onclick="deleteSavedSchedule(${schedule.id})">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                </button>
            </div>
        </div>
        ${isPublic ? `
        <div class="share-link-bar">
            <input type="text" class="form-control" value="${shareUrl}" readonly onclick="this.select()">
            <button class="btn btn-sm" onclick="copyShareLink('${shareUrl}')">
                📋 <?= e(__('share.copy_link')) ?>
            </button>
        </div>
        ` : ''}
        <div class="schedule-grid" id="grid-${schedule.id}">
            ${renderWeekGrid(schedule.sections)}
        </div>
    `;
    
    return card;
}

async function toggleShare(scheduleId, btn) {
    try {
        const res = await fetch(`/api/schedules/${scheduleId}/share`, { method: 'POST' });
        const result = await res.json();
        
        if (result.success) {
            // Reload saved schedules to update UI
            loadSavedSchedules();
            
            if (result.is_public) {
                alert('<?= e(__('share.enabled')) ?>');
            } else {
                alert('<?= e(__('share.disabled')) ?>');
            }
        }
    } catch (e) {
        console.error('Failed to toggle share:', e);
    }
}

function copyShareLink(url) {
    navigator.clipboard.writeText(url).then(() => {
        alert('<?= e(__('share.copied')) ?>');
    });
}

function toggleExportMenu(btn) {
    const menu = btn.nextElementSibling;
    menu.classList.toggle('show');
    
    // Close on outside click
    const closeMenu = (e) => {
        if (!btn.contains(e.target)) {
            menu.classList.remove('show');
            document.removeEventListener('click', closeMenu);
        }
    };
    setTimeout(() => document.addEventListener('click', closeMenu), 0);
}

async function exportSchedule(scheduleId, format, link) {
    const grid = document.getElementById('grid-' + scheduleId);
    if (!grid) return;
    
    link.textContent = '<?= e(__('export.generating')) ?>';
    
    try {
        switch (format) {
            case 'pdf':
                await ScheduleExport.exportPDF(grid, `schedule-${scheduleId}.pdf`);
                break;
            case 'png':
                await ScheduleExport.exportPNG(grid, `schedule-${scheduleId}.png`);
                break;
            case 'wallpaper':
                await ScheduleExport.exportWallpaper(grid, `schedule-${scheduleId}-wallpaper.png`);
                break;
        }
    } catch (e) {
        console.error('Export failed:', e);
        alert('Export failed');
    }
    
    // Restore link text
    setTimeout(() => loadSavedSchedules(), 500);
}

async function deleteSavedSchedule(id) {
    if (!confirm('<?= e(__('msg.confirm_delete')) ?>')) return;
    
    try {
        const res = await fetch(`/api/schedules/${id}`, { method: 'DELETE' });
        const result = await res.json();
        if (result.success) {
            loadSavedSchedules();
        }
    } catch (e) {
        console.error('Failed to delete:', e);
    }
}

// Instructor invite functions
function openInstructorInviteModal() {
    openModal('instructor-invite-modal');
}

async function inviteInstructor(e) {
    e.preventDefault();
    const name = document.getElementById('instructor-name').value;
    const email = document.getElementById('instructor-email').value;
    
    try {
        const res = await fetch('/api/instructors/invite', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email })
        });
        
        const result = await res.json();
        if (result.success) {
            closeModal('instructor-invite-modal');
            // Show temporary password to share with instructor
            alert(`<?= e(__('instructor.invite_success')) ?>\n\n${result.instructor.email}\nGeçici Şifre: ${result.temp_password}`);
            document.getElementById('instructor-invite-form').reset();
        } else {
            alert(result.error || 'Error');
        }
    } catch (e) {
        console.error('Failed to invite instructor:', e);
    }
}
</script>

<!-- Instructor Invite Modal -->
<div class="modal" id="instructor-invite-modal">
    <div class="modal-backdrop" onclick="closeModal('instructor-invite-modal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2><?= e(__('instructor.invite_title')) ?></h2>
            <button class="modal-close" onclick="closeModal('instructor-invite-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="instructor-invite-form" onsubmit="inviteInstructor(event)">
                <div class="form-group">
                    <label for="instructor-name"><?= e(__('auth.name')) ?></label>
                    <input type="text" id="instructor-name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="instructor-email"><?= e(__('auth.email')) ?></label>
                    <input type="email" id="instructor-email" name="email" class="form-control" required>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('instructor-invite-modal')">
                        <?= e(__('action.cancel')) ?>
                    </button>
                    <button type="submit" class="btn btn-primary"><?= e(__('instructor.invite')) ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="/js/export.js"></script>

