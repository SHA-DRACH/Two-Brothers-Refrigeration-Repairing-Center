<?php
/**
 * Administrator: Site Settings.
 * The site's identity and appearance — logo, favicon, name, tagline, brand
 * colour, home page headline, footer text and social links — editable
 * without touching the code. Values are stored in tblsettings; uploaded
 * images go to uploads/media.
 */
require_once dirname(__DIR__) . '/includes/uploads.php';
require_once dirname(__DIR__) . '/includes/site.php';
requireRole('admin');

$pageTitle    = 'Site Settings';
$activeMenu   = 'settings';
$pageSubtitle = 'Logo, name, colours and the text that appears across the public website.';

const LOGO_MAX_BYTES = 2 * 1024 * 1024;
$errors = [];

if (isPost()) {
    requireCsrf();
    $action = post('action');

    /* ---------- logo / favicon upload or removal ---------- */
    if (in_array($action, ['logo', 'favicon'], true)) {
        $result = storeUpload($_FILES['image'] ?? null, MEDIA_DIR, IMAGE_TYPES, LOGO_MAX_BYTES);
        if (is_string($result)) {
            flashError(ucfirst($action) . ': ' . $result);
        } else {
            $old = site($action);
            saveSetting($action, $result['stored']);
            if ($old !== '') {
                deleteStoredFile(MEDIA_DIR, $old);
            }
            logActivity('admin', currentUserId(), 'settings_' . $action, $result['original']);
            flashSuccess($action === 'logo' ? 'The new logo is now shown across the site.' : 'The new browser icon has been saved.');
        }
        redirect('admin/settings.php');
    }
    if (in_array($action, ['removelogo', 'removefavicon'], true)) {
        $key = substr($action, 6);
        deleteStoredFile(MEDIA_DIR, site($key));
        saveSetting($key, '');
        flashSuccess($key === 'logo' ? 'The logo has been removed; the standard mark is shown instead.' : 'The browser icon has been reset.');
        redirect('admin/settings.php');
    }

    /* ---------- text and colour settings ---------- */
    if ($action === 'save') {
        $values = [
            'site_name'        => post('site_name'),
            'site_tagline'     => post('site_tagline'),
            'brand_color'      => strtolower(post('brand_color')),
            'hero_title'       => post('hero_title'),
            'hero_highlight'   => post('hero_highlight'),
            'hero_lead'        => post('hero_lead'),
            'footer_about'     => post('footer_about'),
            'social_facebook'  => post('social_facebook'),
            'social_whatsapp'  => post('social_whatsapp'),
            'social_instagram' => post('social_instagram'),
        ];
        if (mb_strlen($values['site_name']) < 2 || mb_strlen($values['site_name']) > 40) {
            $errors[] = 'The site name must be between 2 and 40 characters.';
        }
        if (mb_strlen($values['site_tagline']) > 60) {
            $errors[] = 'The tagline may be at most 60 characters.';
        }
        if (!preg_match('/^#[0-9a-f]{6}$/', $values['brand_color'])) {
            $errors[] = 'Please choose a valid brand colour.';
        }
        if (mb_strlen($values['hero_title']) < 10 || mb_strlen($values['hero_title']) > 90) {
            $errors[] = 'The home page headline must be between 10 and 90 characters.';
        }
        if ($values['hero_highlight'] !== '' && !str_contains($values['hero_title'], $values['hero_highlight'])) {
            $errors[] = 'The highlighted words must appear exactly in the headline.';
        }
        if (mb_strlen($values['hero_lead']) > 260 || mb_strlen($values['footer_about']) > 260) {
            $errors[] = 'The introduction and footer text may be at most 260 characters each.';
        }
        foreach (['social_facebook' => 'Facebook', 'social_whatsapp' => 'WhatsApp', 'social_instagram' => 'Instagram'] as $k => $label) {
            if ($values[$k] !== '' && (!filter_var($values[$k], FILTER_VALIDATE_URL) || !preg_match('#^https://#i', $values[$k]))) {
                $errors[] = "The $label link must be a full address beginning with https://";
            }
        }
        if (!$errors) {
            foreach ($values as $k => $v) {
                saveSetting($k, $v);
            }
            logActivity('admin', currentUserId(), 'settings_save', 'Site settings updated');
            flashSuccess('Site settings saved. The public website now uses them.');
            redirect('admin/settings.php');
        }
    }
}

$s       = isset($values) && $errors ? array_merge(siteSettings(), $values) : siteSettings();
$logo    = siteFileUrl('logo');
$favicon = siteFileUrl('favicon');

