<?php

declare(strict_types=1);

namespace App\Auth;

use App\Database\Connection;
use App\Models\User;

/**
 * Authentication manager with database-backed sessions
 */
class Auth
{
    private static ?User $currentUser = null;
    private static bool $initialized = false;

    /**
     * Initialize auth system and load current user from session
     */
    public static function init(): void
    {
        if (self::$initialized) {
            return;
        }

        self::$initialized = true;
        self::startSecureSession();
        self::loadUserFromSession();
        self::cleanupExpiredSessions();
    }

    /**
     * Start secure database-backed session
     */
    private static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        // Configure session for security
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Lax');

        session_start();

        // Regenerate session ID periodically to prevent fixation
        if (!isset($_SESSION['_created'])) {
            $_SESSION['_created'] = time();
        } elseif (time() - $_SESSION['_created'] > 1800) {
            session_regenerate_id(true);
            $_SESSION['_created'] = time();
        }
    }

    /**
     * Load user from session if exists
     */
    private static function loadUserFromSession(): void
    {
        $userId = $_SESSION['user_id'] ?? null;

        if ($userId) {
            self::$currentUser = User::find((int) $userId);

            // Update session in database
            if (self::$currentUser) {
                self::updateSessionActivity();
            } else {
                // User was deleted, clear session
                self::logout();
            }
        }
    }

    /**
     * Attempt to login with email and password
     */
    public static function attempt(string $email, string $password, bool $remember = false): bool
    {
        self::init();

        $user = User::findByEmail($email);

        if (!$user || empty($user->passwordHash)) {
            return false;
        }

        if (!password_verify($password, $user->passwordHash)) {
            return false;
        }

        self::loginUser($user, $remember);
        return true;
    }

    /**
     * Register a new user
     */
    public static function register(array $data): ?User
    {
        self::init();

        // Check if email already exists
        if (User::findByEmail($data['email'])) {
            return null;
        }

        $user = new User(
            email: $data['email'],
            name: $data['name'],
            locale: $data['locale'] ?? 'tr',
            role: $data['role'] ?? 'customer',
        );

        $user->setPassword($data['password']);

        if ($user->save()) {
            self::loginUser($user);
            return $user;
        }

        return null;
    }

    /**
     * Login user via Google OAuth
     */
    public static function loginWithGoogle(array $googleUser): ?User
    {
        self::init();

        // Check if user exists with this Google ID
        $user = User::findByGoogleId($googleUser['id']);

        if ($user) {
            self::loginUser($user);
            return $user;
        }

        // Check if email exists (link accounts)
        $user = User::findByEmail($googleUser['email']);

        if ($user) {
            // Link Google account to existing user
            $user->googleId = $googleUser['id'];
            $user->save();
            self::loginUser($user);
            return $user;
        }

        // Create new user
        $user = new User(
            email: $googleUser['email'],
            name: $googleUser['name'],
            googleId: $googleUser['id'],
            locale: 'tr',
            role: 'customer',
        );

        if ($user->save()) {
            self::loginUser($user);
            return $user;
        }

        return null;
    }

    /**
     * Set user as logged in
     */
    private static function loginUser(User $user, bool $remember = false): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->id;
        $_SESSION['_created'] = time();

        self::$currentUser = $user;

        // Store session in database
        self::storeSession($user);

        if ($remember) {
            // Set remember token (30 days)
            $token = bin2hex(random_bytes(32));
            $user->rememberToken = $token;
            $user->save();

            setcookie(
                'remember_token',
                $token,
                time() + (30 * 24 * 60 * 60),
                '/',
                '',
                false, // Set to true in production with HTTPS
                true
            );
        }
    }

    /**
     * Store session in database
     */
    private static function storeSession(User $user): void
    {
        $sessionId = session_id();
        $userId = $user->id;
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
        $payload = json_encode(['user_id' => $userId]);
        $lastActivity = time();

        // Upsert session
        Connection::execute(
            'INSERT INTO sessions (id, user_id, ip_address, user_agent, payload, last_activity) 
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE 
             user_id = VALUES(user_id),
             ip_address = VALUES(ip_address),
             payload = VALUES(payload),
             last_activity = VALUES(last_activity)',
            [$sessionId, $userId, $ipAddress, $userAgent, $payload, $lastActivity]
        );
    }

    /**
     * Update session last activity
     */
    private static function updateSessionActivity(): void
    {
        $sessionId = session_id();
        Connection::execute(
            'UPDATE sessions SET last_activity = ? WHERE id = ?',
            [time(), $sessionId]
        );
    }

    /**
     * Logout current user
     */
    public static function logout(): void
    {
        // Delete session from database
        $sessionId = session_id();
        Connection::execute('DELETE FROM sessions WHERE id = ?', [$sessionId]);

        // Clear remember token
        if (self::$currentUser) {
            self::$currentUser->rememberToken = null;
            self::$currentUser->save();
        }

        // Clear session data
        $_SESSION = [];
        self::$currentUser = null;

        // Delete session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Delete remember cookie
        setcookie('remember_token', '', time() - 42000, '/');

        session_destroy();
    }

    /**
     * Get current authenticated user
     */
    public static function user(): ?User
    {
        self::init();
        return self::$currentUser;
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        self::init();
        return self::$currentUser !== null;
    }

    /**
     * Check if user is a guest (not logged in)
     */
    public static function guest(): bool
    {
        return !self::check();
    }

    /**
     * Get user ID
     */
    public static function id(): ?int
    {
        return self::$currentUser?->id;
    }

    /**
     * Check if user has a specific role
     */
    public static function hasRole(string|array $roles): bool
    {
        if (!self::check()) {
            return false;
        }

        if (is_string($roles)) {
            $roles = [$roles];
        }

        return in_array(self::$currentUser->role, $roles, true);
    }

    /**
     * Check if user is admin
     */
    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    /**
     * Check if user is customer
     */
    public static function isCustomer(): bool
    {
        return self::hasRole('customer');
    }

    /**
     * Check if user is instructor
     */
    public static function isInstructor(): bool
    {
        return self::hasRole('instructor');
    }

    /**
     * Get home route for current user's role
     */
    public static function getHomeRoute(): string
    {
        if (!self::check()) {
            return '/login';
        }

        return match (self::$currentUser->role) {
            'admin' => '/admin',
            'instructor' => '/my-schedule',
            default => '/',
        };
    }

    /**
     * Cleanup expired sessions (older than 24 hours)
     */
    private static function cleanupExpiredSessions(): void
    {
        // Only run 1% of requests to avoid overhead
        if (mt_rand(1, 100) === 1) {
            $expiry = time() - (24 * 60 * 60);
            Connection::execute('DELETE FROM sessions WHERE last_activity < ?', [$expiry]);
        }
    }
}
