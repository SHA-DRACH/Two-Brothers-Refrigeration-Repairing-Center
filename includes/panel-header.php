<?php
/**
 * Shared header and sidebar for the three authenticated panels.
 * Expects $pageTitle and (optionally) $activeMenu to be set beforehand.
 * The menu rendered is determined by the role held in the session, so a
 * user never sees navigation belonging to another role.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

$pageTitle  = $pageTitle  ?? 'Dashboard';
$activeMenu = $activeMenu ?? '';
$role       = (string) currentRole();

/** Sidebar definition for each role: [key, label, icon, path]. */
$menus = [
    'admin' => [
        ['dashboard',   'Dashboard',          'speedometer2',      'admin/index.php'],
        ['requests',    'Service Requests',   'inbox',             'admin/requests.php'],
        ['assign',      'Pending Assignment', 'person-plus',       'admin/requests.php?status=0'],
        ['completed',   'Completed Services', 'check2-circle',     'admin/completed.php'],
        ['technicians', 'Technicians',        'people',            'admin/technicians.php'],
        ['customers',   'Registered Users',   'person-badge',      'admin/customers.php'],
        ['brands',      'AC Brands',          'tags',              'admin/brands.php'],
        ['servicetypes','Service Types',      'list-check',        'admin/service-types.php'],
        ['search',      'Search',             'search',            'admin/search.php'],
        ['reports',     'Reports',            'bar-chart-line',    'admin/reports.php'],
        ['pages',       'Manage Pages',       'file-earmark-text', 'admin/pages.php'],
        ['partners',    'Partner Stores',     'shop',              'admin/partners.php'],
        ['enquiries',   'Enquiries',          'envelope',          'admin/enquiries.php'],
        ['profile',     'My Profile',         'person-circle',     'admin/profile.php'],
        ['password',    'Change Password',    'shield-lock',       'admin/change-password.php'],
    ],
    'technician' => [
        ['dashboard', 'Dashboard',         'speedometer2',  'technician/index.php'],
        ['assigned',  'Assigned Services', 'clipboard-check','technician/assigned.php'],
        ['completed', 'Completed Services','check2-circle', 'technician/completed.php'],
        ['search',    'Search',            'search',        'technician/search.php'],
        ['reports',   'Reports',           'bar-chart-line','technician/reports.php'],
        ['profile',   'My Profile',        'person-circle', 'technician/profile.php'],
        ['password',  'Change Password',   'shield-lock',   'technician/change-password.php'],
    ],
    'customer' => [
        ['dashboard', 'Dashboard',        'speedometer2',    'customer/index.php'],
        ['new',       'New Service Request','plus-circle',   'customer/new-request.php'],
        ['requests',  'My Requests',      'card-list',       'customer/requests.php'],
        ['history',   'Service History',  'clock-history',   'customer/requests.php?status=3'],
        ['profile',   'My Profile',       'person-circle',   'customer/profile.php'],
        ['password',  'Change Password',  'shield-lock',     'customer/change-password.php'],
    ],
];

$menu = $menus[$role] ?? [];

$roleLabel = match ($role) {
    'admin'      => 'Administrator',
    'technician' => 'Technician',
    'customer'   => 'Customer',
    default      => 'User',
};
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> &middot; <?= e($roleLabel) ?> &middot; <?= e(APP_SHORTNAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="panel-body role-<?= e($role) ?>"<?= !empty($statsEndpoint) ? ' data-stats-endpoint="' . e($statsEndpoint) . '"' : '' ?>>

<nav class="navbar acrms-navbar navbar-dark sticky-top px-3">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-light d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-label="Open menu">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand d-flex align-items-center gap-2 mb-0" href="<?= url(dashboardFor($role)) ?>">
            <i class="bi bi-snow2 fs-4"></i>
            <span>
                <strong><?= e(APP_SHORTNAME) ?></strong>
                <small class="d-none d-sm-block lh-1 opacity-75"><?= e($roleLabel) ?> Panel</small>
            </span>
        </a>
    </div>
    <div class="dropdown">
        <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i>
            <span class="d-none d-sm-inline"><?= e(currentUserName()) ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header"><?= e(currentUser()['email'] ?? '') ?></h6></li>
            <li><a class="dropdown-item" href="<?= url($role . '/profile.php') ?>"><i class="bi bi-person"></i> My Profile</a></li>
            <li><a class="dropdown-item" href="<?= url($role . '/change-password.php') ?>"><i class="bi bi-shield-lock"></i> Change Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= url('auth/logout.php') ?>"><i class="bi bi-box-arrow-right"></i> Sign Out</a></li>
        </ul>
    </div>
</nav>

<div class="panel-shell">
    <!-- Sidebar: fixed on large screens, offcanvas on small -->
    <aside class="acrms-sidebar d-none d-lg-block">
        <?php include __DIR__ . '/_sidebar-menu.php'; ?>
    </aside>

    <div class="offcanvas offcanvas-start acrms-sidebar-offcanvas" tabindex="-1" id="sidebarOffcanvas">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title"><?= e($roleLabel) ?> Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 acrms-sidebar">
            <?php include __DIR__ . '/_sidebar-menu.php'; ?>
        </div>
    </div>

    <main class="panel-main">
        <div class="container-fluid py-4 px-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h1 class="h4 mb-0"><?= e($pageTitle) ?></h1>
                    <p class="text-secondary small mb-0"><?= e(ORG_NAME) ?>, <?= e(ORG_COUNTRY) ?></p>
                </div>
                <?php if (!empty($pageActions)) echo $pageActions; ?>
            </div>
            <?= renderFlash() ?>
