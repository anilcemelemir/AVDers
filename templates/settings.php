<div class="page-header">
    <h1 class="page-title"><?= e(__('nav.settings')) ?></h1>
</div>

<div class="settings-grid">
    <!-- Time Preferences -->
    <div class="card card-glass">
        <div class="card-header">
            <h2 class="card-title"><?= e(__('pref.title')) ?></h2>
        </div>
        <div class="card-body">
            <form id="preferences-form" onsubmit="savePreferences(event)">
                <div class="form-row">
                    <div class="form-group">
                        <label for="pref-start"><?= e(__('pref.start_time')) ?></label>
                        <input type="time" id="pref-start" class="form-control" value="09:00">
                    </div>
                    <div class="form-group">
                        <label for="pref-end"><?= e(__('pref.end_time')) ?></label>
                        <input type="time" id="pref-end" class="form-control" value="17:00">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="pref-gap"><?= e(__('pref.max_gap')) ?></label>
                    <div class="input-with-suffix">
                        <input type="number" id="pref-gap" class="form-control" value="120" min="15" max="300" step="15">
                        <span class="input-suffix"><?= e(__('pref.minutes')) ?></span>
                    </div>
                    <small class="form-help"><?= e(__('pref.max_gap_help')) ?></small>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="pref-compact" checked>
                        <span><?= e(__('pref.prefer_compact')) ?></span>
                    </label>
                </div>
                
                <div class="form-group">
                    <label><?= e(__('pref.blocked_days')) ?></label>
                    <div class="days-selector">
                        <label class="day-checkbox">
                            <input type="checkbox" name="blocked_days" value="1">
                            <span><?= e(__('day.mon')) ?></span>
                        </label>
                        <label class="day-checkbox">
                            <input type="checkbox" name="blocked_days" value="2">
                            <span><?= e(__('day.tue')) ?></span>
                        </label>
                        <label class="day-checkbox">
                            <input type="checkbox" name="blocked_days" value="3">
                            <span><?= e(__('day.wed')) ?></span>
                        </label>
                        <label class="day-checkbox">
                            <input type="checkbox" name="blocked_days" value="4">
                            <span><?= e(__('day.thu')) ?></span>
                        </label>
                        <label class="day-checkbox">
                            <input type="checkbox" name="blocked_days" value="5">
                            <span><?= e(__('day.fri')) ?></span>
                        </label>
                        <label class="day-checkbox">
                            <input type="checkbox" name="blocked_days" value="6">
                            <span><?= e(__('day.sat')) ?></span>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <?= e(__('action.save')) ?>
                </button>
            </form>
        </div>
    </div>
    
    <!-- Scoring Weights Info -->
    <div class="card card-glass">
        <div class="card-header">
            <h2 class="card-title">Puanlama Kriterleri</h2>
        </div>
        <div class="card-body">
            <div class="scoring-info">
                <div class="score-criterion">
                    <div class="criterion-header">
                        <span class="criterion-name"><?= e(__('score.gap')) ?></span>
                        <span class="criterion-weight">30%</span>
                    </div>
                    <p class="criterion-desc">Dersler arası boşlukları minimize eder</p>
                </div>
                
                <div class="score-criterion">
                    <div class="criterion-header">
                        <span class="criterion-name"><?= e(__('score.time_pref')) ?></span>
                        <span class="criterion-weight">25%</span>
                    </div>
                    <p class="criterion-desc">Tercih ettiğiniz saat aralığına uyumu ölçer</p>
                </div>
                
                <div class="score-criterion">
                    <div class="criterion-header">
                        <span class="criterion-name"><?= e(__('score.day_balance')) ?></span>
                        <span class="criterion-weight">20%</span>
                    </div>
                    <p class="criterion-desc">Günler arası ders yükü dengesini değerlendirir</p>
                </div>
                
                <div class="score-criterion">
                    <div class="criterion-header">
                        <span class="criterion-name"><?= e(__('score.compactness')) ?></span>
                        <span class="criterion-weight">15%</span>
                    </div>
                    <p class="criterion-desc">Daha az gün = daha yüksek puan</p>
                </div>
                
                <div class="score-criterion">
                    <div class="criterion-header">
                        <span class="criterion-name"><?= e(__('score.morning')) ?></span>
                        <span class="criterion-weight">10%</span>
                    </div>
                    <p class="criterion-desc">Sabah derslerinden kaçınma</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Test Panel for Premium Toggle -->
    <div class="card card-glass">
        <div class="card-header">
            <h2 class="card-title"><?= e(__('settings.test_section')) ?></h2>
        </div>
        <div class="card-body">
            <p class="form-help" style="margin-bottom: 1rem;"><?= e(__('settings.test_description')) ?></p>
            
            <div class="premium-status-display" style="margin-bottom: 1rem; padding: 1rem; background: var(--color-bg); border-radius: var(--radius-sm);">
                <?php 
                    $user = \App\Auth\Auth::user();
                    $isPremium = $user ? $user->isPremium : false;
                ?>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <span style="width: 12px; height: 12px; border-radius: 50%; background: <?= $isPremium ? 'var(--color-success)' : 'var(--color-danger)' ?>; display: inline-block;"></span>
                    <strong><?= $isPremium ? 'Premium Aktif' : 'Premium Değil' ?></strong>
                </div>
                <?php if ($isPremium && $user->premiumUntil): ?>
                    <small style="color: var(--color-text-muted);">Bitiş: <?= e($user->premiumUntil) ?></small>
                <?php endif; ?>
            </div>
            
            <form method="POST" action="/api/toggle-premium" id="premium-toggle-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn <?= $isPremium ? 'btn-danger' : 'btn-primary' ?>">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <?php if ($isPremium): ?>
                            <path d="M18 6L6 18M6 6l12 12"/>
                        <?php else: ?>
                            <polyline points="20 6 9 17 4 12"/>
                        <?php endif; ?>
                    </svg>
                    <?= $isPremium ? e(__('settings.mark_unpaid')) : e(__('settings.mark_paid')) ?>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadPreferences);

