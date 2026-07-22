<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * User model with role-based access control
 */
class User
{
    public function __construct(
        public ?int $id = null,
        public string $email = '',
        public ?string $passwordHash = null,
        public string $name = '',
        public string $locale = 'tr',
        public string $role = 'customer',
        public bool $isPremium = false,
        public ?string $premiumUntil = null,
        public ?string $referralCode = null,
        public ?int $referredBy = null,
        public ?string $googleId = null,
        public ?string $emailVerifiedAt = null,
        public ?string $rememberToken = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
    ) {}

    /**
     * Find user by ID
     */
    public static function find(int $id): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM users WHERE id = ?',
            [$id]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find user by email
     */
    public static function findByEmail(string $email): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM users WHERE email = ?',
            [$email]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find user by Google ID
     */
    public static function findByGoogleId(string $googleId): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM users WHERE google_id = ?',
            [$googleId]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find user by remember token
     */
    public static function findByRememberToken(string $token): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM users WHERE remember_token = ?',
            [$token]
        );

        return $row ? self::fromArray($row) : null;
    }

    /**
     * Find all users (optionally by role)
     */
    public static function all(?string $role = null): array
    {
        if ($role) {
            $rows = Connection::query(
                'SELECT * FROM users WHERE role = ? ORDER BY created_at DESC',
                [$role]
            );
        } else {
            $rows = Connection::query('SELECT * FROM users ORDER BY created_at DESC');
        }

        return array_map(fn($row) => self::fromArray($row), $rows);
    }

    /**
     * Create user from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            email: $data['email'] ?? '',
            passwordHash: $data['password_hash'] ?? null,
            name: $data['name'] ?? '',
            locale: $data['locale'] ?? 'tr',
            role: $data['role'] ?? 'customer',
            isPremium: (bool) ($data['is_premium'] ?? false),
            premiumUntil: $data['premium_until'] ?? null,
            referralCode: $data['referral_code'] ?? null,
            referredBy: isset($data['referred_by']) ? (int) $data['referred_by'] : null,
            googleId: $data['google_id'] ?? null,
            emailVerifiedAt: $data['email_verified_at'] ?? null,
            rememberToken: $data['remember_token'] ?? null,
            createdAt: $data['created_at'] ?? null,
            updatedAt: $data['updated_at'] ?? null,
        );
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'locale' => $this->locale,
            'role' => $this->role,
            'is_premium' => $this->isPremium,
            'premium_until' => $this->premiumUntil,
            'referral_code' => $this->referralCode,
            'referral_url' => $this->getReferralUrl(),
            'has_google' => !empty($this->googleId),
            'email_verified' => !empty($this->emailVerifiedAt),
            'created_at' => $this->createdAt,
        ];
    }

    /**
     * Generate a unique referral code for this user
     */
    public function generateReferralCode(): string
    {
        if (!$this->referralCode) {
            $this->referralCode = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            
            Connection::execute(
                'UPDATE users SET referral_code = ? WHERE id = ?',
                [$this->referralCode, $this->id]
            );
        }
        return $this->referralCode;
    }

    /**
     * Get referral URL
     */
    public function getReferralUrl(): ?string
    {
        if (!$this->referralCode) {
            return null;
        }
        return '/register?ref=' . $this->referralCode;
    }

    /**
     * Find user by referral code
     */
    public static function findByReferralCode(string $code): ?self
    {
        $row = Connection::queryOne(
            'SELECT * FROM users WHERE referral_code = ?',
            [$code]
        );
        return $row ? self::fromArray($row) : null;
    }

    /**
     * Save user (insert or update)
     */
    public function save(): bool
    {
        if ($this->id === null) {
            return $this->insert();
        }
        return $this->update();
    }

    /**
     * Insert new user
     */
    private function insert(): bool
    {
        Connection::execute(
            'INSERT INTO users (email, password_hash, name, locale, role, is_premium, premium_until, google_id, email_verified_at, remember_token) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $this->email,
                $this->passwordHash,
                $this->name,
                $this->locale,
                $this->role,
                $this->isPremium ? 1 : 0,
                $this->premiumUntil,
                $this->googleId,
                $this->emailVerifiedAt,
                $this->rememberToken,
            ]
        );

        $this->id = Connection::lastInsertId();
        return $this->id > 0;
    }

    /**
     * Update existing user
     */
    private function update(): bool
    {
        return Connection::execute(
            'UPDATE users SET 
                email = ?, name = ?, locale = ?, role = ?, is_premium = ?, premium_until = ?,
                google_id = ?, email_verified_at = ?, remember_token = ?, password_hash = ?
             WHERE id = ?',
            [
                $this->email,
                $this->name,
                $this->locale,
                $this->role,
                $this->isPremium ? 1 : 0,
                $this->premiumUntil,
                $this->googleId,
                $this->emailVerifiedAt,
                $this->rememberToken,
                $this->passwordHash,
                $this->id,
            ]
        ) > 0;
    }

    /**
     * Delete user
     */
    public function delete(): bool
    {
        if ($this->id === null) {
            return false;
        }

        return Connection::execute(
            'DELETE FROM users WHERE id = ?',
            [$this->id]
        ) > 0;
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password): bool
    {
        if (empty($this->passwordHash)) {
            return false;
        }
        return password_verify($password, $this->passwordHash);
    }

    /**
     * Set password (hashes it)
     */
    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is customer
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Check if user is instructor
     */
    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    /**
     * Check if user has specific role
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            return $this->role === $roles;
        }
        return in_array($this->role, $roles, true);
    }

    /**
     * Get user preferences
     */
    public function getPreferences(): ?UserPreferences
    {
        return UserPreferences::findByUserId($this->id ?? 0);
    }

    /**
     * Get user courses (for customers)
     * @return Course[]
     */
    public function getCourses(): array
    {
        return Course::findByUserId($this->id ?? 0);
    }

    /**
     * Get instructor sections (for instructors)
     * @return Section[]
     */
    public function getInstructorSections(): array
    {
        return Section::findByInstructorId($this->id ?? 0);
    }
}
