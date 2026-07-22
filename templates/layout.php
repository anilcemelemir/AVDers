<!DOCTYPE html>
<?php
// Load SEO settings
use App\Models\SiteSettings;
$seoSettings = SiteSettings::get('seo') ?? [];
$faviconUrl = $seoSettings['favicon'] ?? '/favicon.ico';
$siteTitle = $seoSettings['site_title'] ?? 'AVDers';
$metaDescription = $seoSettings['meta_description'] ?? __('app.tagline');
$metaKeywords = $seoSettings['meta_keywords'] ?? '';
$ogTitle = $seoSettings['og_title'] ?? $siteTitle;
$ogDescription = $seoSettings['og_description'] ?? $metaDescription;
$ogImage = $seoSettings['og_image'] ?? '';
$ogType = $seoSettings['og_type'] ?? 'website';
$twitterCard = $seoSettings['twitter_card'] ?? 'summary_large_image';
$siteLogo = $seoSettings['logo'] ?? '';
?>
<html lang="<?= e($translator->getLocale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($metaDescription) ?>">
    <?php if ($metaKeywords): ?>
    <meta name="keywords" content="<?= e($metaKeywords) ?>">
    <?php endif; ?>
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= e($ogTitle) ?>">
    <meta property="og:description" content="<?= e($ogDescription) ?>">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <?php if ($ogImage): ?>
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <?php endif; ?>
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="<?= e($twitterCard) ?>">
    <meta name="twitter:title" content="<?= e($ogTitle) ?>">
    <meta name="twitter:description" content="<?= e($ogDescription) ?>">
    <?php if ($ogImage): ?>
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <?php endif; ?>
    
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/x-icon" href="<?= e($faviconUrl) ?>">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <?php if (!empty($siteLogo)): ?>
                    <img src="<?= e($siteLogo) ?>" alt="<?= e($siteTitle) ?>" class="logo-img">
                    <?php else: ?>
                    <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M3 10h18"/>
                        <path d="M8 4v16"/>
                    </svg>
                    <span class="logo-text">AVDers</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <?php if ($user->isAdmin()): ?>
                <!-- Admin Navigation -->
                <a href="/admin" class="nav-item <?= $currentPage === 'admin' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                    <span><?= e(__('admin.dashboard')) ?></span>
                </a>
                
                <a href="/admin/settings" class="nav-item <?= $currentPage === 'admin-settings' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span><?= e(__('cms.site_settings')) ?></span>
                </a>
                
                <a href="/" class="nav-item <?= $currentPage === 'home' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span><?= e(__('nav.home')) ?></span>
                </a>
                <?php endif; ?>
                
                <?php if ($user->isAdmin() || $user->isCustomer()): ?>
                <!-- Customer Navigation -->
                <?php if (!$user->isAdmin()): ?>
                <a href="/" class="nav-item <?= $currentPage === 'home' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span><?= e(__('nav.home')) ?></span>
                </a>
                <?php endif; ?>
                
                <a href="/courses" class="nav-item <?= $currentPage === 'courses' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span><?= e(__('nav.courses')) ?></span>
                </a>
                
                <a href="/schedule" class="nav-item <?= $currentPage === 'schedule' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span><?= e(__('nav.schedules')) ?></span>
                </a>
                <?php endif; ?>
                
                <?php if ($user->isInstructor()): ?>
                <!-- Instructor Navigation -->
                <a href="/my-schedule" class="nav-item <?= str_starts_with($currentPage, 'instructor') ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span><?= e(__('instructor.my_schedule')) ?></span>
                </a>
                <?php endif; ?>
                
                <a href="/settings" class="nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span><?= e(__('nav.settings')) ?></span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <!-- User Info -->
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user->name, 0, 1)) ?>
                    </div>
                    <div class="user-details">
                        <span class="user-name"><?= e($user->name) ?></span>
                        <span class="user-role"><?= e(__('role.' . $user->role)) ?></span>
                    </div>
                </div>
                
                <!-- Language Selector -->
                <div class="language-selector">
                    <button class="lang-btn <?= $translator->getLocale() === 'tr' ? 'active' : '' ?>" data-locale="tr">TR</button>
                    <button class="lang-btn <?= $translator->getLocale() === 'en' ? 'active' : '' ?>" data-locale="en">EN</button>
                </div>
                
                <!-- Logout -->
                <a href="/logout" class="btn btn-secondary btn-sm" style="width: 100%; margin-top: 0.75rem;">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <?= e(__('auth.logout')) ?>
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <?= $content ?>
        </main>
    </div>
    
    <script src="/js/app.js"></script>
</body>
</html>

