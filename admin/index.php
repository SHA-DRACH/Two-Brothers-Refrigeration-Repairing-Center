<?php
/** Administrator dashboard. */
require_once dirname(__DIR__) . '/includes/uploads.php';
requireRole('admin');

$pageTitle     = 'Dashboard';
$activeMenu    = 'dashboard';
$statsEndpoint = 'ajax/dashboard-stats.php';   // polled by AJAX to refresh the counters

$stats = [
    'technicians' => countRows('SELECT COUNT(*) FROM tbltechnician'),
    'customers'   => countRows('SELECT COUNT(*) FROM tblusers'),
    'requests'    => countRows('SELECT COUNT(*) FROM tblrequest'),
    'new'         => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_NEW]),
    'assigned'    => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_ASSIGNED]),
    'inprogress'  => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_IN_PROGRESS]),
    'completed'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_COMPLETED]),
    'cancelled'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_CANCELLED]),
];

$revenue = (float) fetchValue(
    'SELECT COALESCE(SUM(sr.servicecharge), 0) FROM tblservicerecord sr
       JOIN tblrequest r ON r.id = sr.requestid WHERE r.status = ?', [STATUS_COMPLETED], 0
);

$recent = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, u.fullname,
            b.brandname, s.servicetype, t.techname
       FROM tblrequest r
       JOIN tblusers u            ON u.id = r.userid
       LEFT JOIN tblbrands b      ON b.id = r.brandid
       LEFT JOIN tblservicetype s ON s.id = r.servicetypeid
       LEFT JOIN tblassignment a  ON a.requestid = r.id
       LEFT JOIN tbltechnician t  ON t.id = a.technicianid
      ORDER BY r.requestdate DESC
      LIMIT 8'
);

$workload   = techniciansWithWorkload();
$unassigned = $stats['new'];

$cards = [
    ['technicians', 'Technicians',      $stats['technicians'], 'people',              'primary',   'technicians.php'],
    ['customers',   'Registered Users', $stats['customers'],   'person-badge',        'info',      'customers.php'],
    ['requests',    'Total Requests',   $stats['requests'],    'inbox',               'secondary', 'requests.php'],
    ['new',         'New / Pending',    $stats['new'],         'hourglass-split',     'warning',   'requests.php?status=0'],
    ['assigned',    'Assigned',         $stats['assigned'],    'person-check',        'info',      'requests.php?status=1'],
    ['inprogress',  'In Progress',      $stats['inprogress'],  'gear-wide-connected', 'violet',    'requests.php?status=2'],
    ['completed',   'Completed',        $stats['completed'],   'check2-circle',       'success',   'requests.php?status=3'],
    ['cancelled',   'Cancelled',        $stats['cancelled'],   'x-circle',            'danger',    'requests.php?status=4'],
];

$recentDocs  = visibleDocuments(null, [], 5);
$docCount    = countRows('SELECT COUNT(*) FROM tbldocuments');
$mediaCounts = [
    'hero'  => countRows('SELECT COUNT(*) FROM tblmedia WHERE kind = ? AND status = 1', ['hero']),
    'video' => countRows('SELECT COUNT(*) FROM tblmedia WHERE kind = ? AND status = 1', ['video']),
];
$mix = [
    [STATUS_NEW,         $stats['new'],        '#f59e0b'],
    [STATUS_ASSIGNED,    $stats['assigned'],   '#0ea5e9'],
    [STATUS_IN_PROGRESS, $stats['inprogress'], '#6366f1'],
    [STATUS_COMPLETED,   $stats['completed'],  '#10b981'],
    [STATUS_CANCELLED,   $stats['cancelled'],  '#ef4444'],
];
$hour     = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$initials = static fn(string $n): string => mb_strtoupper(implode('', array_map(
    static fn($p) => mb_substr($p, 0, 1), array_slice(preg_split('/\s+/', trim($n)) ?: [], 0, 2))));