$pageActions = '<a class="btn btn-outline-primary" href="' . url('index.php') . '" target="_blank" rel="noopener">'
             . '<i class="bi bi-box-arrow-up-right"></i> View website</a>';

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-xl-4">
        <?php foreach ([
            ['logo',    'Site logo',    'image', 'Shown in the navigation bar, footer, sign-in screens and panel sidebar. A wide PNG with a transparent background works best.', $logo],
            ['favicon', 'Browser icon', 'app',   'The small icon in the browser tab. A square image, at least 64 × 64 pixels. Without one, the logo is used.', $favicon],
        ] as $i => [$key, $title, $icon, $help, $current]): ?>
            <div class="card mb-4" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>" id="<?= $key ?>">
                <div class="card-header"><i class="bi bi-<?= $icon ?> me-1"></i> <?= e($title) ?></div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <?php if ($current): ?>
                            <img class="logo-preview" src="<?= e($current) ?>" alt="Current <?= e(strtolower($title)) ?>">
                        <?php else: ?>
                            <span class="brand-mark" style="width:64px;height:64px;font-size:1.8rem;border-radius:16px"><i class="bi bi-snow2"></i></span>
                            <span class="small text-secondary">Using the standard mark.</span>
                        <?php endif; ?>
                    </div>
                    <p class="small text-secondary"><?= e($help) ?> JPG, PNG or WebP, up to <?= e(fmtBytes(LOGO_MAX_BYTES)) ?>.</p>
                    <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate data-upload-form>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="<?= $key ?>">
                        <div class="input-group">
                            <input type="file" class="form-control" name="image" required accept="<?= e(acceptAttr(IMAGE_TYPES)) ?>"
                                   aria-label="Choose a <?= e(strtolower($title)) ?>">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-upload"></i> <?= $current ? 'Replace' : 'Upload' ?></button>
                        </div>
                    </form>
                    <?php if ($current): ?>
                        <form method="post" class="mt-2">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="remove<?= $key ?>">
                            <button class="btn btn-sm btn-outline-secondary text-danger" type="submit"
                                    data-confirm="Remove the <?= e(strtolower($title)) ?>?"><i class="bi bi-trash"></i> Remove</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="card" data-aos="fade-up" data-aos-delay="120">
            <div class="card-header"><i class="bi bi-eye me-1"></i> Preview</div>
            <div class="card-body">
                <div class="rounded-3 p-3 d-flex align-items-center gap-2 text-white" style="background:#0a1730">
                    <?= siteBrand($s['site_name'], $s['site_tagline']) ?>
                </div>
                <p class="small text-secondary mt-2 mb-0">How the brand appears in the navigation bar.</p>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <form method="post" class="card needs-validation" novalidate data-aos="fade-up">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="save">
            <div class="card-header"><i class="bi bi-sliders me-1"></i> Identity, colour and website text</div>
            <div class="card-body">
                <h3 class="h6 text-secondary text-uppercase small mb-3" style="letter-spacing:.08em">Identity</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label class="form-label required" for="site_name">Site name</label>
                        <input class="form-control" id="site_name" name="site_name" maxlength="40" required value="<?= e($s['site_name']) ?>">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="site_tagline">Tagline</label>
                        <input class="form-control" id="site_tagline" name="site_tagline" maxlength="60" value="<?= e($s['site_tagline']) ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label required" for="brand_color">Brand colour</label>
                        <div class="d-flex gap-2">
                            <input type="color" class="form-control form-control-color color-swatch" id="brand_color" name="brand_color"
                                   value="<?= e($s['brand_color']) ?>" title="Choose the brand colour">
                            <button class="btn btn-outline-secondary" type="button"
                                    onclick="document.getElementById('brand_color').value='<?= SITE_DEFAULTS['brand_color'] ?>'">Reset to blue</button>
                        </div>
                        <div class="form-text">Used for buttons, links and highlights in every page.</div>
                    </div>
                </div>

                <h3 class="h6 text-secondary text-uppercase small mb-3" style="letter-spacing:.08em">Home page</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label required" for="hero_title">Headline</label>
                        <input class="form-control" id="hero_title" name="hero_title" maxlength="90" required value="<?= e($s['hero_title']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="hero_highlight">Highlighted words</label>
                        <input class="form-control" id="hero_highlight" name="hero_highlight" maxlength="40" value="<?= e($s['hero_highlight']) ?>">
                        <div class="form-text">Shown in the light-blue gradient; must appear in the headline.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="hero_lead">Introduction</label>
                        <textarea class="form-control" id="hero_lead" name="hero_lead" rows="2" maxlength="260"><?= e($s['hero_lead']) ?></textarea>
                    </div>
                </div>

                <h3 class="h6 text-secondary text-uppercase small mb-3" style="letter-spacing:.08em">Footer and social media</h3>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="footer_about">Footer description</label>
                        <textarea class="form-control" id="footer_about" name="footer_about" rows="2" maxlength="260"><?= e($s['footer_about']) ?></textarea>
                    </div>
                    <?php foreach (['social_facebook' => ['Facebook page', 'facebook'], 'social_whatsapp' => ['WhatsApp link', 'whatsapp'], 'social_instagram' => ['Instagram profile', 'instagram']] as $k => [$label, $icon]): ?>
                        <div class="col-md-4">
                            <label class="form-label" for="<?= $k ?>"><?= e($label) ?></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-<?= $icon ?>"></i></span>
                                <input type="url" class="form-control" id="<?= $k ?>" name="<?= $k ?>" value="<?= e($s[$k]) ?>" placeholder="https://">
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="col-12"><div class="form-text">Leave a link empty to hide that icon. For WhatsApp, use a link such as https://wa.me/2317XXXXXXXX.</div></div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="small text-secondary">Contact details and the About Us text are edited under <a href="<?= url('admin/pages.php') ?>">Manage Pages</a>; images and the welcome video under <a href="<?= url('admin/media.php') ?>">Home Page Media</a>.</span>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Save settings</button>
            </div>
        </form>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
