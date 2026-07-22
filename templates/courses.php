<div class="page-header">
    <h1 class="page-title"><?= e(__('course.title')) ?></h1>
    <button class="btn btn-primary" onclick="openAddCourseModal()">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        <?= e(__('course.add')) ?>
    </button>
</div>

<div id="courses-container" class="courses-grid">
    <div class="loading-state">
        <div class="spinner"></div>
        <p>Yükleniyor...</p>
    </div>
</div>

<!-- Add/Edit Course Modal -->
<div id="course-modal" class="modal">
    <div class="modal-backdrop" onclick="closeModal('course-modal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="course-modal-title"><?= e(__('course.add')) ?></h2>
            <button class="modal-close" onclick="closeModal('course-modal')">&times;</button>
        </div>
        <form id="course-form" onsubmit="saveCourse(event)">
            <div class="modal-body">
                <input type="hidden" id="course-id">
                
                <div class="form-group">
                    <label for="course-code"><?= e(__('course.code')) ?></label>
                    <input type="text" id="course-code" class="form-control" required placeholder="CSE 101">
                </div>
                
                <div class="form-group">
                    <label for="course-name"><?= e(__('course.name')) ?></label>
                    <input type="text" id="course-name" class="form-control" required placeholder="Bilgisayar Mühendisliğine Giriş">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="course-credits"><?= e(__('course.credits')) ?></label>
                        <input type="number" id="course-credits" class="form-control" value="3" min="1" max="10">
                    </div>
                    
                    <div class="form-group">
                        <label for="course-color">Renk</label>
                        <input type="color" id="course-color" class="form-control form-control-color" value="#3B82F6">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="course-required" checked>
                        <span><?= e(__('course.required')) ?></span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('course-modal')"><?= e(__('action.cancel')) ?></button>
                <button type="submit" class="btn btn-primary"><?= e(__('action.save')) ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Add Section Modal -->
<div id="section-modal" class="modal">
    <div class="modal-backdrop" onclick="closeModal('section-modal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2><?= e(__('section.add')) ?></h2>
            <button class="modal-close" onclick="closeModal('section-modal')">&times;</button>
        </div>
        <form id="section-form" onsubmit="saveSection(event)">
            <div class="modal-body">
                <input type="hidden" id="section-course-id">
                <input type="hidden" id="section-id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="section-code"><?= e(__('section.code')) ?></label>
                        <input type="text" id="section-code" class="form-control" required placeholder="A">
                    </div>
                    
                    <div class="form-group">
                        <label for="section-instructor"><?= e(__('section.instructor')) ?></label>
                        <select id="section-instructor" class="form-control">
                            <option value=""><?= e(__('section.select_instructor')) ?></option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="section-location"><?= e(__('section.location')) ?></label>
                    <input type="text" id="section-location" class="form-control" placeholder="Derslik B-201">
                </div>
                
                <!-- Section Times -->
                <div class="section-times-container">
                    <label><?= e(__('section.times')) ?></label>
                    <div id="section-times-list"></div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addTimeRow()">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <?= e(__('section.add_time')) ?>
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('section-modal')"><?= e(__('action.cancel')) ?></button>
                <button type="submit" class="btn btn-primary"><?= e(__('action.save')) ?></button>
            </div>
        </form>
    </div>
</div>

<template id="course-card-template">
    <div class="card card-glass course-card" data-course-id="">
        <div class="card-header course-card-header">
            <div class="course-color-indicator"></div>
            <div class="course-info">
                <span class="course-code"></span>
                <h3 class="course-name"></h3>
            </div>
            <div class="course-actions">
                <button class="btn-icon-only" onclick="editCourse(this)" title="<?= e(__('action.edit')) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                <button class="btn-icon-only btn-danger" onclick="deleteCourse(this)" title="<?= e(__('action.delete')) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="sections-list"></div>
            <button class="btn btn-secondary btn-sm add-section-btn" onclick="openAddSectionModal(this)">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <?= e(__('section.add')) ?>
            </button>
        </div>
    </div>
</template>

<template id="section-item-template">
    <div class="section-item" data-section-id="">
        <div class="section-header">
            <span class="section-code-badge"></span>
            <span class="section-instructor"></span>
            <button class="btn-icon-only btn-sm btn-danger" onclick="deleteSection(this)" title="<?= e(__('action.delete')) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="section-times"></div>
    </div>
</template>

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

let coursesData = [];