async function loadPreferences() {
    try {
        const res = await fetch('/api/preferences');
        const data = await res.json();
        const prefs = data.preferences || {};
        
        document.getElementById('pref-start').value = (prefs.preferred_start_time || '09:00:00').slice(0, 5);
        document.getElementById('pref-end').value = (prefs.preferred_end_time || '17:00:00').slice(0, 5);
        document.getElementById('pref-gap').value = prefs.max_gap_minutes || 120;
        document.getElementById('pref-compact').checked = prefs.prefer_compact !== false;
        
        // Set blocked days
        const blockedDays = prefs.blocked_days || [];
        document.querySelectorAll('input[name="blocked_days"]').forEach(cb => {
            cb.checked = blockedDays.includes(parseInt(cb.value));
        });
    } catch (e) {
        console.error('Failed to load preferences:', e);
    }
}

async function savePreferences(e) {
    e.preventDefault();
    
    const blockedDays = [];
    document.querySelectorAll('input[name="blocked_days"]:checked').forEach(cb => {
        blockedDays.push(parseInt(cb.value));
    });
    
    const data = {
        preferred_start_time: document.getElementById('pref-start').value + ':00',
        preferred_end_time: document.getElementById('pref-end').value + ':00',
        max_gap_minutes: parseInt(document.getElementById('pref-gap').value),
        prefer_compact: document.getElementById('pref-compact').checked,
        blocked_days: blockedDays
    };
    
    try {
        const res = await fetch('/api/preferences', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await res.json();
        if (result.success) {
            alert('<?= e(__('msg.saved')) ?>');
        } else {
            alert(result.error || 'Error');
        }
    } catch (e) {
        console.error('Failed to save preferences:', e);
    }
}
</script>
