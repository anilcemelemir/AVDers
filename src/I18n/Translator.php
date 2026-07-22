<?php

declare(strict_types=1);

namespace App\I18n;

/**
 * Translation system singleton
 */
class Translator
{
    private static ?Translator $instance = null;
    private string $locale = 'tr';
    private array $translations = [];
    private string $translationsPath;
    private array $supportedLocales = ['tr', 'en'];

    private function __construct(string $translationsPath)
    {
        $this->translationsPath = $translationsPath;
    }

    /**
     * Get translator instance
     */
    public static function getInstance(?string $translationsPath = null): self
    {
        if (self::$instance === null) {
            if ($translationsPath === null) {
                $translationsPath = dirname(__DIR__, 2) . '/lang';
            }
            self::$instance = new self($translationsPath);
        }
        return self::$instance;
    }

    /**
     * Set current locale
     */
    public function setLocale(string $locale): void
    {
        if (in_array($locale, $this->supportedLocales, true)) {
            $this->locale = $locale;
            $this->translations = [];
            $this->loadTranslations();
        }
    }

    /**
     * Get current locale
     */
    public function getLocale(): string
    {
        return $this->locale;
    }

    /**
     * Get supported locales
     */
    public function getSupportedLocales(): array
    {
        return $this->supportedLocales;
    }

    /**
     * Translate a key with optional placeholders
     * 
     * @param string $key Translation key (e.g., 'nav.home')
     * @param array $params Placeholders to replace (e.g., ['count' => 5])
     * @return string Translated string or key if not found
     */
    public function translate(string $key, array $params = []): string
    {
        if (empty($this->translations)) {
            $this->loadTranslations();
        }

        $translation = $this->translations[$key] ?? $key;

        // Replace placeholders like :name, :count
        foreach ($params as $placeholder => $value) {
            $translation = str_replace(":{$placeholder}", (string) $value, $translation);
        }

        return $translation;
    }

    /**
     * Check if a translation key exists
     */
    public function has(string $key): bool
    {
        if (empty($this->translations)) {
            $this->loadTranslations();
        }
        return isset($this->translations[$key]);
    }

    /**
     * Load translations from file
     */
    private function loadTranslations(): void
    {
        $file = "{$this->translationsPath}/{$this->locale}.php";
        
        if (file_exists($file)) {
            $this->translations = require $file;
        } else {
            // Fallback to Turkish
            $fallbackFile = "{$this->translationsPath}/tr.php";
            if (file_exists($fallbackFile)) {
                $this->translations = require $fallbackFile;
            }
        }
    }

    /**
     * Get all translations for current locale
     */
    public function all(): array
    {
        if (empty($this->translations)) {
            $this->loadTranslations();
        }
        return $this->translations;
    }
}
