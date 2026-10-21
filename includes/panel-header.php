<?php
/**
 * Shared header and sidebar for the three authenticated panels.
 * Expects $pageTitle and (optionally) $activeMenu, $pageSubtitle and
 * $pageActions to be set beforehand. The menu rendered is determined by the
 * role held in the session, so a user never sees navigation belonging to
 * another role.
 *
 * Layout: the sidebar is fixed to the viewport (it does not scroll with the
 * page; long menus scroll inside it), and the top bar sticks to the top.
 */
require_once dirname(__DIR__) . '/includes/site.php';

$pageTitle    = $pageTitle    ?? 'Dashboard';
$pageSubtitle = $pageSubtitle ?? '';
$activeMenu   = $activeMenu   ?? '';
$role         = (string) currentRole();

/* Unread / waiting counts shown beside menu entries. */
$menuCounts = [];
try {
    if ($role === 'admin') {
        $menuCounts['assign']    = countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_NEW]);
        $menuCounts['enquiries'] = countRows('SELECT COUNT(*) FROM tblenquiry WHERE isread = 0');
    } elseif ($role === 'technician') {
        $menuCounts['assigned'] = countRows(
            'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
              WHERE a.technicianid = ? AND r.status = ?', [currentUserId(), STATUS_ASSIGNED]);
    }
} catch (Throwable) {
    $menuCounts = [];
}

/**
 * Sidebar definition for each role. A string entry starts a new group;
 * an array entry is [key, label, icon, path].
 */
$menus = [
    'admin' => [
        'Overview',
        ['dashboard',   'Dashboard',          'grid-1x2',          'admin/index.php'],
        ['search',      'Search',             'search',            'admin/search.php'],
        'Service desk',
        ['requests',    'Service Requests',   'inbox',             'admin/requests.php'],
        ['assign',      'Pending Assignment', 'person-plus',       'admin/requests.php?status=0'],
        ['completed',   'Completed Services', 'check2-circle',     'admin/completed.php'],
        ['reports',     'Reports',            'bar-chart-line',    'admin/reports.php'],
        'Documents & media',
        ['documents',   'Documents',          'folder2-open',      'admin/documents.php'],
        ['media',       'Home Page Media',    'images',            'admin/media.php'],
        ['contracts',   'Past Contracts',     'briefcase',         'admin/contracts.php'],
        'People',
        ['technicians', 'Technicians',        'people',            'admin/technicians.php'],
        ['customers',   'Registered Users',   'person-badge',      'admin/customers.php'],
        'Catalogue & website',
        ['brands',      'AC Brands',          'tags',              'admin/brands.php'],
        ['servicetypes','Service Types',      'list-check',        'admin/service-types.php'],
        ['pages',       'Manage Pages',       'file-earmark-text', 'admin/pages.php'],
        ['partners',    'Partner Stores',     'shop',              'admin/partners.php'],
        ['settings',    'Site Settings',      'sliders',           'admin/settings.php'],
        ['enquiries',   'Enquiries',          'envelope',          'admin/enquiries.php'],
        'Account',
        ['profile',     'My Profile',         'person-circle',     'admin/profile.php'],
        ['password',    'Change Password',    'shield-lock',       'admin/change-password.php'],
    ],
    'technician' => [
        'Overview',
        ['dashboard', 'Dashboard',          'grid-1x2',        'technician/index.php'],
        ['search',    'Search',             'search',          'technician/search.php'],
        'My work',
        ['assigned',  'Assigned Services',  'clipboard-check', 'technician/assigned.php'],
        ['completed', 'Completed Services', 'check2-circle',   'technician/completed.php'],
        ['documents', 'Job Documents',      'folder2-open',    'technician/documents.php'],
        ['reports',   'Reports',            'bar-chart-line',  'technician/reports.php'],
        'Account',
        ['profile',   'My Profile',         'person-circle',   'technician/profile.php'],
        ['password',  'Change Password',    'shield-lock',     'technician/change-password.php'],
    ],
    'customer' => [
        'Overview',
        ['dashboard', 'Dashboard',           'grid-1x2',      'customer/index.php'],
        'Services',
        ['new',       'New Service Request', 'plus-circle',   'customer/new-request.php'],
        ['requests',  'My Requests',         'card-list',     'customer/requests.php'],
        ['history',   'Service History',     'clock-history', 'customer/requests.php?status=3'],
        ['documents', 'My Documents',        'folder2-open',  'customer/documents.php'],
        'Account',
        ['profile',   'My Profile',          'person-circle', 'customer/profile.php'],
        ['password',  'Change Password',     'shield-lock',   'customer/change-password.php'],
    ],
];

$menu = $menus[$role] ?? [];

$roleLabel = match ($role) {
    'admin'      => 'Administrator',
    'technician' => 'Technician',
    'customer'   => 'Customer',
    default      => 'User',
};

/** Two-letter initials for the avatar. */
$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = mb_substr($parts[0] ?? 'U', 0, 1);
    $last  = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
};
$userInitials = $initials(currentUserName() ?: 'User');

