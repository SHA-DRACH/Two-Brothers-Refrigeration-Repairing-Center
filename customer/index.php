<?php
/** Customer dashboard. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('customer');

$pageTitle     = 'Dashboard';
$activeMenu    = 'dashboard';
$statsEndpoint = 'ajax/dashboard-stats.php';

$userId = currentUserId();

$stats = [
    'total'      => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ?', [$userId]),
    'pending'    => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$userId, STATUS_NEW]),
    'assigned'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$userId, STATUS_ASSIGNED]),
    'inprogress' => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$userId, STATUS_IN_PROGRESS]),
    'completed'  => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$userId, STATUS_COMPLETED]),
    'cancelled'  => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$userId, STATUS_CANCELLED]),
];

$spend = (float) fetchValue(
    'SELECT COALESCE(SUM(sr.servicecharge), 0)
       FROM tblservicerecord sr JOIN tblrequest r ON r.id = sr.requestid
      WHERE r.userid = ? AND r.status = ?', [$userId, STATUS_COMPLETED], 0
);

$recent = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation, r.adminremark,
            b.brandname, s.servicetype, t.techname, t.mobile AS techmobile,
            sr.servicecharge, sr.completiondate
       FROM tblrequest r
       LEFT JOIN tblbrands b        ON b.id = r.brandid
       LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
       LEFT JOIN tblassignment a    ON a.requestid = r.id
       LEFT JOIN tbltechnician t    ON t.id = a.technicianid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
      WHERE r.userid = ?
      ORDER BY r.requestdate DESC
      LIMIT 5',
    [$userId]
);

$cards = [
    ['total',      'Total Requests', $stats['total'],      'card-list',           'secondary', 'requests.php'],
    ['pending',    'Pending',        $stats['pending'],    'hourglass-split',     'warning',   'requests.php?status=0'],
    ['assigned',   'Assigned',       $stats['assigned'],   'person-check',        'info',      'requests.php?status=1'],
    ['inprogress', 'In Progress',    $stats['inprogress'], 'gear-wide-connected', 'primary',   'requests.php?status=2'],
    ['completed',  'Completed',      $stats['completed'],  'check2-circle',       'success',   'requests.php?status=3'],
    ['cancelled',  'Cancelled',      $stats['cancelled'],  'x-circle',            'danger',    'requests.php?status=4'],
];

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-secondary mb-0">
        Welcome, <strong><?= e(currentUserName()) ?></strong>.
        Submit a new request or follow the progress of your existing ones below.
    </p>
    <a class="btn btn-primary" href="<?= url('customer/new-request.php') ?>">
        <i class="bi bi-plus-circle"></i> New service request
    </a>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$key, $label, $value, $icon, $colour, $link]): ?>
        <div class="col-6 col-lg-2">
            <a class="text-decoration-none" href="<?= url('customer/' . $link) ?>">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon text-bg-<?= $colour ?> mx-auto mb-2"><i class="bi bi-<?= $icon ?>"></i></div>
                        <div class="stat-value text-dark" data-stat="<?= e($key) ?>"><?= (int) $value ?></div>
                        <div class="stat-label"><?= e($label) ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Your most recent requests</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('customer/requests.php') ?>">View all</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (!$recent): ?>
                    <div class="list-group-item text-center text-secondary py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        You have not submitted any service requests yet.
                        <div class="mt-3">
                            <a class="btn btn-primary" href="<?= url('customer/new-request.php') ?>">
                                Submit your first request
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php foreach ($recent as $r): ?>
                    <div class="list-group-item">
                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <div>
                                <span class="text-mono small text-secondary"><?= e($r['servicenumber']) ?></span>
                                <h2 class="h6 mb-1">
                                    <?= e($r['servicetype'] ?? 'Service') ?>
                                    <?php if ($r['brandname']): ?>
                                        <span class="text-secondary fw-normal">&middot; <?= e($r['brandname']) ?></span>
                                    <?php endif; ?>
                                </h2>
                                <div class="small text-secondary">
                                    <i class="bi bi-geo-alt"></i> <?= e($r['servicelocation']) ?>
                                    &middot; <i class="bi bi-calendar3"></i> <?= e(fmtDate($r['requestdate'])) ?>
                                    <?php if ($r['techname']): ?>
                                        &middot; <i class="bi bi-person-gear"></i> <?= e($r['techname']) ?>
                                    <?php endif; ?>
                                </div>
                                <?php if ($r['adminremark']): ?>
                                    <div class="small mt-1"><em><?= e($r['adminremark']) ?></em></div>
                                <?php endif; ?>
                            </div>
                            <div class="text-end">
                                <?= statusPill((int) $r['status']) ?>
                                <?php if ($r['servicecharge'] !== null): ?>
                                    <div class="small fw-semibold text-success mt-1"><?= e(fmtMoney($r['servicecharge'])) ?></div>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a class="btn btn-sm btn-outline-secondary"
                                       href="<?= url('customer/request-view.php?id=' . (int) $r['id']) ?>">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Total charged to you</div>
            <div class="card-body text-center">
                <div class="display-6 fw-bold text-success"><?= e(fmtMoney($spend)) ?></div>
                <p class="small text-secondary mb-0">Across all completed services.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">What the statuses mean</div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item"><?= statusPill(STATUS_NEW) ?> Received; awaiting a technician.</li>
                <li class="list-group-item"><?= statusPill(STATUS_ASSIGNED) ?> A technician has been allocated.</li>
                <li class="list-group-item"><?= statusPill(STATUS_IN_PROGRESS) ?> Work has begun.</li>
                <li class="list-group-item"><?= statusPill(STATUS_COMPLETED) ?> Work is finished and recorded.</li>
                <li class="list-group-item"><?= statusPill(STATUS_CANCELLED) ?> The request was cancelled.</li>
            </ul>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
