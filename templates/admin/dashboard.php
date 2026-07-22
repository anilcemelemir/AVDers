<div class="page-header">
    <h1 class="page-title"><?= e(__('admin.dashboard')) ?></h1>
</div>

<div class="dashboard-grid">
    <!-- Stats Cards -->
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="stat-users">-</span>
                <span class="stats-label"><?= e(__('admin.total_users')) ?></span>
            </div>
        </div>
    </div>
    
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-yellow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="stat-premium">-</span>
                <span class="stats-label"><?= e(__('admin.premium_users')) ?></span>
            </div>
        </div>
    </div>
    
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="stat-courses">-</span>
                <span class="stats-label"><?= e(__('admin.total_courses')) ?></span>
            </div>
        </div>
    </div>
    
    <div class="card card-glass">
        <div class="card-body stats-card">
            <div class="stats-icon stats-icon-purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <div class="stats-info">
                <span class="stats-value" id="stat-schedules">-</span>
                <span class="stats-label"><?= e(__('admin.total_schedules')) ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Users Management -->
<div class="card card-glass mt-4">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 class="card-title"><?= e(__('admin.users')) ?></h2>
        <button class="btn btn-primary btn-sm" onclick="openAddUserModal()">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <?= e(__('admin.add_user')) ?>
        </button>
    </div>
    <div class="card-body">
        <div class="tabs">
            <button class="tab-btn active" data-role="all"><?= e(__('admin.all')) ?></button>
            <button class="tab-btn" data-role="customer"><?= e(__('role.customer')) ?></button>
            <button class="tab-btn" data-role="instructor"><?= e(__('role.instructor')) ?></button>
            <button class="tab-btn" data-role="admin"><?= e(__('role.admin')) ?></button>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th><?= e(__('auth.name')) ?></th>
                    <th><?= e(__('auth.email')) ?></th>
                    <th><?= e(__('admin.role')) ?></th>
                    <th><?= e(__('admin.premium')) ?></th>
                    <th><?= e(__('admin.created')) ?></th>
                    <th><?= e(__('admin.actions')) ?></th>
                </tr>
            </thead>
            <tbody id="users-table-body">
                <tr><td colspan="6" class="text-center"><?= e(__('msg.loading')) ?></td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div class="modal" id="user-modal">
    <div class="modal-backdrop" onclick="closeModal('user-modal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="user-modal-title"><?= e(__('admin.add_user')) ?></h2>
            <button class="modal-close" onclick="closeModal('user-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="user-form" onsubmit="saveUser(event)">
                <input type="hidden" id="user-id" name="id">
                
                <div class="form-group">
                    <label for="user-name"><?= e(__('auth.name')) ?></label>
                    <input type="text" id="user-name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="user-email"><?= e(__('auth.email')) ?></label>
                    <input type="email" id="user-email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="user-role"><?= e(__('admin.role')) ?></label>
                    <select id="user-role" name="role" class="form-control" required>
                        <option value="customer"><?= e(__('role.customer')) ?></option>
                        <option value="instructor"><?= e(__('role.instructor')) ?></option>
                        <option value="admin"><?= e(__('role.admin')) ?></option>
                    </select>
                </div>
                
                <div class="form-group" id="password-group">
                    <label for="user-password"><?= e(__('auth.password')) ?></label>
                    <input type="password" id="user-password" name="password" class="form-control" minlength="8">
                    <small class="form-help" id="password-help"><?= e(__('auth.password_help')) ?></small>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('user-modal')">
                        <?= e(__('action.cancel')) ?>
                    </button>
                    <button type="submit" class="btn btn-primary"><?= e(__('action.save')) ?></button>
                </div>
            </form>
        </div>
    </div>
</div>


<style>
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}
.admin-table th,
.admin-table td {
    padding: 0.75rem 1rem;
    text-align: left;
    border-bottom: 1px solid var(--color-border);
}
.admin-table th {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--color-text-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.admin-table tbody tr:hover {
    background: var(--color-surface-hover);
}
.role-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}
.role-badge.admin {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}
.role-badge.customer {
    background: rgba(16, 185, 129, 0.15);
    color: #10b981;
}
.role-badge.instructor {
    background: rgba(99, 102, 241, 0.15);
    color: #6366f1;
}
.stats-icon-yellow {
    background: rgba(245, 158, 11, 0.15);
    color: #f59e0b;
}
.premium-badge {
    display: inline-block;
    padding: 0.125rem 0.375rem;
    border-radius: 4px;
    font-size: 0.625rem;
    font-weight: 600;
    background: rgba(245, 158, 11, 0.15);
    color: #f59e0b;
    margin-left: 0.25rem;
}
.text-center {
    text-align: center;
}
/* Inline select for role dropdown */
.inline-select {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 4px;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    color: var(--color-text);
    cursor: pointer;
    min-width: 100px;
}
.inline-select:hover {
    border-color: var(--color-primary);
}
.inline-select:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
/* Toggle switch for premium status */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 40px;
    height: 22px;
}
.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: var(--color-surface-hover);
    border-radius: 22px;
    transition: 0.3s;
}
.toggle-slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    border-radius: 50%;
    transition: 0.3s;
}
.toggle-switch input:checked + .toggle-slider {
    background-color: #f59e0b;
}
.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(18px);
}
</style>

<script>
let currentRole = 'all';
let allUsers = [];

document.addEventListener('DOMContentLoaded', () => {
    loadStats();
    loadUsers();
    
    document.querySelectorAll('.tabs .tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tabs .tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentRole = btn.dataset.role;
            renderUsers();
        });
    });
});

