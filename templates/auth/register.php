<?php
$__seo = \App\Models\SiteSettings::get('seo') ?? [];
$siteLogo = $__seo['logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?= App\I18n\Translator::getInstance()->getLocale() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? __('auth.register')) ?> - AVDers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-container {
            width: 100%;
            max-width: 420px;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-logo {
            font-size: 2rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        .auth-logo-img {
            height: 120px;
            width: auto;
            max-width: 300px;
            object-fit: contain;
            margin: 0 auto 0.5rem;
            display: block;
        }
        .auth-subtitle {
            color: var(--color-text-secondary);
        }
        .auth-card {
            background: var(--gradient-surface);
            backdrop-filter: blur(20px);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-xl);
            padding: 2rem;
        }
        .auth-error {
            padding: 0.75rem 1rem;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: var(--radius-sm);
            color: #ef4444;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--color-border);
        }
        .auth-divider span {
            color: var(--color-text-muted);
            font-size: 0.875rem;
        }
        .btn-google {
            width: 100%;
            background: white;
            color: #333;
            border: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
        }
        .btn-google:hover {
            background: #f5f5f5;
        }
        .btn-google svg {
            width: 20px;
            height: 20px;
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--color-text-secondary);
            font-size: 0.875rem;
        }
        .auth-footer a {
            color: var(--color-primary);
            text-decoration: none;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-header">
                <?php if (!empty($siteLogo)): ?>
                <img src="<?= e($siteLogo) ?>" alt="AVDers" class="auth-logo-img">
                <?php else: ?>
                <h1 class="auth-logo">AVDers</h1>
                <?php endif; ?>
            </div>
            
            <div class="auth-card">
                <?php if (!empty($error)): ?>
                <div class="auth-error"><?= e($error) ?></div>
                <?php endif; ?>
                
                <?php if ($googleEnabled ?? false): ?>
                <a href="/auth/google" class="btn btn-google">
                    <svg viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <?= e(__('auth.google_register')) ?>
                </a>
                
                <div class="auth-divider">
                    <span><?= e(__('auth.or')) ?></span>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="/register">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label for="name"><?= e(__('auth.name')) ?></label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?= e($name ?? '') ?>" required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><?= e(__('auth.email')) ?></label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?= e($email ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><?= e(__('auth.password')) ?></label>
                        <input type="password" id="password" name="password" class="form-control" 
                               minlength="8" required>
                        <small class="form-help"><?= e(__('auth.password_help')) ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirm"><?= e(__('auth.password_confirm')) ?></label>
                        <input type="password" id="password_confirm" name="password_confirm" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                        <?= e(__('auth.register')) ?>
                    </button>
                </form>
            </div>
            
            <p class="auth-footer">
                <?= e(__('auth.have_account')) ?> 
                <a href="/login"><?= e(__('auth.login')) ?></a>
            </p>
        </div>
    </div>
</body>
</html>
