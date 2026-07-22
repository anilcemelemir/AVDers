<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;

/**
 * SiteSettings Model - Manages CMS content
 */
class SiteSettings
{
    private const VALID_KEYS = ['slider', 'footer', 'about_us', 'contact', 'seo'];

    /**
     * Get a setting by key
     */
    public static function get(string $key): ?array
    {
        if (!in_array($key, self::VALID_KEYS)) {
            return null;
        }

        $rows = Connection::query(
            'SELECT setting_value FROM site_settings WHERE setting_key = ?',
            [$key]
        );

        if (empty($rows)) {
            return self::getDefault($key);
        }

        $value = $rows[0]['setting_value'];
        return is_string($value) ? json_decode($value, true) : $value;
    }

    /**
     * Get all settings
     */
    public static function getAll(): array
    {
        $settings = [];
        foreach (self::VALID_KEYS as $key) {
            $settings[$key] = self::get($key);
        }
        return $settings;
    }

    /**
     * Update a setting
     */
    public static function set(string $key, array $value): bool
    {
        if (!in_array($key, self::VALID_KEYS)) {
            return false;
        }

        $jsonValue = json_encode($value, JSON_UNESCAPED_UNICODE);

        // Try update first, then insert if not exists
        $result = Connection::execute(
            'INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
            [$key, $jsonValue]
        );

        return $result !== false;
    }

    /**
     * Get default values for a setting
     */
    private static function getDefault(string $key): array
    {
        return match ($key) {
            'slider' => [
                [
                    'title' => 'Ders Programı Planlayıcı',
                    'description' => 'Akıllı algoritma ile çakışmasız ders programı oluşturun',
                    'image' => '/images/slider/hero-1.jpg',
                    'cta_text' => 'Hemen Başla',
                    'cta_link' => '/register'
                ]
            ],
            'footer' => [
                'contact_email' => 'info@avders.com',
                'contact_phone' => '+90 555 123 4567',
                'contact_address' => 'İstanbul, Türkiye',
                'social_facebook' => '',
                'social_twitter' => '',
                'social_instagram' => '',
                'social_linkedin' => '',
                'copyright' => '© 2024 AVDers. Tüm hakları saklıdır.'
            ],
            'about_us' => [
                'title' => 'Hakkımızda',
                'content' => '',
                'mission' => ''
            ],
            'contact' => [
                'title' => 'İletişim',
                'content' => '',
                'email' => 'destek@avders.com',
                'response_time' => '24 saat içinde'
            ],
            'seo' => [
                'site_title' => 'AVDers - Ders Programı Planlayıcısı',
                'meta_description' => 'Akıllı algoritma ile çakışmasız ders programı oluşturun',
                'meta_keywords' => 'ders programı, planlama, üniversite',
                'favicon' => '/favicon.ico',
                'logo' => '',
                'og_image' => '',
                'og_title' => '',
                'og_description' => '',
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image'
            ],
            default => []
        };
    }

    /**
     * Get slider items
     */
    public static function getSlider(): array
    {
        return self::get('slider') ?? [];
    }

    /**
     * Get footer settings
     */
    public static function getFooter(): array
    {
        return self::get('footer') ?? [];
    }

    /**
     * Get about us content
     */
    public static function getAboutUs(): array
    {
        return self::get('about_us') ?? [];
    }

    /**
     * Get contact settings
     */
    public static function getContact(): array
    {
        return self::get('contact') ?? [];
    }
}