/* Profile picture. Sessions started before the feature existed are filled in once. */
if ($role !== '' && !array_key_exists('avatar', $_SESSION['auth'] ?? [])) {
    $avatarTable = ['admin' => 'tbladmin', 'technician' => 'tbltechnician', 'customer' => 'tblusers'][$role] ?? null;
    try {
        $_SESSION['auth']['avatar'] = $avatarTable
            ? (fetchValue("SELECT profilepic FROM `$avatarTable` WHERE id = ?", [currentUserId()]) ?: null) : null;
    } catch (Throwable) {
        $_SESSION['auth']['avatar'] = null;   // column absent before upgrade-v5
    }
}
// A picture removed from another session (or another device) falls back to initials.
if (!empty($_SESSION['auth']['avatar'])
    && !is_file(APP_ROOT . '/uploads/avatars/' . basename((string) $_SESSION['auth']['avatar']))) {
    $_SESSION['auth']['avatar'] = null;
}
$userAvatar = !empty($_SESSION['auth']['avatar'])
    ? url('uploads/avatars/' . rawurlencode((string) $_SESSION['auth']['avatar'])) : null;
$avatarHtml = $userAvatar
    ? '<img class="avatar" src="' . e($userAvatar) . '" alt="">'
    : '<span class="avatar">' . e($userInitials) . '</span>';
?>
<!doctype html>
<html lang="en" data-bs-theme="light" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> &middot; <?= e($roleLabel) ?> &middot; <?= e(site('site_name')) ?></title>
    <?= siteFaviconTags() ?>
    <script>document.documentElement.classList.remove('no-js');</script>
    <link href="<?= asset('assets/vendor/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('assets/vendor/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= asset('assets/vendor/aos.css') ?>" rel="stylesheet">
    <link href="<?= asset('assets/css/style.css') ?>" rel="stylesheet">
    <?= siteThemeStyle() ?>
</head>
<body class="panel-body role-<?= e($role) ?>"<?= !empty($statsEndpoint) ? ' data-stats-endpoint="' . e($statsEndpoint) . '"' : '' ?>>

<div class="app-shell">
    <!-- Sidebar: fixed to the viewport on every screen size; slides in on small screens -->
    <aside class="app-sidebar" id="appSidebar" aria-label="<?= e($roleLabel) ?> menu">
        <a class="sb-brand" href="<?= url(dashboardFor($role)) ?>">
            <?= siteBrand(site('site_name'), $roleLabel . ' Panel') ?>
        </a>
        <div class="sb-scroll">
            <?php include __DIR__ . '/_sidebar-menu.php'; ?>
        </div>
        <div class="sb-user">
            <?= $avatarHtml ?>
            <div class="min-w-0">
                <div class="name text-truncate"><?= e(currentUserName()) ?></div>
                <div class="role"><?= e($roleLabel) ?></div>
            </div>
            <a class="ms-auto text-white-50" href="<?= url('auth/logout.php') ?>" title="Sign out" aria-label="Sign out">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <div class="app-main">
        <header class="app-topbar">
            <button class="btn btn-outline-secondary btn-icon d-lg-none" type="button" data-sidebar-toggle
                    aria-controls="appSidebar" aria-label="Open menu">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div class="crumbs d-none d-md-block">
                <?= e($roleLabel) ?> <i class="bi bi-chevron-right mx-1 small"></i> <strong><?= e($pageTitle) ?></strong>
            </div>

            <div class="ms-auto d-flex align-items-center gap-2">
                <?php if ($role !== 'customer'): ?>
                    <form class="topbar-search d-none d-md-block" action="<?= url($role . '/search.php') ?>" method="get" role="search">
                        <i class="bi bi-search"></i>
                        <input class="form-control form-control-sm" type="search" name="q" placeholder="Search service requests&hellip;"
                               aria-label="Search service requests">
                    </form>
                <?php else: ?>
                    <a class="btn btn-primary btn-sm d-none d-sm-inline-flex gap-1 align-items-center" href="<?= url('customer/new-request.php') ?>">
                        <i class="bi bi-plus-lg"></i> New request
                    </a>
                <?php endif; ?>
                <a class="btn btn-outline-secondary btn-icon" href="<?= url($role . '/documents.php') ?>" title="Documents" aria-label="Documents">
                    <i class="bi bi-folder2-open"></i>
                </a>
                <div class="dropdown">
                    <button class="user-chip dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= $avatarHtml ?>
                        <span class="d-none d-sm-inline"><?= e(currentUserName()) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header"><?= e(currentUser()['email'] ?? '') ?></h6></li>
                        <li><a class="dropdown-item" href="<?= url($role . '/profile.php') ?>"><i class="bi bi-person"></i> My Profile</a></li>
                        <li><a class="dropdown-item" href="<?= url($role . '/documents.php') ?>"><i class="bi bi-folder2-open"></i> Documents</a></li>
                        <li><a class="dropdown-item" href="<?= url($role . '/change-password.php') ?>"><i class="bi bi-shield-lock"></i> Change Password</a></li>
                        <li><a class="dropdown-item" href="<?= url('index.php') ?>"><i class="bi bi-globe2"></i> Public Site</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= url('auth/logout.php') ?>"><i class="bi bi-box-arrow-right text-danger"></i> Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            <div class="page-title-row">
                <div>
                    <h1><?= e($pageTitle) ?></h1>
                    <p><?= $pageSubtitle !== '' ? e($pageSubtitle) : e(ORG_NAME) . ', ' . e(ORG_COUNTRY) ?></p>
                </div>
                <?php if (!empty($pageActions)) echo '<div class="d-flex flex-wrap gap-2">' . $pageActions . '</div>'; ?>
            </div>
            <?= renderFlash() ?>
