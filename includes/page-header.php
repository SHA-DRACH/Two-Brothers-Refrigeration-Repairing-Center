<?php
/**
 * Image banner for the public inner pages.
 * Expects $headerTitle, and optionally $headerSubtitle, $headerIcon and
 * $headerCrumb, to be set before this file is included.
 */
$headerTitle    = $headerTitle    ?? '';
$headerSubtitle = $headerSubtitle ?? '';
$headerIcon     = $headerIcon     ?? 'snow2';
$headerCrumb    = $headerCrumb    ?? '';
?>
<header class="page-header">
    <div class="page-header-media" aria-hidden="true"></div>
    <div class="page-header-overlay" aria-hidden="true"></div>
    <div class="container page-header-content">
        <?php if ($headerCrumb !== ''): ?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb page-header-crumb">
                    <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($headerCrumb) ?></li>
                </ol>
            </nav>
        <?php endif; ?>
        <div class="d-flex align-items-center gap-3">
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
