<?php

declare(strict_types=1);

use App\I18n\Translator;

/**
 * Global helper functions
 */

if (!function_exists('__')) {
    /**
     * Translate a key
     * 
     * @param string $key Translation key
     * @param array $params Placeholder values
     * @return string Translated text
     */
    function __(string $key, array $params = []): string
    {
        return Translator::getInstance()->translate($key, $params);
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML entities
     * 
     * @param string|null $value Value to escape
     * @return string Escaped string
     */
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8', false);
    }
}

if (!function_exists('config')) {
    /**
     * Get configuration value using dot notation
     * 
     * @param string $key Config key (e.g., 'app.name')
     * @param mixed $default Default value if not found
     * @return mixed Configuration value
     */
    function config(string $key, mixed $default = null): mixed
    {
        static $config = null;

        if ($config === null) {
            $configFile = dirname(__DIR__) . '/config/app.php';
            $config = file_exists($configFile) ? require $configFile : [];
        }

        $keys = explode('.', $key);
        $value = $config;

        foreach ($keys as $k) {
            if (!is_array($value) || !array_key_exists($k, $value)) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }
}

if (!function_exists('asset')) {
    /**
     * Generate asset URL
     * 
     * @param string $path Asset path relative to public directory
     * @return string Full asset URL
     */
    function asset(string $path): string
    {
        $baseUrl = config('app.url', '');
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * Generate URL for a route
     * 
     * @param string $path Route path
     * @param array $params Query parameters
     * @return string Full URL
     */
    function url(string $path, array $params = []): string
    {
        $baseUrl = config('app.url', '');
        $url = rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
        
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        
        return $url;
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to a URL
     * 
     * @param string $url URL to redirect to
     * @param int $status HTTP status code
     */
    function redirect(string $url, int $status = 302): never
    {
        header("Location: {$url}", true, $status);
        exit;
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die - for debugging
     * 
     * @param mixed ...$vars Variables to dump
     */
    function dd(mixed ...$vars): never
    {
        echo '<pre>';
        foreach ($vars as $var) {
            var_dump($var);
        }
        echo '</pre>';
        exit;
    }
}

if (!function_exists('session')) {
    /**
     * Get or set session value
     * 
     * @param string|null $key Session key (null to get all)
     * @param mixed $default Default value or value to set
     * @return mixed Session value
     */
    function session(?string $key = null, mixed $default = null): mixed
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($key === null) {
            return $_SESSION;
        }

        // If default is callable, it's a setter
        if ($default !== null && !is_callable($default)) {
            $_SESSION[$key] = $default;
            return $default;
        }

        return $_SESSION[$key] ?? $default;
    }
}

if (!function_exists('flash')) {
    /**
     * Get or set flash message
     * 
     * @param string|null $key Message key
     * @param string|null $message Message to set
     * @return string|null Flash message
     */
    function flash(?string $key = null, ?string $message = null): ?string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return $message;
        }

        if ($key !== null && isset($_SESSION['_flash'][$key])) {
            $msg = $_SESSION['_flash'][$key];
            unset($_SESSION['_flash'][$key]);
            return $msg;
        }

        return null;
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Generate or get CSRF token
     * 
     * @return string CSRF token
     */
    function csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate CSRF hidden input field
     * 
     * @return string HTML input element
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('verify_csrf')) {
    /**
     * Verify CSRF token
     * 
     * @param string|null $token Token to verify
     * @return bool Whether token is valid
     */
    function verify_csrf(?string $token = null): bool
    {
        $token = $token ?? ($_POST['_csrf_token'] ?? '');
        return hash_equals(csrf_token(), $token);
    }
}
