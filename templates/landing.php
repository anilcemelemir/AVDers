<!DOCTYPE html>
<?php
$slider = \App\Models\SiteSettings::getSlider();
$footer = \App\Models\SiteSettings::getFooter();
$about = \App\Models\SiteSettings::getAboutUs();
$contact = \App\Models\SiteSettings::getContact();
$seoSettings = \App\Models\SiteSettings::get('seo') ?? [];
$isLoggedIn = \App\Auth\Auth::check();

// SEO Values with fallbacks
$faviconUrl = $seoSettings['favicon'] ?? '/favicon.ico';
$siteTitle = $seoSettings['site_title'] ?? __('app.name');
$metaDescription = $seoSettings['meta_description'] ?? __('landing.hero_subtitle');
$metaKeywords = $seoSettings['meta_keywords'] ?? '';
$ogTitle = $seoSettings['og_title'] ?? $siteTitle;
$ogDescription = $seoSettings['og_description'] ?? $metaDescription;
$ogImage = $seoSettings['og_image'] ?? '';
$ogType = $seoSettings['og_type'] ?? 'website';
$twitterCard = $seoSettings['twitter_card'] ?? 'summary_large_image';
$siteLogo = $seoSettings['logo'] ?? '';
?>
<html lang="<?= App\I18n\Translator::getInstance()->getLocale() ?>">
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
    
    <title><?= e($siteTitle) ?></title>
    <link rel="icon" type="image/x-icon" href="<?= e($faviconUrl) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/landing.css">
    <script src="/js/landing.js" defer></script>
</head>
<body class="landing-page">



<!-- Header / Navbar -->
<header class="landing-header">
    <div class="container">
        <a href="/" class="landing-logo">
            <?php if ($siteLogo): ?>
                <img src="<?= e($siteLogo) ?>" alt="<?= e(__('app.name')) ?>" class="logo-img">
            <?php else: ?>
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span><?= e(__('app.name')) ?></span>
            <?php endif; ?>
        </a>

        <nav class="landing-nav">
            <a href="#hero"><?= e(__('nav.home')) ?></a>
            <a href="#features"><?= e(__('nav.features')) ?></a>
            <a href="#pricing"><?= e(__('nav.pricing')) ?></a>
            <a href="#about"><?= e(__('nav.about')) ?></a>
            <a href="#contact"><?= e(__('nav.contact')) ?></a>
        </nav>
        
        <div class="landing-auth">
            <?php if ($isLoggedIn): ?>
                <a href="/dashboard" class="btn btn-primary"><?= e(__('nav.dashboard')) ?></a>
            <?php else: ?>
                <a href="/login" class="btn btn-ghost"><?= e(__('auth.login')) ?></a>
                <a href="/auth/google" class="btn btn-primary btn-google">
                    <svg class="btn-icon" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <?= e(__('auth.google_login')) ?>
                </a>
            <?php endif; ?>
        </div>
        
        <button class="mobile-menu-toggle" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<!-- Hero Section with Slider -->
<section id="hero" class="hero-section">
    <div class="hero-slider">
        <?php foreach ($slider as $index => $slide): ?>
        <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>">
            <div class="hero-bg" style="background-image: url('<?= e($slide['image'] ?? '/images/hero-bg.jpg') ?>')"></div>
            <div class="hero-overlay"></div>
            <div class="container hero-content">
                <h1 class="hero-title"><?= e($slide['title'] ?? __('landing.hero_title')) ?></h1>
                <p class="hero-subtitle"><?= e($slide['description'] ?? __('landing.hero_subtitle')) ?></p>
                <div class="hero-cta">
                    <a href="<?= e($slide['cta_link'] ?? '/register') ?>" class="btn btn-primary btn-lg">
                        <?= e($slide['cta_text'] ?? __('landing.get_started')) ?>
                    </a>
                    <a href="#features" class="btn btn-ghost btn-lg"><?= e(__('landing.learn_more')) ?></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($slider)): ?>
        <div class="hero-slide active">
            <div class="hero-bg"></div>
            <div class="hero-overlay"></div>
            <div class="container hero-content">
                <h1 class="hero-title"><?= e(__('landing.hero_title')) ?></h1>
                <p class="hero-subtitle"><?= e(__('landing.hero_subtitle')) ?></p>
                <div class="hero-cta">
                    <a href="/register" class="btn btn-primary btn-lg"><?= e(__('landing.get_started')) ?></a>
                    <a href="#features" class="btn btn-ghost btn-lg"><?= e(__('landing.learn_more')) ?></a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <div class="slider-dots">
        <?php foreach ($slider as $index => $slide): ?>
        <button class="slider-dot <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- Features Section - Bento Grid -->