document.addEventListener('DOMContentLoaded', loadCourses);

async function loadCourses() {
    try {
        const res = await fetch('/api/courses');
        const data = await res.json();
        coursesData = data.courses || [];
        renderCourses();
    } catch (e) {
        console.error('Failed to load courses:', e);
    }
}

function renderCourses() {
    const container = document.getElementById('courses-container');
    
    if (coursesData.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                <p><?= e(__('course.no_courses')) ?></p>
                <button class="btn btn-primary" onclick="openAddCourseModal()"><?= e(__('course.add')) ?></button>
            </div>
        `;
        return;
    }
    
    const template = document.getElementById('course-card-template');
    container.innerHTML = '';
    
    coursesData.forEach(course => {
        const card = template.content.cloneNode(true);
        const cardEl = card.querySelector('.course-card');
        
        cardEl.dataset.courseId = course.id;
        cardEl.querySelector('.course-color-indicator').style.backgroundColor = course.color;
        cardEl.querySelector('.course-code').textContent = course.code;
        cardEl.querySelector('.course-name').textContent = course.name;
        
        // Add warning if no sections
        const hasSections = (course.sections || []).length > 0;
        if (!hasSections) {
            const warningBadge = document.createElement('div');
            warningBadge.className = 'no-sections-warning';
            warningBadge.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span><?= e(__('course.no_sections_warning')) ?></span>
            `;
            cardEl.querySelector('.course-card-header').appendChild(warningBadge);
        }
        
        const sectionsList = cardEl.querySelector('.sections-list');
        renderSections(sectionsList, course.sections || [], course.color);
        
        container.appendChild(card);
    });
}

function renderSections(container, sections, color) {
    const template = document.getElementById('section-item-template');
    container.innerHTML = '';
    
    sections.forEach(section => {
        const item = template.content.cloneNode(true);
        const itemEl = item.querySelector('.section-item');
        
        itemEl.dataset.sectionId = section.id;
        itemEl.querySelector('.section-code-badge').textContent = section.section_code;
        itemEl.querySelector('.section-code-badge').style.backgroundColor = color;
        itemEl.querySelector('.section-instructor').textContent = section.instructor || '-';
        
        const timesContainer = itemEl.querySelector('.section-times');
        (section.times || []).forEach(time => {
            const timeEl = document.createElement('span');
            timeEl.className = 'time-badge';
            timeEl.textContent = `${dayNames[time.day_of_week]} ${time.start_time.slice(0,5)}-${time.end_time.slice(0,5)}`;
            timesContainer.appendChild(timeEl);
        });
        
        container.appendChild(item);
    });
}

function openAddCourseModal() {
    document.getElementById('course-modal-title').textContent = '<?= e(__('course.add')) ?>';
    document.getElementById('course-form').reset();
    document.getElementById('course-id').value = '';
    document.getElementById('course-color').value = '#3B82F6';
    openModal('course-modal');
}

function editCourse(btn) {
    const card = btn.closest('.course-card');
    const courseId = card.dataset.courseId;
    const course = coursesData.find(c => c.id == courseId);
    
    if (!course) return;
    
    document.getElementById('course-modal-title').textContent = '<?= e(__('course.edit')) ?>';
    document.getElementById('course-id').value = course.id;
    document.getElementById('course-code').value = course.code;
    document.getElementById('course-name').value = course.name;
    document.getElementById('course-credits').value = course.credits;
    document.getElementById('course-color').value = course.color;
    document.getElementById('course-required').checked = course.is_required;
    
    openModal('course-modal');
}

async function saveCourse(e) {
    e.preventDefault();
    
    const id = document.getElementById('course-id').value;
    const isNewCourse = !id; // Check if this is a new course
    const data = {
        code: document.getElementById('course-code').value,
        name: document.getElementById('course-name').value,
        credits: parseInt(document.getElementById('course-credits').value),
        color: document.getElementById('course-color').value,
        is_required: document.getElementById('course-required').checked
    };
    
    try {
        const url = id ? `/api/courses/${id}` : '/api/courses';
        const method = id ? 'PUT' : 'POST';
        
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await res.json();
        if (result.success) {
            closeModal('course-modal');
            await loadCourses();
            
            // Auto-open section modal for new courses
            if (isNewCourse && result.course && result.course.id) {
                openAddSectionModal(result.course.id);
            }
        } else {
            alert(result.error || 'Error');
        }
    } catch (e) {
        console.error('Failed to save course:', e);
    }
}

