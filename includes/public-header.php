<?php
/** Header for the public-facing pages. Expects $pageTitle to be set. */
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle = $pageTitle ?? 'Home';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> &middot; <?= e(APP_SHORTNAME) ?></title>
    <meta name="description" content="Air Conditioner Repair and Maintenance Management System for <?= e(ORG_NAME) ?>, <?= e(ORG_COUNTRY) ?>.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="public-body">

<nav class="navbar navbar-expand-lg navbar-dark acrms-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('index.php') ?>">
            <i class="bi bi-snow2 fs-4"></i>
            <span>
                <strong><?= e(APP_SHORTNAME) ?></strong>
                <small class="d-block lh-1 opacity-75">Two Brothers Refrigeration</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav"
                aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="<?= url('index.php') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('about.php') ?>">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('contact.php') ?>">Contact Us</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('track.php') ?>">Track Request</a></li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm ms-lg-2" href="<?= url(dashboardFor((string) currentRole())) ?>">
                            <i class="bi bi-speedometer2"></i> My Dashboard
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('auth/login.php') ?>">Sign In</a></li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm ms-lg-2" href="<?= url('auth/register.php') ?>">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
