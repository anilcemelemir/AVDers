<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Google OAuth handler
 * 
 * Implements Google Sign-In without external libraries
 */
class GoogleAuth
{
    private string $clientId;
    private string $clientSecret;
    private string $redirectUri;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $google = $config['google'] ?? [];

        $this->clientId = $google['client_id'] ?? '';
        $this->clientSecret = $google['client_secret'] ?? '';
        $this->redirectUri = $google['redirect_uri'] ?? 'http://localhost:8000/auth/google/callback';
    }

    /**
     * Check if Google OAuth is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }

    /**
     * Get Google OAuth authorization URL
     */
    public function getAuthUrl(): string
    {
        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'offline',
            'state' => $this->generateState(),
            'prompt' => 'select_account',
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    /**
     * Generate and store state for CSRF protection
     */
    private function generateState(): string
    {
        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;
        return $state;
    }

    /**
     * Verify state from callback
     */
    public function verifyState(string $state): bool
    {
        $storedState = $_SESSION['google_oauth_state'] ?? '';
        unset($_SESSION['google_oauth_state']);
        return hash_equals($storedState, $state);
    }

    /**
     * Exchange authorization code for tokens
     */
    public function getTokens(string $code): ?array
    {
        $params = [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code',
            'code' => $code,
        ];

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Get user info from Google
     */
    public function getUserInfo(string $accessToken): ?array
    {
        $ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer {$accessToken}"],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Handle OAuth callback
     * Returns user data or null on error
     */
    public function handleCallback(string $code, string $state): ?array
    {
        // Verify state
        if (!$this->verifyState($state)) {
            return null;
        }

        // Exchange code for tokens
        $tokens = $this->getTokens($code);
        if (!$tokens || !isset($tokens['access_token'])) {
            return null;
        }

        // Get user info
        $userInfo = $this->getUserInfo($tokens['access_token']);
        if (!$userInfo) {
            return null;
        }

        return [
            'id' => $userInfo['id'],
            'email' => $userInfo['email'],
            'name' => $userInfo['name'] ?? '',
            'picture' => $userInfo['picture'] ?? null,
        ];
    }
}
