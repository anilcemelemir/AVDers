<div class="page-header">
    <h1 class="page-title"><?= e(__('cms.site_settings')) ?></h1>
</div>

<div class="tabs cms-tabs">
    <button class="tab-btn active" data-cms-tab="slider"><?= e(__('cms.slider')) ?></button>
    <button class="tab-btn" data-cms-tab="footer"><?= e(__('cms.footer')) ?></button>
    <button class="tab-btn" data-cms-tab="about"><?= e(__('cms.about')) ?></button>
    <button class="tab-btn" data-cms-tab="contact"><?= e(__('cms.contact')) ?></button>
    <button class="tab-btn" data-cms-tab="seo">SEO Ayarları</button>
</div>

<!-- Slider Tab -->
<div id="cms-slider" class="cms-tab-content active">
    <div class="card card-glass">
        <div class="card-body">
            <div id="slider-items-container"></div>
            <button class="btn btn-secondary btn-sm mt-4" onclick="addSliderItem()">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <?= e(__('cms.add_slide')) ?>
            </button>
            <button class="btn btn-primary btn-sm mt-4 ml-2" onclick="saveSliderSettings()">
                <?= e(__('action.save')) ?>
            </button>
        </div>
    </div>
</div>

<!-- Footer Tab -->
<div id="cms-footer" class="cms-tab-content">
    <div class="card card-glass">
        <div class="card-body">
            <form id="footer-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="footer-email"><?= e(__('cms.contact_email')) ?></label>
                        <input type="email" id="footer-email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="footer-phone"><?= e(__('cms.contact_phone')) ?></label>
                        <input type="text" id="footer-phone" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="footer-address"><?= e(__('cms.contact_address')) ?></label>
                    <input type="text" id="footer-address" class="form-control">
                </div>
                <div class="form-group">
                    <label for="footer-copyright"><?= e(__('cms.copyright')) ?></label>
                    <input type="text" id="footer-copyright" class="form-control">
                </div>
                <h4 class="mt-4 mb-2">Sosyal Medya</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label for="footer-facebook">Facebook URL</label>
                        <input type="url" id="footer-facebook" class="form-control" placeholder="https://facebook.com/...">
                    </div>
                    <div class="form-group">
                        <label for="footer-twitter">Twitter URL</label>
                        <input type="url" id="footer-twitter" class="form-control" placeholder="https://twitter.com/...">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="footer-instagram">Instagram URL</label>
                        <input type="url" id="footer-instagram" class="form-control" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group">
                        <label for="footer-linkedin">LinkedIn URL</label>
                        <input type="url" id="footer-linkedin" class="form-control" placeholder="https://linkedin.com/...">
                    </div>
                </div>
                <button type="button" class="btn btn-primary btn-sm mt-2" onclick="saveFooterSettings()">
                    <?= e(__('action.save')) ?>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- About Tab -->
<div id="cms-about" class="cms-tab-content">
    <div class="card card-glass">
        <div class="card-body">
            <form id="about-form">
                <div class="form-group">
                    <label for="about-title"><?= e(__('cms.about_title')) ?></label>
                    <input type="text" id="about-title" class="form-control">
                </div>
                <div class="form-group">
                    <label for="about-content"><?= e(__('cms.about_content')) ?></label>
                    <textarea id="about-content" class="form-control" rows="6"></textarea>
                </div>
                <div class="form-group">
                    <label for="about-mission"><?= e(__('cms.about_mission')) ?></label>
                    <textarea id="about-mission" class="form-control" rows="4"></textarea>
                </div>
                <button type="button" class="btn btn-primary btn-sm" onclick="saveAboutSettings()">
                    <?= e(__('action.save')) ?>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Contact Tab -->
