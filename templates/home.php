<div class="page-header">
    <h1 class="page-title"><?= e(__('app.title')) ?></h1>
    <p class="page-subtitle"><?= e(__('app.tagline')) ?></p>
</div>

<div class="dashboard-grid">
    <!-- Quick Actions Card -->
    <div class="card card-glass">
        <div class="card-header">
            <h2 class="card-title"><?= e(__('schedule.generate')) ?></h2>
        </div>
        <div class="card-body">
            <p class="text-muted mb-4"><?= e(__('schedule.generate')) ?> - Akıllı algoritma ile en uygun ders programlarını oluşturun.</p>
            <a href="/schedule" class="btn btn-primary btn-lg">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="5 3 19 12 5 21 5 3"/>
                </svg>
                <?= e(__('schedule.generate')) ?>
            </a>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="courses-count">-</span>
                <span class="stats-label"><?= e(__('nav.courses')) ?></span>
            </div>
        </div>
    </div>
    
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="saved-count">-</span>
                <span class="stats-label"><?= e(__('schedule.saved')) ?></span>
            </div>
        </div>
    </div>
    
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="sections-count">-</span>
                <span class="stats-label"><?= e(__('course.sections')) ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Getting Started -->
<div class="card card-glass mt-4">
    <div class="card-header">
        <h2 class="card-title">Nasıl Kullanılır?</h2>
    </div>
    <div class="card-body">
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Dersleri Ekleyin</h3>
                    <p>Almak istediğiniz dersleri ve şubelerini sisteme girin.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Tercihlerinizi Belirleyin</h3>
                    <p>Tercih ettiğiniz saatleri ve kaçınmak istediğiniz günleri seçin.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Programları Oluşturun</h3>
                    <p>Akıllı algoritma size en uygun programları sıralı olarak sunar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Load stats
    try {
        const coursesRes = await fetch('/api/courses');
        const coursesData = await coursesRes.json();
        const courses = coursesData.courses || [];
        
        document.getElementById('courses-count').textContent = courses.length;
        
        let sectionsCount = 0;
        courses.forEach(c => sectionsCount += (c.sections || []).length);
        document.getElementById('sections-count').textContent = sectionsCount;
        
        const schedulesRes = await fetch('/api/schedules');
        const schedulesData = await schedulesRes.json();
        document.getElementById('saved-count').textContent = (schedulesData.schedules || []).length;
    } catch (e) {
        console.error('Failed to load stats:', e);
    }
});
</script>
