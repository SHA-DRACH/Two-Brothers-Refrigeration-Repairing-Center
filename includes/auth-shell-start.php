<?php
/**
 * Opening markup for the sign-in, registration and password-recovery
 * screens: a branded image panel beside the form. Set $authWide = true for
 * the wider registration form, and $authHeading / $authText for the panel.
 */
require_once __DIR__ . '/uploads.php';
$authWide    = $authWide    ?? false;
$authHeading = $authHeading ?? 'Air conditioner care, organised.';
$authText    = $authText    ?? 'Request a repair, follow its progress and keep every record and document in one place.';
$authImage   = activeMedia('hero', 1)[0]['storedname'] ?? null;
$authImage   = $authImage ? mediaUrl($authImage) : url('assets/img/slide-2.svg');
?>
<div class="auth-split">
    <aside class="auth-aside">
        <div class="auth-aside-media" style="background-image:url('<?= e($authImage) ?>')" aria-hidden="true"></div>
        <a class="d-flex align-items-center gap-2 text-white text-decoration-none" href="<?= url('index.php') ?>">
            <span class="brand-mark"><i class="bi bi-snow2"></i></span>
            <span class="brand-text"><strong>Two Brothers</strong><small>Refrigeration Repairing Center</small></span>
        </a>
        <div data-aos="fade-up">
            <h2 class="mb-3"><?= e($authHeading) ?></h2>
            <p class="mb-4" style="color:rgba(255,255,255,.8);max-width:44ch"><?= e($authText) ?></p>
            <div class="quote">
                <div class="d-flex gap-3 align-items-start">
                    <i class="bi bi-shield-check fs-3 text-info"></i>
                    <div class="small" style="color:rgba(255,255,255,.85)">
                        Passwords are stored only as one-way hashes, every page checks your role, and uploaded
                        documents are visible only to the people working on your job.
                    </div>
                </div>
            </div>
        </div>
        <div class="small" style="color:rgba(255,255,255,.55)">&copy; <?= date('Y') ?> <?= e(ORG_NAME) ?>, <?= e(ORG_COUNTRY) ?></div>
    </aside>
    <main class="auth-main">
        <div class="d-flex justify-content-between align-items-center">
            <a class="d-flex d-lg-none align-items-center gap-2 text-decoration-none" href="<?= url('index.php') ?>">
                <span class="brand-mark"><i class="bi bi-snow2"></i></span>
                <span class="brand-text text-dark"><strong>Two Brothers</strong><small>Refrigeration</small></span>
            </a>
            <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= url('index.php') ?>"><i class="bi bi-arrow-left"></i> Back to site</a>
        </div>
        <div class="auth-form-wrap<?= $authWide ? ' wide' : '' ?>" data-aos="fade-up">