<section id="features" class="features-section">
    <div class="container">
        <h2 class="section-title"><?= e(__('landing.features_title')) ?></h2>
        
        <div class="bento-grid">
            <!-- Large Feature Card -->
            <div class="bento-card bento-large">
                <div class="bento-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="m2 17 10 5 10-5"/>
                        <path d="m2 12 10 5 10-5"/>
                    </svg>
                </div>
                <h3><?= e(__('landing.feature_smart')) ?></h3>
                <p><?= e(__('landing.feature_smart_desc')) ?></p>
            </div>
            
            <!-- Medium Feature Card -->
            <div class="bento-card bento-medium">
                <div class="bento-icon bento-icon-warning">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <h3><?= e(__('landing.feature_conflict')) ?></h3>
                <p><?= e(__('landing.feature_conflict_desc')) ?></p>
            </div>
            
            <!-- Small Feature Card -->
            <div class="bento-card bento-small">
                <div class="bento-icon bento-icon-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                </div>
                <h3><?= e(__('landing.feature_export')) ?></h3>
                <p><?= e(__('landing.feature_export_desc')) ?></p>
            </div>
            
            <!-- Tall Feature Card -->
            <div class="bento-card bento-tall">
                <div class="bento-icon bento-icon-info">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
                        <polyline points="16 6 12 2 8 6"/>
                        <line x1="12" y1="2" x2="12" y2="15"/>
                    </svg>
                </div>
                <h3><?= e(__('landing.feature_share')) ?></h3>
                <p><?= e(__('landing.feature_share_desc')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="pricing-section">
    <div class="container">
        <h2 class="section-title"><?= e(__('nav.pricing')) ?></h2>
        
        <div class="pricing-cards">
            <div class="pricing-card">
                <div class="pricing-header">
                    <h3><?= e(__('pricing.free_title')) ?></h3>
                    <div class="pricing-price">
                        <span class="price-amount">₺0</span>
                        <span class="price-period">/<?= e(__('pricing.month')) ?></span>
                    </div>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= e(__('pricing.max_courses')) ?>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= e(__('pricing.basic_schedule')) ?>
                    </li>
                </ul>
                <a href="/register" class="btn btn-secondary btn-block"><?= e(__('landing.get_started')) ?></a>
            </div>
            
            <div class="pricing-card pricing-card-featured">
                <div class="pricing-badge"><?= e(__('pricing.popular')) ?></div>
                <div class="pricing-header">
                    <h3><?= e(__('pricing.premium_title')) ?></h3>
                    <div class="pricing-price">
                        <span class="price-amount">₺49</span>
                        <span class="price-period">/<?= e(__('pricing.month')) ?></span>
                    </div>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= e(__('pricing.unlimited_courses')) ?>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= e(__('pricing.advanced_algorithm')) ?>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= e(__('pricing.export_all')) ?>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= e(__('pricing.priority_support')) ?>
                    </li>
                </ul>
                <a href="/register" class="btn btn-primary btn-block"><?= e(__('pricing.start_trial')) ?></a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="container">
        <div class="about-content">
            <h2 class="section-title"><?= e($about['title'] ?? __('landing.about_title')) ?></h2>
            <p class="about-text"><?= nl2br(e($about['content'] ?? '')) ?></p>
            <?php if (!empty($about['mission'])): ?>
            <div class="about-mission">
                <h3><?= e(__('cms.about_mission')) ?></h3>
                <p><?= nl2br(e($about['mission'])) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section">
    <div class="container">
        <h2 class="section-title"><?= e($contact['title'] ?? __('landing.contact_title')) ?></h2>
        <p class="contact-intro"><?= nl2br(e($contact['content'] ?? '')) ?></p>
        
        <div class="contact-grid">
            <div class="contact-info">
                <?php if (!empty($contact['email'])): ?>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <span><?= e($contact['email']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($contact['response_time'])): ?>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span><?= e($contact['response_time']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <form class="contact-form" id="contact-form">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="<?= e(__('landing.contact_form_name')) ?>" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="<?= e(__('landing.contact_form_email')) ?>" required>
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-control" rows="5" placeholder="<?= e(__('landing.contact_form_message')) ?>" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><?= e(__('landing.contact_form_send')) ?></button>
            </form>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="landing-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="landing-logo">
                    <?php if ($siteLogo): ?>
                    <img src="<?= e($siteLogo) ?>" alt="<?= e(__('app.name')) ?>" class="logo-img">
                    <?php else: ?>
                    <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span><?= e(__('app.name')) ?></span>
                    <?php endif; ?>
                </a>
                <p class="footer-tagline"><?= e(__('landing.hero_subtitle')) ?></p>
            </div>
            
            <div class="footer-links">
                <h4><?= e(__('nav.home')) ?></h4>
                <a href="#features"><?= e(__('nav.features')) ?></a>
                <a href="#pricing"><?= e(__('nav.pricing')) ?></a>
                <a href="#about"><?= e(__('nav.about')) ?></a>
                <a href="#contact"><?= e(__('nav.contact')) ?></a>
            </div>
            
            <div class="footer-contact">
                <h4><?= e(__('landing.contact_title')) ?></h4>
                <?php if (!empty($footer['contact_email'])): ?>
                <p><?= e($footer['contact_email']) ?></p>
                <?php endif; ?>
                <?php if (!empty($footer['contact_phone'])): ?>
                <p><?= e($footer['contact_phone']) ?></p>
                <?php endif; ?>
                <?php if (!empty($footer['contact_address'])): ?>
                <p><?= e($footer['contact_address']) ?></p>
                <?php endif; ?>
            </div>
            
            <div class="footer-social">
                <h4>Sosyal Medya</h4>
                <div class="social-links">
                    <?php if (!empty($footer['social_facebook'])): ?>
                    <a href="<?= e($footer['social_facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($footer['social_twitter'])): ?>
                    <a href="<?= e($footer['social_twitter']) ?>" target="_blank" rel="noopener" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5 0-.28-.03-.56-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($footer['social_instagram'])): ?>
                    <a href="<?= e($footer['social_instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($footer['social_linkedin'])): ?>
                    <a href="<?= e($footer['social_linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p><?= e($footer['copyright'] ?? '© ' . date('Y') . ' ' . __('app.name') . '. ' . __('pricing.all_rights')) ?></p>
        </div>
    </div>
</footer>

<script>
// Mobile menu toggle
document.querySelector('.mobile-menu-toggle')?.addEventListener('click', function() {
    document.querySelector('.landing-nav').classList.toggle('active');
    this.classList.toggle('active');
});

// Smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.querySelector('.landing-nav').classList.remove('active');
            document.querySelector('.mobile-menu-toggle').classList.remove('active');
        }
    });
});

// Hero slider
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.slider-dot');

function showSlide(index) {
    slides.forEach((s, i) => s.classList.toggle('active', i === index));
    dots.forEach((d, i) => d.classList.toggle('active', i === index));
    currentSlide = index;
}

dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));

if (slides.length > 1) {
    setInterval(() => showSlide((currentSlide + 1) % slides.length), 5000);
}

// Header scroll effect
window.addEventListener('scroll', () => {
    document.querySelector('.landing-header').classList.toggle('scrolled', window.scrollY > 50);
});

// Contact form
document.getElementById('contact-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const data = new FormData(form);
    // For now just show success (implement backend later)
    alert('<?= e(__('msg.success')) ?>');
    form.reset();
});
</script>
</body>
</html>