<div id="cms-contact" class="cms-tab-content">
    <div class="card card-glass">
        <div class="card-body">
            <form id="contact-form">
                <div class="form-group">
                    <label for="contact-title"><?= e(__('cms.contact_title')) ?></label>
                    <input type="text" id="contact-title" class="form-control">
                </div>
                <div class="form-group">
                    <label for="contact-content"><?= e(__('cms.contact_content')) ?></label>
                    <textarea id="contact-content" class="form-control" rows="4"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact-email"><?= e(__('cms.contact_email')) ?></label>
                        <input type="email" id="contact-email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="contact-response"><?= e(__('cms.response_time')) ?></label>
                        <input type="text" id="contact-response" class="form-control">
                    </div>
                </div>
                <button type="button" class="btn btn-primary btn-sm" onclick="saveContactSettings()">
                    <?= e(__('action.save')) ?>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- SEO Ayarları Tab -->
<div id="cms-seo" class="cms-tab-content">
    <div class="card card-glass">
        <div class="card-body">
            <form id="seo-form">
                <h4 class="mb-4">Site Bilgileri</h4>
                <div class="form-group">
                    <label for="seo-site-title">Site Başlığı</label>
                    <input type="text" id="seo-site-title" class="form-control" placeholder="AVDers - Ders Programı Planlayıcısı">
                </div>
                <div class="form-group">
                    <label for="seo-description">Site Açıklaması (Meta Description)</label>
                    <textarea id="seo-description" class="form-control" rows="3" placeholder="Sitenizin kısa açıklaması..."></textarea>
                </div>
                <div class="form-group">
                    <label for="seo-keywords">Anahtar Kelimeler (Meta Keywords)</label>
                    <input type="text" id="seo-keywords" class="form-control" placeholder="ders programı, planlama, üniversite">
                    <small class="form-help">Virgülle ayırarak yazın</small>
                </div>
                
                <h4 class="mt-4 mb-4">Görsel Ayarları</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Favicon</label>
                        <div class="image-upload-wrapper">
                            <div class="image-preview image-preview-sm" id="favicon-preview">
                                <span style="color: var(--color-text-muted); font-size: 0.7rem;">32x32</span>
                            </div>
                            <div>
                                <label class="btn btn-secondary btn-sm image-upload-btn">
                                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                        <polyline points="17 8 12 3 7 8"/>
                                        <line x1="12" y1="3" x2="12" y2="15"/>
                                    </svg>
                                    Favicon Seç
                                    <input type="file" accept="image/*,.ico" onchange="uploadSeoImage(this, 'favicon')">
                                </label>
                                <input type="hidden" id="seo-favicon" class="seo-image-input">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Site Logosu</label>
                        <div class="image-upload-wrapper">
                            <div class="image-preview" id="logo-preview">
                                <span style="color: var(--color-text-muted); font-size: 0.8rem;">Logo</span>
                            </div>
                            <div>
                                <label class="btn btn-secondary btn-sm image-upload-btn">
                                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                        <polyline points="17 8 12 3 7 8"/>
                                        <line x1="12" y1="3" x2="12" y2="15"/>
                                    </svg>
                                    Logo Seç
                                    <input type="file" accept="image/*" onchange="uploadSeoImage(this, 'logo')">
                                </label>
                                <input type="hidden" id="seo-logo" class="seo-image-input">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>OG Image (Paylaşım Görseli)</label>
                    <div class="image-upload-wrapper">
                        <div class="image-preview image-preview-lg" id="og-image-preview">
                            <span style="color: var(--color-text-muted); font-size: 0.8rem;">1200x630</span>
                        </div>
                        <div>
                            <label class="btn btn-secondary btn-sm image-upload-btn">
                                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                OG Image Seç
                                <input type="file" accept="image/*" onchange="uploadSeoImage(this, 'og_image')">
                            </label>
                            <input type="hidden" id="seo-og-image" class="seo-image-input">
                            <small class="form-help">Sosyal medyada paylaşıldığında görünecek görsel (1200x630 önerilir)</small>
                        </div>
                    </div>
                </div>
                
                <h4 class="mt-4 mb-4">Open Graph Ayarları</h4>
                <div class="form-group">
                    <label for="seo-og-title">OG Title</label>
                    <input type="text" id="seo-og-title" class="form-control" placeholder="Paylaşım başlığı (boş bırakılırsa site başlığı kullanılır)">
                </div>
                <div class="form-group">
                    <label for="seo-og-description">OG Description</label>
                    <textarea id="seo-og-description" class="form-control" rows="2" placeholder="Paylaşım açıklaması"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="seo-og-type">OG Type</label>
                        <select id="seo-og-type" class="form-control">
                            <option value="website">Website</option>
                            <option value="article">Article</option>
                            <option value="product">Product</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="seo-twitter-card">Twitter Card</label>
                        <select id="seo-twitter-card" class="form-control">
                            <option value="summary_large_image">Büyük Görsel</option>
                            <option value="summary">Özet</option>
                        </select>
                    </div>
                </div>
                
                <button type="button" class="btn btn-primary btn-sm mt-4" onclick="saveSeoSettings()">
                    <?= e(__('action.save')) ?>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.cms-tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid var(--color-border);
    padding-bottom: 1rem;
}
.cms-tab-content {
    display: none;
}
.cms-tab-content.active {
    display: block;
}
.slider-item-card {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    position: relative;
}
.slider-item-card .remove-btn {
    position: absolute;
    top: 1rem;
    right: 1rem;
}
.form-row {
    display: flex;
    gap: 1rem;
}
.form-row .form-group {
    flex: 1;
}
.mt-4 {
    margin-top: 1rem;
}
.ml-2 {
    margin-left: 0.5rem;
}
.mb-2 {
    margin-bottom: 0.5rem;
}
.image-upload-wrapper {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}
.image-preview {
    width: 150px;
    height: 100px;
    border: 2px dashed var(--color-border);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--color-bg);
    flex-shrink: 0;
}
.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.image-preview.has-image {
    border-style: solid;
}
.image-upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}
.image-upload-btn input[type="file"] {
    display: none;
}
.image-preview-sm {
    width: 48px;
    height: 48px;
}
.image-preview-lg {
    width: 240px;
    height: 126px;
}
.form-help {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: var(--color-text-muted);
}
.mb-4 {
    margin-bottom: 1rem;
}
</style>

