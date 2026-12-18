<?php
$pageTitle = 'Site & Profile Settings';
require_once __DIR__ . '/admin_header.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $settingsKeys = [
        'site_title', 'site_description', 'nav_brand',
        'hero_name', 'hero_role', 'hero_lead', 'hero_cta_text', 'hero_resume_label', 'hero_image_alt',
        'about_heading', 'about_bio',
        'education_heading', 'skills_heading', 'projects_heading', 'experience_heading',
        'contact_heading', 'contact_text', 'contact_email',
        'footer_credit'
    ];

    foreach ($settingsKeys as $key) {
        if (isset($_POST[$key])) {
            upsertSetting($key, trim($_POST[$key]));
        }
    }

    if (!empty($_FILES['hero_image_file']['name'])) {
        $uploaded = uploadImage($_FILES['hero_image_file']);
        if ($uploaded) {
            upsertSetting('hero_image', $uploaded);
        } else {
            setFlash('admin', 'Hero image upload failed. Choose a valid JPG, PNG, GIF, SVG, or WebP file.', 'error');
            header('Location: settings.php');
            exit;
        }
    }

    if (!empty($_FILES['hero_resume_file_upload']['name'])) {
        $uploadedDoc = uploadFile($_FILES['hero_resume_file_upload'], 'assets/uploads/', ['pdf', 'doc', 'docx']);
        if ($uploadedDoc) {
            upsertSetting('hero_resume_file', $uploadedDoc);
        } else {
            setFlash('admin', 'Resume upload failed. Please upload a PDF, DOC, or DOCX file.', 'error');
            header('Location: settings.php');
            exit;
        }
    }

    setFlash('admin', 'Site and profile settings updated successfully!');
    header('Location: settings.php');
    exit;
}

$s = getAllSettings(true);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Site &amp; Profile Settings</h1>
        <p class="page-subtitle">Edit your brand, hero banner, portrait, resume, section headings, biography, contact info, and footer.</p>
    </div>
</div>

