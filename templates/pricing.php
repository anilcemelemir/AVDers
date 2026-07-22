<!DOCTYPE html>
<html lang="<?= App\I18n\Translator::getInstance()->getLocale() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(__('pricing.title')) ?> - AVDers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .pricing-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
        }
        .pricing-header {
            margin-bottom: 3rem;
        }
        .pricing-logo {
            font-size: 2rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        .pricing-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .pricing-subtitle {
            color: var(--color-text-secondary);
            font-size: 1.125rem;
            max-width: 500px;
        }
        .pricing-card {
            background: var(--gradient-surface);
            backdrop-filter: blur(20px);
            border: 2px solid var(--color-primary);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            max-width: 400px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        .pricing-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }
        .pricing-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: var(--gradient-primary);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .pricing-amount {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .pricing-amount span {
            font-size: 1rem;
            font-weight: 400;
            color: var(--color-text-secondary);
        }
        .pricing-period {
            color: var(--color-text-muted);
            margin-bottom: 2rem;
        }
        .pricing-features {
            list-style: none;
            text-align: left;
            margin-bottom: 2rem;
        }
        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--color-border);
        }
        .pricing-features li:last-child {
            border-bottom: none;
        }
        .pricing-features svg {
            width: 20px;
            height: 20px;
            color: var(--color-success);
            flex-shrink: 0;
        }
        .pricing-cta {
            width: 100%;
            padding: 1rem;
            font-size: 1rem;
        }
        .pricing-footer {
            margin-top: 2rem;
            color: var(--color-text-muted);
            font-size: 0.875rem;
        }
        .pricing-footer a {
            color: var(--color-primary);
            text-decoration: none;
        }
        .pricing-footer a:hover {
            text-decoration: underline;
        }
        .current-status {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: var(--radius-md);
        }
        .current-status.premium {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body>
    <div class="pricing-page">
        <div class="pricing-header">
            <h1 class="pricing-logo">AVDers</h1>
            <h2 class="pricing-title"><?= e(__('pricing.upgrade_title')) ?></h2>
            <p class="pricing-subtitle"><?= e(__('pricing.upgrade_subtitle')) ?></p>
        </div>
        
        <div class="pricing-card">
            <span class="pricing-badge"><?= e(__('pricing.popular')) ?></span>
            <div class="pricing-amount">₺99<span>/<?= e(__('pricing.month')) ?></span></div>
            <div class="pricing-period"><?= e(__('pricing.billed_monthly')) ?></div>
            
            <ul class="pricing-features">
                <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?= e(__('pricing.feature_unlimited')) ?>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?= e(__('pricing.feature_smart')) ?>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?= e(__('pricing.feature_save')) ?>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?= e(__('pricing.feature_export')) ?>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?= e(__('pricing.feature_support')) ?>
                </li>
            </ul>
            
            <button class="btn btn-primary pricing-cta" onclick="alert('<?= e(__('pricing.coming_soon')) ?>')">
                <?= e(__('pricing.subscribe_now')) ?>
            </button>
            
            <?php if (isset($user) && $user): ?>
            <div class="current-status <?= $user->isPremium ? 'premium' : '' ?>">
                <?php if ($user->isPremium): ?>
                    ✓ <?= e(__('pricing.already_premium')) ?>
                <?php else: ?>
                    <?= e(__('pricing.not_premium')) ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <p class="pricing-footer">
            <a href="/"><?= e(__('pricing.back_home')) ?></a>
        </p>
    </div>
</body>
</html>
