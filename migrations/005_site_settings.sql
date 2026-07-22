-- Migration 005: Site Settings for CMS
-- Run this migration to add CMS functionality

CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value JSON NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('slider', JSON_ARRAY(
    JSON_OBJECT(
        'title', 'Ders Programı Planlayıcı',
        'description', 'Akıllı algoritma ile çakışmasız ders programı oluşturun',
        'image', '/images/slider/hero-1.jpg',
        'cta_text', 'Hemen Başla',
        'cta_link', '/register'
    ),
    JSON_OBJECT(
        'title', 'Kolay Kullanım',
        'description', 'Derslerinizi ekleyin, program otomatik oluşturulsun',
        'image', '/images/slider/hero-2.jpg',
        'cta_text', 'Özellikleri Keşfet',
        'cta_link', '#features'
    )
)),
('footer', JSON_OBJECT(
    'contact_email', 'info@avders.com',
    'contact_phone', '+90 555 123 4567',
    'contact_address', 'İstanbul, Türkiye',
    'social_facebook', 'https://facebook.com/avders',
    'social_twitter', 'https://twitter.com/avders',
    'social_instagram', 'https://instagram.com/avders',
    'social_linkedin', 'https://linkedin.com/company/avders',
    'copyright', '© 2024 AVDers. Tüm hakları saklıdır.'
)),
('about_us', JSON_OBJECT(
    'title', 'Hakkımızda',
    'content', 'AVDers, öğrencilerin ve eğitim kurumlarının ders programı oluşturma sürecini kolaylaştırmak için geliştirilmiş modern bir platformdur. Akıllı algoritmamız sayesinde çakışma olmadan en uygun programları saniyeler içinde oluşturabilirsiniz.',
    'mission', 'Misyonumuz, eğitimde zaman yönetimini kolaylaştırmak ve herkesin ideal ders programına ulaşmasını sağlamaktır.'
)),
('contact', JSON_OBJECT(
    'title', 'İletişim',
    'content', 'Sorularınız için bizimle iletişime geçebilirsiniz. En kısa sürede size dönüş yapacağız.',
    'email', 'destek@avders.com',
    'response_time', '24 saat içinde'
))
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