async function loadStats() {
    try {
        const res = await fetch('/api/admin/stats');
        const data = await res.json();
        document.getElementById('stat-users').textContent = data.users || 0;
        document.getElementById('stat-premium').textContent = data.premium_users || 0;
        document.getElementById('stat-courses').textContent = data.courses || 0;
        document.getElementById('stat-schedules').textContent = data.schedules || 0;
    } catch (e) {
        console.error('Failed to load stats:', e);
    }
}

async function loadUsers() {
    try {
        const res = await fetch('/api/admin/users');
        const data = await res.json();
        allUsers = data.users || [];
        renderUsers();
    } catch (e) {
        console.error('Failed to load users:', e);
    }
}

function renderUsers() {
    const tbody = document.getElementById('users-table-body');
    const filtered = currentRole === 'all' 
        ? allUsers 
        : allUsers.filter(u => u.role === currentRole);
    
    if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center"><?= e(__('msg.no_data')) ?></td></tr>';
        return;
    }
    
    tbody.innerHTML = filtered.map(user => `
        <tr>
            <td>${user.id}</td>
            <td>${escapeHtml(user.name)}</td>
            <td>${escapeHtml(user.email)}</td>
            <td>
                <select class="inline-select role-select" onchange="updateUserRole(${user.id}, this.value)" ${user.role === 'admin' ? 'disabled' : ''}>
                    <option value="customer" ${user.role === 'customer' ? 'selected' : ''}><?= e(__('role.customer')) ?></option>
                    <option value="instructor" ${user.role === 'instructor' ? 'selected' : ''}><?= e(__('role.instructor')) ?></option>
                    <option value="admin" ${user.role === 'admin' ? 'selected' : ''}><?= e(__('role.admin')) ?></option>
                </select>
            </td>
            <td>
                <label class="toggle-switch">
                    <input type="checkbox" ${user.is_premium ? 'checked' : ''} onchange="togglePremium(${user.id}, this.checked)">
                    <span class="toggle-slider"></span>
                </label>
            </td>
            <td>${user.created_at ? new Date(user.created_at).toLocaleDateString() : '-'}</td>
            <td>
                <button class="btn-icon-only" onclick="editUser(${user.id})" title="<?= e(__('action.edit')) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                ${user.role !== 'admin' ? `
                    <button class="btn-icon-only btn-danger" onclick="deleteUser(${user.id})" title="<?= e(__('action.delete')) ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                        </svg>
                    </button>
                ` : ''}
            </td>
        </tr>
    `).join('');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function openAddUserModal() {
    document.getElementById('user-modal-title').textContent = '<?= e(__('admin.add_user')) ?>';
    document.getElementById('user-form').reset();
    document.getElementById('user-id').value = '';
    document.getElementById('user-password').required = true;
    document.getElementById('password-help').textContent = '<?= e(__('auth.password_help')) ?>';
    openModal('user-modal');
}

function editUser(id) {
    const user = allUsers.find(u => u.id === id);
    if (!user) return;
    
    document.getElementById('user-modal-title').textContent = '<?= e(__('admin.edit_user')) ?>';
    document.getElementById('user-id').value = user.id;
    document.getElementById('user-name').value = user.name;
    document.getElementById('user-email').value = user.email;
    document.getElementById('user-role').value = user.role;
    document.getElementById('user-password').value = '';
    document.getElementById('user-password').required = false;
    document.getElementById('password-help').textContent = '<?= e(__('admin.password_optional')) ?>';
    
    openModal('user-modal');
}

async function saveUser(e) {
    e.preventDefault();
    
    const id = document.getElementById('user-id').value;
    const data = {
        name: document.getElementById('user-name').value,
        email: document.getElementById('user-email').value,
        role: document.getElementById('user-role').value,
    };
    
    const password = document.getElementById('user-password').value;
    if (password) {
        data.password = password;
    }
    
    try {
        const url = id ? `/api/admin/users/${id}` : '/api/admin/users';
        const method = id ? 'PUT' : 'POST';
        
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await res.json();
        if (result.success) {
            closeModal('user-modal');
            loadUsers();
            loadStats();
        } else {
            alert(result.error || 'Error');
        }
    } catch (e) {
        console.error('Failed to save user:', e);
    }
}

async function deleteUser(id) {
    if (!confirm('<?= e(__('msg.confirm_delete')) ?>')) return;
    
    try {
        const res = await fetch(`/api/admin/users/${id}`, { method: 'DELETE' });
        const result = await res.json();
        if (result.success) {
            loadUsers();
            loadStats();
        }
    } catch (e) {
        console.error('Failed to delete user:', e);
    }
}

async function updateUserRole(id, role) {
    try {
        const res = await fetch(`/api/admin/users/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ role })
        });
        const result = await res.json();
        if (result.success) {
            // Update local data
            const user = allUsers.find(u => u.id === id);
            if (user) user.role = role;
            loadStats();
        } else {
            alert(result.error || 'Error');
            loadUsers(); // Reload to revert
        }
    } catch (e) {
        console.error('Failed to update role:', e);
        loadUsers();
    }
}

async function togglePremium(id, isPremium) {
    try {
        const res = await fetch(`/api/admin/users/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ is_premium: isPremium })
        });
        const result = await res.json();
        if (result.success) {
            // Update local data
            const user = allUsers.find(u => u.id === id);
            if (user) user.is_premium = isPremium;
            loadStats();
        } else {
            alert(result.error || 'Error');
            loadUsers(); // Reload to revert
        }
    } catch (e) {
        console.error('Failed to toggle premium:', e);
        loadUsers();
    }
}
</script>