<script>
let cmsSettings = {};

// CMS Tab switching
document.querySelectorAll('.cms-tabs .tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.cms-tabs .tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.cms-tab-content').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('cms-' + btn.dataset.cmsTab).classList.add('active');
    });
});

// Load CMS settings on page load
document.addEventListener('DOMContentLoaded', loadCmsSettings);

async function loadCmsSettings() {
    try {
        const res = await fetch('/api/admin/settings');
        cmsSettings = await res.json();
        renderSliderItems(cmsSettings.slider || []);
        populateFooterForm(cmsSettings.footer || {});
        populateAboutForm(cmsSettings.about_us || {});
        populateContactForm(cmsSettings.contact || {});
        populateSeoForm(cmsSettings.seo || {});
    } catch (e) {
        console.error('Failed to load CMS settings:', e);
    }
}

// Escape HTML for safety
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

// Slider items
function renderSliderItems(items) {
    const container = document.getElementById('slider-items-container');
    container.innerHTML = items.map((item, index) => `
        <div class="slider-item-card" data-index="${index}">
            <button type="button" class="btn btn-ghost btn-sm remove-btn" onclick="removeSliderItem(${index})">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
            <div class="form-group">
                <label>Başlık</label>
                <input type="text" class="form-control slider-title" value="${escapeHtml(item.title || '')}">
            </div>
            <div class="form-group">
                <label>Açıklama</label>
                <textarea class="form-control slider-description" rows="2">${escapeHtml(item.description || '')}</textarea>
            </div>
            <div class="form-group">
                <label>Görsel</label>
                <div class="image-upload-wrapper">
                    <div class="image-preview ${item.image ? 'has-image' : ''}" id="preview-${index}">
                        ${item.image ? `<img src="${escapeHtml(item.image)}" alt="Preview">` : '<span style="color: var(--color-text-muted); font-size: 0.8rem;">Görsel Yok</span>'}
                    </div>
                    <div>
                        <label class="btn btn-secondary btn-sm image-upload-btn">
                            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Görsel Seç
                            <input type="file" accept="image/*" onchange="uploadSliderImage(this, ${index})">
                        </label>
                        <input type="hidden" class="slider-image" value="${escapeHtml(item.image || '')}">
                    </div>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Buton Metni</label>
                    <input type="text" class="form-control slider-cta-text" value="${escapeHtml(item.cta_text || '')}">
                </div>
                <div class="form-group">
                    <label>Buton Linki</label>
                    <input type="text" class="form-control slider-cta-link" value="${escapeHtml(item.cta_link || '')}">
                </div>
            </div>
        </div>
    `).join('');
}

