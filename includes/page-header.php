<?php
/**
 * Image banner for the public inner pages.
 * Expects $headerTitle, and optionally $headerSubtitle, $headerIcon and
 * $headerCrumb. The background is the first uploaded hero image, when one
 * exists. The including page should set $hasHero = true before the public
 * header so that the navigation bar starts transparent over this banner.
 */
require_once __DIR__ . '/uploads.php';
$headerTitle    = $headerTitle    ?? '';
$headerSubtitle = $headerSubtitle ?? '';
$headerIcon     = $headerIcon     ?? 'snow2';
$headerCrumb    = $headerCrumb    ?? '';
$headerImage    = activeMedia('hero', 1)[0]['storedname'] ?? null;
?>
<header class="page-header"<?= $headerImage ? ' style="--header-img: url(\'' . e(mediaUrl($headerImage)) . '\')"' : '' ?>>
    <div class="page-header-media" aria-hidden="true"></div>
    <div class="page-header-overlay" aria-hidden="true"></div>
    <div class="container page-header-content">
        <?php if ($headerCrumb !== ''): ?>
            <nav aria-label="breadcrumb" data-aos="fade-down">
                <ol class="breadcrumb page-header-crumb">
                    <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($headerCrumb) ?></li>
                </ol>
            </nav>
        <?php endif; ?>
        <div class="d-flex align-items-center gap-3" data-aos="fade-up">
            <span class="page-header-icon"><i class="bi bi-<?= e($headerIcon) ?>"></i></span>
            <div>
                <h1 class="page-header-title mb-1"><?= e($headerTitle) ?></h1>
                <?php if ($headerSubtitle !== ''): ?>
                    <p class="page-header-sub mb-0"><?= e($headerSubtitle) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
