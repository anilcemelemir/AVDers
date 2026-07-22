<?php

declare(strict_types=1);

/**
 * Turkish translations (default)
 */
return [
    // Application
    'app.name' => 'AVDers',
    
    // Navigation
    'nav.home' => 'Ana Sayfa',
    'nav.schedules' => 'Ders Programları',
    'nav.courses' => 'Dersler',
    'nav.settings' => 'Ayarlar',
    'nav.logout' => 'Çıkış',
    'nav.login' => 'Giriş',
    'nav.register' => 'Kayıt Ol',
    'nav.dashboard' => 'Panel',

    // App
    'app.title' => 'Ders Programı Planlayıcı',
    'app.tagline' => 'Akıllı ders programı oluşturucu',

    // Schedule
    'schedule.title' => 'Ders Programı',
    'schedule.generate' => 'Program Oluştur',
    'schedule.generating' => 'Programlar oluşturuluyor...',
    'schedule.no_results' => 'Uygun program bulunamadı',
    'schedule.results_count' => ':count program bulundu',
    'schedule.score' => 'Puan: :score',
    'schedule.conflicts' => ':count çakışma tespit edildi',
    'schedule.view' => 'Programı Görüntüle',
    'schedule.save' => 'Programı Kaydet',
    'schedule.favorite' => 'Favorilere Ekle',
    'schedule.unfavorite' => 'Favorilerden Çıkar',
    'schedule.saved' => 'Kaydedilen Programlar',
    'schedule.empty' => 'Henüz kaydedilmiş program yok',

    // Courses
    'course.title' => 'Dersler',
    'course.add' => 'Ders Ekle',
    'course.edit' => 'Dersi Düzenle',
    'course.delete' => 'Dersi Sil',
    'course.name' => 'Ders Adı',
    'course.code' => 'Ders Kodu',
    'course.credits' => 'Kredi',
    'course.required' => 'Zorunlu',
    'course.optional' => 'Seçmeli',
    'course.sections' => 'Şubeler',
    'course.no_courses' => 'Henüz ders eklenmemiş',
    'course.no_sections_warning' => 'Bu dersin şubesi yok. Lütfen program oluşturmadan önce en az bir şube ekleyin.',

    // Sections
    'section.add' => 'Şube Ekle',
    'section.edit' => 'Şubeyi Düzenle',
    'section.delete' => 'Şubeyi Sil',
    'section.code' => 'Şube Kodu',
    'section.instructor' => 'Öğretim Üyesi',
    'section.select_instructor' => 'Öğretim Üyesi Seçin',
    'section.location' => 'Konum',
    'section.capacity' => 'Kapasite',
    'section.enrolled' => 'Kayıtlı',
    'section.times' => 'Ders Saatleri',
    'section.add_time' => 'Saat Ekle',

    // Days
    'day.monday' => 'Pazartesi',
    'day.tuesday' => 'Salı',
    'day.wednesday' => 'Çarşamba',
    'day.thursday' => 'Perşembe',
    'day.friday' => 'Cuma',
    'day.saturday' => 'Cumartesi',
    'day.sunday' => 'Pazar',
    'day.mon' => 'Pzt',
    'day.tue' => 'Sal',
    'day.wed' => 'Çar',
    'day.thu' => 'Per',
    'day.fri' => 'Cum',
    'day.sat' => 'Cmt',
    'day.sun' => 'Paz',

    // Preferences
    'pref.title' => 'Tercihler',
    'pref.avoid_morning' => 'Sabah derslerinden kaçın',
    'pref.prefer_compact' => 'Yoğun program tercih et',
    'pref.max_gap' => 'Maksimum boşluk',
    'pref.max_gap_help' => 'Dersler arası izin verilen maksimum süre',
    'pref.start_time' => 'Tercih edilen başlangıç saati',
    'pref.end_time' => 'Tercih edilen bitiş saati',
    'pref.blocked_days' => 'Engellenen günler',
    'pref.minutes' => 'dakika',

    // Scoring
    'score.gap' => 'Boşluk Puanı',
    'score.time_pref' => 'Zaman Tercihi',
    'score.day_balance' => 'Gün Dengesi',
    'score.compactness' => 'Yoğunluk',
    'score.morning' => 'Sabah Kaçınma',

    // Actions
    'action.save' => 'Kaydet',
    'action.delete' => 'Sil',
    'action.edit' => 'Düzenle',
    'action.cancel' => 'İptal',
    'action.confirm' => 'Onayla',
    'action.close' => 'Kapat',
    'action.back' => 'Geri',
    'action.next' => 'İleri',
    'action.submit' => 'Gönder',

    // Messages
    'msg.saved' => 'Başarıyla kaydedildi',
    'msg.deleted' => 'Başarıyla silindi',
    'msg.updated' => 'Başarıyla güncellendi',
    'msg.error' => 'Bir hata oluştu',
    'msg.confirm_delete' => 'Silmek istediğinize emin misiniz?',
    'msg.required_field' => 'Bu alan zorunludur',
    'msg.invalid_time' => 'Geçersiz saat formatı',

    // Auth
    'auth.email' => 'E-posta',
    'auth.password' => 'Şifre',
    'auth.password_confirm' => 'Şifre Tekrar',
    'auth.password_help' => 'En az 8 karakter olmalıdır',
    'auth.name' => 'Ad Soyad',
    'auth.login' => 'Giriş Yap',
    'auth.logout' => 'Çıkış',
    'auth.register' => 'Kayıt Ol',
    'auth.forgot_password' => 'Şifremi Unuttum',
    'auth.remember' => 'Beni Hatırla',
    'auth.login_failed' => 'E-posta veya şifre hatalı',
    'auth.registered' => 'Kayıt başarılı. Giriş yapabilirsiniz.',
    'auth.invalid_credentials' => 'E-posta veya şifre hatalı',
    'auth.no_account' => 'Hesabınız yok mu?',
    'auth.have_account' => 'Zaten hesabınız var mı?',
    'auth.password_mismatch' => 'Şifreler eşleşmiyor',
    'auth.password_too_short' => 'Şifre en az 8 karakter olmalıdır',
    'auth.email_exists' => 'Bu e-posta adresi zaten kullanılıyor',
    'auth.csrf_error' => 'Güvenlik doğrulaması başarısız',
    'auth.oauth_failed' => 'Giriş başarısız. Lütfen tekrar deneyin.',
    'auth.google_login' => 'Google ile Giriş Yap',
    'auth.google_register' => 'Google ile Kayıt Ol',
    'auth.or' => 'veya',

    // Roles
    'role.admin' => 'Yönetici',
    'role.customer' => 'Öğrenci',
    'role.instructor' => 'Öğretmen',

    // Admin
    'admin.dashboard' => 'Yönetim Paneli',
    'admin.users' => 'Kullanıcılar',
    'admin.total_users' => 'Toplam Kullanıcı',
    'admin.premium_users' => 'Premium Kullanıcı',
    'admin.total_courses' => 'Toplam Ders',
    'admin.total_schedules' => 'Toplam Program',
    'admin.add_user' => 'Kullanıcı Ekle',
    'admin.edit_user' => 'Kullanıcı Düzenle',
    'admin.role' => 'Rol',
    'admin.created' => 'Oluşturulma',
    'admin.actions' => 'İşlemler',
    'admin.all' => 'Tümü',
    'admin.password_optional' => 'Şifre değiştirmek istemiyorsanız boş bırakın',
    'admin.premium' => 'Premium',
    'admin.create_instructor' => 'Öğretmen Oluştur',

    // Instructor
    'instructor.my_schedule' => 'Ders Programım',
    'instructor.schedule_subtitle' => 'Size atanan derslerin programı',
    'instructor.no_sections' => 'Size atanmış ders bulunmamaktadır',
    'instructor.invite' => 'Öğretmen Davet Et',
    'instructor.invite_title' => 'Yeni Öğretmen Davet Et',
    'instructor.invite_success' => 'Öğretmen başarıyla davet edildi',

    // Messages (additional)
    'msg.loading' => 'Yükleniyor...',
    'msg.no_data' => 'Veri bulunamadı',
    'msg.success' => 'İşlem başarılı!',

    // Validation
    'validation.required' => ':field alanı zorunludur',
    'validation.email' => 'Geçerli bir e-posta adresi giriniz',
    'validation.min' => ':field en az :min karakter olmalıdır',
    'validation.max' => ':field en fazla :max karakter olmalıdır',
    'validation.unique' => 'Bu :field zaten kullanılıyor',

    // Pricing & Subscription
    'pricing.title' => 'Fiyatlandırma',
    'pricing.upgrade_title' => 'Premium\'a Yükselt',
    'pricing.upgrade_subtitle' => 'Akıllı ders programı planlayıcısının tüm özelliklerine erişin',
    'pricing.popular' => 'En Popüler',
    'pricing.month' => 'ay',
    'pricing.billed_monthly' => 'Aylık faturalandırılır',
    'pricing.feature_unlimited' => 'Sınırsız program oluşturma',
    'pricing.feature_smart' => 'Akıllı çakışma algılama',
    'pricing.feature_save' => 'Programları kaydetme ve paylaşma',
    'pricing.feature_export' => 'PDF ve takvim dışa aktarma',
    'pricing.feature_support' => 'Öncelikli destek',
    'pricing.subscribe_now' => 'Şimdi Abone Ol',
    'pricing.coming_soon' => 'Ödeme sistemi yakında aktif olacak!',
    'pricing.already_premium' => 'Premium üyeliğiniz aktif',
    'pricing.not_premium' => 'Premium üyeliğiniz bulunmuyor',
    'pricing.back_home' => '← Ana Sayfaya Dön',
    // Landing page pricing
    'pricing.free_title' => 'Ücretsiz',
    'pricing.premium_title' => 'Premium',
    'pricing.max_courses' => 'Maksimum 5 ders',
    'pricing.basic_schedule' => 'Temel program oluşturma',
    'pricing.unlimited_courses' => 'Sınırsız ders',
    'pricing.advanced_algorithm' => 'Gelişmiş algoritma',
    'pricing.export_all' => 'Tüm dışa aktarma seçenekleri',
    'pricing.priority_support' => 'Öncelikli destek',
    'pricing.start_trial' => 'Denemeyi Başlat',
    'pricing.all_rights' => 'Tüm hakları saklıdır.',

    // Settings - Test Toggle
    'settings.test_section' => 'Test Paneli',
    'settings.test_description' => 'Sadece test amaçlı. Premium durumunu değiştirin.',
    'settings.mark_paid' => 'Ödendi Olarak İşaretle',
    'settings.mark_unpaid' => 'Ödenmedi Olarak İşaretle',
    'settings.premium_status' => 'Premium durumu güncellendi',

    // Sharing & Referral
    'share.title' => 'Programı Paylaş',
    'share.toggle' => 'Paylaşımı Aç/Kapat',
    'share.enabled' => 'Paylaşım aktif',
    'share.disabled' => 'Paylaşım kapalı',
    'share.copy_link' => 'Linki Kopyala',
    'share.copied' => 'Link kopyalandı!',
    'share.with_classmates' => 'Sınıf arkadaşlarınla paylaş',
    
    'referral.title' => 'Arkadaşını Davet Et',
    'referral.description' => 'Referans linkinizi paylaşın ve arkadaşlarınızı davet edin.',
    'referral.your_code' => 'Referans Kodunuz',
    'referral.generate' => 'Kod Oluştur',
    'referral.copy_link' => 'Linki Kopyala',
    'referral.copied' => 'Referans linki kopyalandı!',
    
    // Export
    'export.title' => 'Dışa Aktar',
    'export.pdf' => 'PDF İndir',
    'export.png' => 'Resim İndir (PNG)',
    'export.wallpaper' => 'Duvar Kağıdı olarak kaydet',
    'export.generating' => 'Oluşturuluyor...',

    // CMS
    'cms.site_settings' => 'Site Ayarları',
    'cms.slider' => 'Slider',
    'cms.footer' => 'Footer',
    'cms.about' => 'Hakkımızda',
    'cms.contact' => 'İletişim',
    'cms.add_slide' => 'Slayt Ekle',
    'cms.contact_email' => 'E-posta',
    'cms.contact_phone' => 'Telefon',
    'cms.contact_address' => 'Adres',
    'cms.copyright' => 'Telif Hakkı',
    'cms.about_title' => 'Başlık',
    'cms.about_content' => 'İçerik',
    'cms.about_mission' => 'Misyon',
    'cms.contact_title' => 'Başlık',
    'cms.contact_content' => 'İçerik',
    'cms.response_time' => 'Yanıt Süresi',

    // Landing Page
    'landing.hero_title' => 'Akıllı Ders Programı Planlayıcı',
    'landing.hero_subtitle' => 'Çakışmasız, optimize edilmiş ders programları saniyeler içinde',
    'landing.get_started' => 'Hemen Başla',
    'landing.learn_more' => 'Daha Fazla Bilgi',
    'landing.features_title' => 'Özellikler',
    'landing.feature_smart' => 'Akıllı Algoritma',
    'landing.feature_smart_desc' => 'Yapay zeka destekli algoritma ile en uygun programı bulun',
    'landing.feature_conflict' => 'Çakışma Kontrolü',
    'landing.feature_conflict_desc' => 'Otomatik çakışma tespiti ve önleme',
    'landing.feature_export' => 'Kolay Dışa Aktarma',
    'landing.feature_export_desc' => 'PDF, PNG veya duvar kağıdı olarak indirin',
    'landing.feature_share' => 'Paylaşım',
    'landing.feature_share_desc' => 'Programınızı arkadaşlarınızla paylaşın',
    'landing.about_title' => 'Hakkımızda',
    'landing.contact_title' => 'İletişim',
    'landing.contact_form_name' => 'Adınız',
    'landing.contact_form_email' => 'E-posta',
    'landing.contact_form_message' => 'Mesajınız',
    'landing.contact_form_send' => 'Gönder',

    // Navigation
    'nav.home' => 'Ana Sayfa',
    'nav.features' => 'Özellikler',
    'nav.pricing' => 'Fiyatlandırma',
    'nav.about' => 'Hakkımızda',
    'nav.contact' => 'İletişim',
];