function addSliderItem() {
    const items = gatherSliderItems();
    items.push({ title: '', description: '', image: '', cta_text: '', cta_link: '' });
    renderSliderItems(items);
}

function removeSliderItem(index) {
    const items = gatherSliderItems();
    items.splice(index, 1);
    renderSliderItems(items);
}

function gatherSliderItems() {
    const cards = document.querySelectorAll('.slider-item-card');
    return Array.from(cards).map(card => ({
        title: card.querySelector('.slider-title').value,
        description: card.querySelector('.slider-description').value,
        image: card.querySelector('.slider-image').value,
        cta_text: card.querySelector('.slider-cta-text').value,
        cta_link: card.querySelector('.slider-cta-link').value
    }));
}

async function uploadSliderImage(input, index) {
    const file = input.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('image', file);
    
    try {
        const res = await fetch('/api/admin/upload', {
            method: 'POST',
            body: formData
        });
        const result = await res.json();
        if (result.url) {
            // Update the hidden input and preview
            const card = document.querySelector(`.slider-item-card[data-index="${index}"]`);
            card.querySelector('.slider-image').value = result.url;
            const preview = card.querySelector('.image-preview');
            preview.innerHTML = `<img src="${result.url}" alt="Preview">`;
            preview.classList.add('has-image');
        } else {
            alert(result.error || 'Yükleme hatası');
        }
    } catch (e) {
        console.error('Upload failed:', e);
        alert('Görsel yüklenirken hata oluştu');
    }
}

async function saveSliderSettings() {
    const items = gatherSliderItems();
    await saveCmsSetting('slider', items);
}

// Footer settings
function populateFooterForm(data) {
    document.getElementById('footer-email').value = data.contact_email || '';
    document.getElementById('footer-phone').value = data.contact_phone || '';
    document.getElementById('footer-address').value = data.contact_address || '';
    document.getElementById('footer-copyright').value = data.copyright || '';
    document.getElementById('footer-facebook').value = data.social_facebook || '';
    document.getElementById('footer-twitter').value = data.social_twitter || '';
    document.getElementById('footer-instagram').value = data.social_instagram || '';
    document.getElementById('footer-linkedin').value = data.social_linkedin || '';
}

async function saveFooterSettings() {
    const footer = {
        contact_email: document.getElementById('footer-email').value,
        contact_phone: document.getElementById('footer-phone').value,
        contact_address: document.getElementById('footer-address').value,
        copyright: document.getElementById('footer-copyright').value,
        social_facebook: document.getElementById('footer-facebook').value,
        social_twitter: document.getElementById('footer-twitter').value,
        social_instagram: document.getElementById('footer-instagram').value,
        social_linkedin: document.getElementById('footer-linkedin').value
    };
    await saveCmsSetting('footer', footer);
}

// About settings
function populateAboutForm(data) {
    document.getElementById('about-title').value = data.title || '';
    document.getElementById('about-content').value = data.content || '';
    document.getElementById('about-mission').value = data.mission || '';
}

async function saveAboutSettings() {
    const about = {
        title: document.getElementById('about-title').value,
        content: document.getElementById('about-content').value,
        mission: document.getElementById('about-mission').value
    };
    await saveCmsSetting('about_us', about);
}

