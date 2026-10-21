<?php
/**
 * Header for the public-facing pages.
 * Expects $pageTitle. Optional:
 *   $hasHero   true when the page opens with a full-bleed hero (navbar starts transparent)
 *   $bareLayout true for the sign-in/registration screens, which have their own layout
 *   $activeNav  key of the current navigation entry
 */
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle  = $pageTitle  ?? 'Home';
$hasHero    = $hasHero    ?? false;
$bareLayout = $bareLayout ?? false;
$activeNav  = $activeNav  ?? basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');

$navItems = [
    'index'   => ['Home',          'index.php'],
    'about'   => ['About Us',      'about.php'],
    'services'=> ['Services',      'index.php#services'],
    'contracts'=> ['Past Contracts', 'contracts.php'],
    'track'   => ['Track Request', 'track.php'],
    'contact' => ['Contact',       'contact.php'],
];
?>
<!doctype html>
<html lang="en" data-bs-theme="light" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> &middot; <?= e(APP_SHORTNAME) ?> &middot; <?= e(ORG_NAME) ?></title>
    <meta name="description" content="Air conditioner repair and maintenance in <?= e(ORG_COUNTRY) ?>: request a service online, follow its progress and keep a permanent service record with <?= e(ORG_NAME) ?>.">
    <meta name="theme-color" content="#0a1730">
    <script>document.documentElement.classList.remove('no-js');</script>
    <link href="<?= asset('assets/vendor/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('assets/vendor/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= asset('assets/vendor/aos.css') ?>" rel="stylesheet">
    <link href="<?= asset('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="public-body<?= $hasHero ? ' has-hero' : '' ?><?= $bareLayout ? ' bare-layout' : '' ?>">
<a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-light z-3" href="#main">Skip to content</a>

<?php if (!$bareLayout): ?>
<nav class="navbar navbar-expand-lg navbar-dark site-nav" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('index.php') ?>">
            <span class="brand-mark"><i class="bi bi-snow2"></i></span>
            <span class="brand-text">
                <strong>Two Brothers</strong>
                <small>Refrigeration Repairing Center</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav"
                aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
                <?php foreach ($navItems as $key => [$label, $path]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $activeNav === $key ? ' active' : '' ?>" href="<?= url($path) ?>"
                           <?= $activeNav === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
                <?php if (isLoggedIn()): ?>
                    <a class="btn btn-light" href="<?= url(dashboardFor((string) currentRole())) ?>">
                        <i class="bi bi-grid-1x2"></i> My Dashboard
                    </a>
                <?php else: ?>
                    <a class="btn btn-glass" href="<?= url('auth/login.php') ?>">Sign In</a>
                    <a class="btn btn-warm" href="<?= url('auth/register.php') ?>">
                        Book a Service <i class="bi bi-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>
<div id="main"></div>