$pageSubtitle = date('l, j F Y') . ' · ' . ORG_NAME;

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="welcome-banner" data-aos="fade-up">
    <div class="row g-3 align-items-center">
        <div class="col-xxl-6">
            <h2><?= e($greeting) ?>, <?= e(explode(' ', currentUserName())[0]) ?>.</h2>
            <p class="mb-0">
                <?php if ($unassigned > 0): ?>
                    <strong class="text-white"><?= (int) $unassigned ?></strong> service request<?= $unassigned === 1 ? '' : 's' ?>
                    <?= $unassigned === 1 ? 'is' : 'are' ?> waiting for a technician.
                <?php else: ?>
                    Every open request has a technician &mdash; nothing is waiting for assignment.
                <?php endif; ?>
            </p>
        </div>
        <div class="col-xxl-6 d-flex flex-wrap gap-2 justify-content-xxl-end">
            <?php if ($unassigned > 0): ?>
                <a class="btn btn-warm" href="<?= url('admin/requests.php?status=0') ?>"><i class="bi bi-person-plus"></i> Assign now</a>
            <?php endif; ?>
            <a class="btn btn-light" href="<?= url('admin/documents.php#upload') ?>"><i class="bi bi-cloud-arrow-up"></i> Upload document</a>
            <a class="btn btn-glass" href="<?= url('admin/reports.php') ?>"><i class="bi bi-bar-chart-line"></i> Reports</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cards as $i => [$key, $label, $value, $icon, $tone, $link]): ?>
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 50 ?>">
            <a class="text-decoration-none d-block h-100" href="<?= url('admin/' . $link) ?>">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon tone-<?= $tone ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                        <div>
                            <div class="stat-value" data-stat="<?= e($key) ?>"><?= (int) $value ?></div>
                            <div class="stat-label"><?= e($label) ?></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4" data-aos="fade-up">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart me-1"></i> Request status mix</span>
                <span class="small text-secondary fw-normal"><?= (int) $stats['requests'] ?> in total</span>
            </div>
            <div class="card-body">
                <div class="status-bar mb-3" role="img" aria-label="Share of requests in each status">
                    <?php foreach ($mix as [$code, $n, $colour]): if ($n > 0): ?>
                        <span style="width:<?= round($n / max(1, $stats['requests']) * 100, 2) ?>%;background:<?= $colour ?>"
                              title="<?= e(statusLabel($code)) ?>: <?= (int) $n ?>"></span>
                    <?php endif; endforeach; ?>
                </div>
                <div class="legend">
                    <?php foreach ($mix as [$code, $n, $colour]): ?>
                        <span><i style="background:<?= $colour ?>"></i><?= e(statusLabel($code)) ?> <strong class="text-dark"><?= (int) $n ?></strong></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card" data-aos="fade-up">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-inbox me-1"></i> Recent service requests</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/requests.php') ?>">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Service No.</th><th>Customer</th><th>Service</th><th>Technician</th><th>Status</th><th>Date</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$recent): ?>
                        <tr><td colspan="7">
                            <div class="empty-state py-4"><span class="icon-tile"><i class="bi bi-inbox"></i></span>
                                <h3>No service requests yet</h3><p class="small mb-0">New requests from customers will appear here.</p></div>
                        </td></tr>
                    <?php endif; ?>
                    <?php foreach ($recent as $r): ?>
                        <tr>
                            <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                            <td class="fw-medium"><?= e($r['fullname']) ?></td>
                            <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                                <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                            <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                            <td><?= statusPill((int) $r['status']) ?></td>
                            <td class="small text-secondary text-nowrap"><?= e(fmtDate($r['requestdate'])) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="<?= url('admin/request-view.php?id=' . (int) $r['id']) ?>">Open</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card money-card mb-4" data-aos="fade-left">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2 small fw-semibold text-success"><i class="bi bi-cash-stack"></i> Recorded service charges</div>
                <div class="amount"><?= e(fmtMoney($revenue)) ?></div>
                <p class="small text-secondary mb-0">Total charged across <?= (int) $stats['completed'] ?> completed service<?= $stats['completed'] === 1 ? '' : 's' ?>.</p>
            </div>
        </div>

        <div class="card mb-4" data-aos="fade-left" data-aos-delay="60">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-folder2-open me-1"></i> Latest documents</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/documents.php') ?>"><?= (int) $docCount ?> file<?= $docCount === 1 ? '' : 's' ?></a>
            </div>
            <?php $docs = $recentDocs; $docReturn = 'admin/index.php'; include dirname(__DIR__) . '/includes/_document-list.php'; ?>
            <div class="card-footer">
                <a class="btn btn-primary btn-sm w-100" href="<?= url('admin/documents.php#upload') ?>"><i class="bi bi-cloud-arrow-up"></i> Upload a document</a>
            </div>
        </div>

        <div class="card mb-4" data-aos="fade-left" data-aos-delay="100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-1"></i> Technician workload</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/technicians.php') ?>">Manage</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php if (!$workload): ?>
                    <li class="list-group-item text-secondary small">No technicians have been registered yet.</li>
                <?php endif; ?>
                <?php foreach ($workload as $t): ?>
                    <li class="list-group-item d-flex align-items-center gap-3">
                        <?php if (!empty($t['profilepic'])): ?>
                            <img class="avatar" src="<?= e(avatarUrl($t['profilepic'])) ?>" alt="">
                        <?php else: ?>
                            <span class="avatar"><?= e($initials($t['techname'])) ?></span>
                        <?php endif; ?>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fw-semibold small text-truncate"><?= e($t['techname']) ?></div>
                            <div class="text-secondary text-truncate" style="font-size:.76rem"><?= e($t['specialization'] ?? '') ?></div>
                        </div>
                        <div class="text-end text-nowrap">
                            <span class="soft-badge primary" title="Open jobs"><?= (int) $t['openjobs'] ?> open</span>
                            <span class="soft-badge success" title="Completed jobs"><?= (int) $t['completedjobs'] ?> done</span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card" data-aos="fade-left" data-aos-delay="140">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-images me-1"></i> Home page media</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/media.php') ?>">Manage</a>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <a class="quick-action" href="<?= url('admin/media.php?tab=hero') ?>">
                        <span class="icon-tile sm"><i class="bi bi-image"></i></span>
                        Hero images <span class="small text-secondary fw-normal"><?= $mediaCounts['hero'] ? $mediaCounts['hero'] . ' uploaded' : 'Built-in artwork' ?></span>
                    </a>
                    <a class="quick-action" href="<?= url('admin/media.php?tab=video') ?>">
                        <span class="icon-tile sm warm"><i class="bi bi-camera-video"></i></span>
                        Welcome video <span class="small text-secondary fw-normal"><?= $mediaCounts['video'] ? 'Uploaded' : 'Built-in (1:00)' ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