// Contact settings
function populateContactForm(data) {
    document.getElementById('contact-title').value = data.title || '';
    document.getElementById('contact-content').value = data.content || '';
    document.getElementById('contact-email').value = data.email || '';
    document.getElementById('contact-response').value = data.response_time || '';
}

async function saveContactSettings() {
    const contact = {
        title: document.getElementById('contact-title').value,
        content: document.getElementById('contact-content').value,
        email: document.getElementById('contact-email').value,
        response_time: document.getElementById('contact-response').value
    };
    await saveCmsSetting('contact', contact);
}

// Generic save function
async function saveCmsSetting(key, value) {
    try {
        const res = await fetch(`/api/admin/settings/${key}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(value)
        });
        const result = await res.json();
        if (result.success) {
            alert('Kaydedildi!');
        } else {
            alert(result.error || 'Hata oluştu');
        }
    } catch (e) {
        console.error('Failed to save setting:', e);
        alert('Kaydetme hatası');
    }
}

// SEO Settings
function populateSeoForm(data) {
    document.getElementById('seo-site-title').value = data.site_title || '';
    document.getElementById('seo-description').value = data.meta_description || '';
    document.getElementById('seo-keywords').value = data.meta_keywords || '';
    document.getElementById('seo-favicon').value = data.favicon || '';
    document.getElementById('seo-logo').value = data.logo || '';
    document.getElementById('seo-og-image').value = data.og_image || '';
    document.getElementById('seo-og-title').value = data.og_title || '';
    document.getElementById('seo-og-description').value = data.og_description || '';
    document.getElementById('seo-og-type').value = data.og_type || 'website';
    document.getElementById('seo-twitter-card').value = data.twitter_card || 'summary_large_image';
    
    // Update image previews
    if (data.favicon) {
        document.getElementById('favicon-preview').innerHTML = `<img src="${escapeHtml(data.favicon)}" alt="Favicon">`;
        document.getElementById('favicon-preview').classList.add('has-image');
    }
    if (data.logo) {
        document.getElementById('logo-preview').innerHTML = `<img src="${escapeHtml(data.logo)}" alt="Logo">`;
        document.getElementById('logo-preview').classList.add('has-image');
    }
    if (data.og_image) {
        document.getElementById('og-image-preview').innerHTML = `<img src="${escapeHtml(data.og_image)}" alt="OG Image">`;
        document.getElementById('og-image-preview').classList.add('has-image');
    }
}

async function uploadSeoImage(input, type) {
    const file = input.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('image', file);
    
    try {
        const res = await fetch('/api/admin/upload', {
            method: 'POST',
            body: formData
        });
        const result = await res.json();
        if (result.url) {
            const previewId = type === 'favicon' ? 'favicon-preview' : 
                              type === 'logo' ? 'logo-preview' : 'og-image-preview';
            const inputId = type === 'favicon' ? 'seo-favicon' : 
                            type === 'logo' ? 'seo-logo' : 'seo-og-image';
            
            document.getElementById(inputId).value = result.url;
            const preview = document.getElementById(previewId);
            preview.innerHTML = `<img src="${result.url}" alt="${type}">`;
            preview.classList.add('has-image');
        } else {
            alert(result.error || 'Yükleme hatası');
        }
    } catch (e) {
        console.error('Upload failed:', e);
        alert('Görsel yüklenirken hata oluştu');
    }
}

async function saveSeoSettings() {
    const seo = {
        site_title: document.getElementById('seo-site-title').value,
        meta_description: document.getElementById('seo-description').value,
        meta_keywords: document.getElementById('seo-keywords').value,
        favicon: document.getElementById('seo-favicon').value,
        logo: document.getElementById('seo-logo').value,
        og_image: document.getElementById('seo-og-image').value,
        og_title: document.getElementById('seo-og-title').value,
        og_description: document.getElementById('seo-og-description').value,
        og_type: document.getElementById('seo-og-type').value,
        twitter_card: document.getElementById('seo-twitter-card').value
    };
    await saveCmsSetting('seo', seo);
}
</script>

