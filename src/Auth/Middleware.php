<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Role-based access control middleware
 */
class Middleware
{
    /**
     * Require user to be authenticated
     * Redirects to login if not
     */
    public static function requireAuth(): bool
    {
        Auth::init();

        if (Auth::guest()) {
            self::redirect('/login');
            return false;
        }

        return true;
    }

    /**
     * Require user to be a guest (not logged in)
     * Redirects to home if logged in
     */
    public static function requireGuest(): bool
    {
        Auth::init();

        if (Auth::check()) {
            self::redirect(Auth::getHomeRoute());
            return false;
        }

        return true;
    }

    /**
     * Require user to have specific role(s)
     * Redirects to their role-specific home if unauthorized
     * 
     * @param string|array $roles Allowed role(s)
     */
    public static function requireRole(string|array $roles): bool
    {
        if (!self::requireAuth()) {
            return false;
        }

        if (!Auth::hasRole($roles)) {
            // Redirect to user's role-specific home page
            self::redirect(Auth::getHomeRoute());
            return false;
        }

        return true;
    }

    /**
     * Require admin role
     */
    public static function requireAdmin(): bool
    {
        return self::requireRole('admin');
    }

    /**
     * Require customer role (or admin)
     */
    public static function requireCustomer(): bool
    {
        return self::requireRole(['customer', 'admin']);
    }

    /**
     * Require instructor role (or admin)
     */
    public static function requireInstructor(): bool
    {
        return self::requireRole(['instructor', 'admin']);
    }

    /**
     * Require planner access (customer or admin only)
     */
    public static function requirePlannerAccess(): bool
    {
        return self::requireRole(['customer', 'admin']);
    }

    /**
     * Require premium subscription
     * Redirects non-premium customers to pricing page
     */
    public static function requirePremium(): bool
    {
        if (!self::requireAuth()) {
            return false;
        }

        $user = Auth::user();
        
        // Admins always have access
        if ($user->isAdmin()) {
            return true;
        }

        // Check premium status
        if (!$user->isPremium) {
            self::redirect('/pricing');
            return false;
        }

        return true;
    }

    /**
     * Require premium for planner (combines role + premium check)
     */
    public static function requirePremiumPlanner(): bool
    {
        if (!self::requireRole(['customer', 'admin'])) {
            return false;
        }

        $user = Auth::user();
        
        // Admins bypass premium check
        if ($user->isAdmin()) {
            return true;
        }

        // Customers need premium
        if (!$user->isPremium) {
            self::redirect('/pricing');
            return false;
        }

        return true;
    }

    /**
     * Check if current user can access route (without redirect)
     */
    public static function canAccess(string|array $roles): bool
    {
        Auth::init();
        return Auth::check() && Auth::hasRole($roles);
    }

    /**
     * Perform redirect
     */
    private static function redirect(string $url): void
    {
        header("Location: {$url}", true, 302);
        exit;
    }

    /**
     * Send 403 Forbidden response
     */
    public static function forbidden(): never
    {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden', 'code' => 403]);
        exit;
    }

    /**
     * Send 401 Unauthorized response (for API)
     */
    public static function unauthorized(): never
    {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized', 'code' => 401]);
        exit;
    }

    /**
     * Require auth for API (returns JSON error instead of redirect)
     */
    public static function requireAuthApi(): bool
    {
        Auth::init();

        if (Auth::guest()) {
            self::unauthorized();
        }

        return true;
    }

    /**
     * Require role for API (returns JSON error instead of redirect)
     */
    public static function requireRoleApi(string|array $roles): bool
    {
        self::requireAuthApi();

        if (!Auth::hasRole($roles)) {
            self::forbidden();
        }

        return true;
    }
}