<form action="settings.php" method="POST" enctype="multipart/form-data">

    <div class="card">
        <div class="card-title">1. Site Metadata &amp; Navigation</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="site_title">Browser Page Title</label>
                <input type="text" id="site_title" name="site_title" class="form-control" value="<?= e($s['site_title'] ?? 'Jaymie Margaret Tuble | Portfolio') ?>" required>
            </div>
            <div class="form-group">
                <label for="nav_brand">Header Brand Name</label>
                <input type="text" id="nav_brand" name="nav_brand" class="form-control" value="<?= e($s['nav_brand'] ?? 'Jaymie Margaret') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="site_description">Meta Description (SEO)</label>
                <input type="text" id="site_description" name="site_description" class="form-control" value="<?= e($s['site_description'] ?? '') ?>" required>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">2. Hero Banner &amp; Files</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="hero_name">Hero Heading (Use newline for line break)</label>
                <textarea id="hero_name" name="hero_name" class="form-control" rows="2" required><?= e($s['hero_name'] ?? "Jaymie Margaret\nTuble") ?></textarea>
            </div>
            <div class="form-group">
                <label for="hero_role">Role / Subtitle</label>
                <input type="text" id="hero_role" name="hero_role" class="form-control" value="<?= e($s['hero_role'] ?? 'Web and database developer') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="hero_lead">Hero Lead Paragraph</label>
                <textarea id="hero_lead" name="hero_lead" class="form-control" rows="3" required><?= e($s['hero_lead'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="hero_cta_text">Primary Button Label</label>
                <input type="text" id="hero_cta_text" name="hero_cta_text" class="form-control" value="<?= e($s['hero_cta_text'] ?? 'See my projects') ?>" required>
            </div>
            <div class="form-group">
                <label for="hero_resume_label">Resume Button Label</label>
                <input type="text" id="hero_resume_label" name="hero_resume_label" class="form-control" value="<?= e($s['hero_resume_label'] ?? 'Download resume') ?>" required>
            </div>
            <div class="form-group">
                <label for="hero_image_file">Portrait Image</label>
                <input type="file" id="hero_image_file" name="hero_image_file" class="form-control" accept="image/*">
                <div class="file-preview">
                    <img src="<?= e(assetUrl($s['hero_image'] ?? 'profile.png', '../')) ?>" alt="Portrait" class="preview-thumb" onerror="this.src='../profile.png'">
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Current: <code><?= !empty($s['hero_image']) && strpos($s['hero_image'], 'data:') === 0 ? 'Uploaded image (embedded)' : e($s['hero_image'] ?? 'profile.png') ?></code></span>
                </div>
            </div>
            <div class="form-group">
                <label for="hero_image_alt">Portrait Alt Text</label>
                <input type="text" id="hero_image_alt" name="hero_image_alt" class="form-control" value="<?= e($s['hero_image_alt'] ?? 'Portrait of Jaymie Margaret Tuble') ?>">
                <label for="hero_resume_file_upload" style="margin-top: 14px;">Upload New Resume (PDF/DOC/DOCX)</label>
                <input type="file" id="hero_resume_file_upload" name="hero_resume_file_upload" class="form-control" accept=".pdf,.doc,.docx">
                <span style="font-size: 0.82rem; color: var(--text-secondary); display: block; margin-top: 6px;">Current file: <code><?= e($s['hero_resume_file'] ?? 'resume.docx') ?></code></span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">3. About &amp; Section Headings</div>
        <div class="form-grid">
            <div class="form-group full-width">
                <label for="about_heading">About Section Heading</label>
                <input type="text" id="about_heading" name="about_heading" class="form-control" value="<?= e($s['about_heading'] ?? 'From problem to working system.') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="about_bio">About Paragraphs (separate paragraphs with a blank line)</label>
                <textarea id="about_bio" name="about_bio" class="form-control" rows="5" required><?= e($s['about_bio'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="education_heading">Education Heading</label>
                <input type="text" id="education_heading" name="education_heading" class="form-control" value="<?= e($s['education_heading'] ?? 'Where I’m learning.') ?>" required>
            </div>
            <div class="form-group">
                <label for="skills_heading">Skills Heading</label>
                <input type="text" id="skills_heading" name="skills_heading" class="form-control" value="<?= e($s['skills_heading'] ?? 'What I work with.') ?>" required>
            </div>
            <div class="form-group">
                <label for="projects_heading">Projects Heading</label>
                <input type="text" id="projects_heading" name="projects_heading" class="form-control" value="<?= e($s['projects_heading'] ?? 'Things I’ve built.') ?>" required>
            </div>
            <div class="form-group">
                <label for="experience_heading">Experience Heading</label>
                <input type="text" id="experience_heading" name="experience_heading" class="form-control" value="<?= e($s['experience_heading'] ?? 'Beyond the code.') ?>" required>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">4. Contact &amp; Footer</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="contact_heading">Contact Heading</label>
                <input type="text" id="contact_heading" name="contact_heading" class="form-control" value="<?= e($s['contact_heading'] ?? 'Let’s work together.') ?>" required>
            </div>
            <div class="form-group">
                <label for="contact_email">Contact Email</label>
                <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?= e($s['contact_email'] ?? 'jaymiemargaret21@gmail.com') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="contact_text">Contact Intro Text (appears before email link)</label>
                <input type="text" id="contact_text" name="contact_text" class="form-control" value="<?= e($s['contact_text'] ?? 'I’m open to internship and OJT opportunities. Email me at') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="footer_credit">Footer Text</label>
                <input type="text" id="footer_credit" name="footer_credit" class="form-control" value="<?= e($s['footer_credit'] ?? '© 2026 Jaymie Margaret Tuble') ?>" required>
            </div>
        </div>
    </div>

    <div style="margin-bottom: 40px;">
        <button type="submit" class="btn btn-primary" style="padding: 12px 26px; font-size: 0.98rem;">
            Save All Site Settings
        </button>
    </div>

</form>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