async function deleteCourse(btn) {
    if (!confirm('<?= e(__('msg.confirm_delete')) ?>')) return;
    
    const card = btn.closest('.course-card');
    const courseId = card.dataset.courseId;
    
    try {
        const res = await fetch(`/api/courses/${courseId}`, { method: 'DELETE' });
        const result = await res.json();
        if (result.success) {
            loadCourses();
        }
    } catch (e) {
        console.error('Failed to delete course:', e);
    }
}

async function openAddSectionModal(btn) {
    const card = btn.closest('.course-card');
    const courseId = card.dataset.courseId;
    
    document.getElementById('section-form').reset();
    document.getElementById('section-course-id').value = courseId;
    document.getElementById('section-id').value = '';
    document.getElementById('section-times-list').innerHTML = '';
    
    // Load instructors for dropdown
    await loadInstructors();
    
    addTimeRow();
    openModal('section-modal');
}

async function loadInstructors() {
    const select = document.getElementById('section-instructor');
    select.innerHTML = '<option value=""><?= e(__('section.select_instructor')) ?></option>';
    
    try {
        const res = await fetch('/api/instructors');
        const data = await res.json();
        const instructors = data.instructors || [];
        
        instructors.forEach(inst => {
            const opt = document.createElement('option');
            opt.value = inst.id;
            opt.textContent = inst.name;
            opt.dataset.userId = inst.id;
            select.appendChild(opt);
        });
    } catch (e) {
        console.error('Failed to load instructors:', e);
    }
}

function addTimeRow() {
    const container = document.getElementById('section-times-list');
    const row = document.createElement('div');
    row.className = 'time-row';
    row.innerHTML = `
        <select class="form-control time-day" required>
            <option value="1"><?= e(__('day.monday')) ?></option>
            <option value="2"><?= e(__('day.tuesday')) ?></option>
            <option value="3"><?= e(__('day.wednesday')) ?></option>
            <option value="4"><?= e(__('day.thursday')) ?></option>
            <option value="5"><?= e(__('day.friday')) ?></option>
            <option value="6"><?= e(__('day.saturday')) ?></option>
        </select>
        <input type="time" class="form-control time-start" value="09:00" required>
        <span>-</span>
        <input type="time" class="form-control time-end" value="10:00" required>
        <button type="button" class="btn-icon-only btn-danger btn-sm" onclick="this.parentElement.remove()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
    `;
    container.appendChild(row);
}

async function saveSection(e) {
    e.preventDefault();
    
    const courseId = document.getElementById('section-course-id').value;
    const instructorSelect = document.getElementById('section-instructor');
    const instructorId = instructorSelect.value ? parseInt(instructorSelect.value) : null;
    const instructorName = instructorSelect.options[instructorSelect.selectedIndex]?.textContent || '';
    
    const sectionData = {
        course_id: parseInt(courseId),
        section_code: document.getElementById('section-code').value,
        instructor_id: instructorId,
        instructor: instructorId ? instructorName : null,
        location: document.getElementById('section-location').value
    };
    
    try {
        // Create section
        const sectionRes = await fetch('/api/sections', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(sectionData)
        });
        const sectionResult = await sectionRes.json();
        
        if (!sectionResult.success) {
            alert(sectionResult.error || 'Error');
            return;
        }
        
        const sectionId = sectionResult.section.id;
        
        // Create times
        const timeRows = document.querySelectorAll('#section-times-list .time-row');
        for (const row of timeRows) {
            const timeData = {
                section_id: sectionId,
                day_of_week: parseInt(row.querySelector('.time-day').value),
                start_time: row.querySelector('.time-start').value + ':00',
                end_time: row.querySelector('.time-end').value + ':00'
            };
            
            await fetch('/api/times', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(timeData)
            });
        }
        
        closeModal('section-modal');
        loadCourses();
    } catch (e) {
        console.error('Failed to save section:', e);
    }
}

async function deleteSection(btn) {
    if (!confirm('<?= e(__('msg.confirm_delete')) ?>')) return;
    
    const item = btn.closest('.section-item');
    const sectionId = item.dataset.sectionId;
    
    try {
        const res = await fetch(`/api/sections/${sectionId}`, { method: 'DELETE' });
        const result = await res.json();
        if (result.success) {
            loadCourses();
        }
    } catch (e) {
        console.error('Failed to delete section:', e);
    }
}

function openModal(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    document.body.style.overflow = '';
}
</script>
