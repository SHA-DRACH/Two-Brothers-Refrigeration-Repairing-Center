<?php
/** Customer dashboard. */
require_once dirname(__DIR__) . '/includes/uploads.php';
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
    ['inprogress', 'In Progress',    $stats['inprogress'], 'gear-wide-connected', 'violet',    'requests.php?status=2'],
    ['completed',  'Completed',      $stats['completed'],  'check2-circle',       'success',   'requests.php?status=3'],
    ['cancelled',  'Cancelled',      $stats['cancelled'],  'x-circle',            'danger',    'requests.php?status=4'],
];

$recentDocs   = visibleDocuments(null, [], 4);
$pageSubtitle = 'Your service requests, documents and charges in one place.';

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="welcome-banner" data-aos="fade-up">
    <div class="row g-3 align-items-center">
        <div class="col-xxl-6">
            <h2>Welcome, <?= e(explode(' ', currentUserName())[0]) ?>.</h2>
            <p class="mb-0">Book a repair or service, follow each request, and keep warranty cards, receipts and photos with your jobs.</p>
        </div>
        <div class="col-xxl-6 d-flex flex-wrap gap-2 justify-content-xxl-end">
            <a class="btn btn-warm" href="<?= url('customer/new-request.php') ?>"><i class="bi bi-plus-circle"></i> New service request</a>
            <a class="btn btn-light" href="<?= url('customer/documents.php#upload') ?>"><i class="bi bi-cloud-arrow-up"></i> Upload a document</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cards as $i => [$key, $label, $value, $icon, $colour, $link]): ?>
        <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
            <a class="text-decoration-none" href="<?= url('customer/' . $link) ?>">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon tone-<?= $colour ?>"><i class="bi bi-<?= $icon ?>"></i></div>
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
        <div class="card" data-aos="fade-up">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-card-list me-1"></i> Your most recent requests</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('customer/requests.php') ?>">View all</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (!$recent): ?>
                    <div class="list-group-item empty-state">
                        <span class="icon-tile"><i class="bi bi-inbox"></i></span>
                        <h3>No service requests yet</h3>
                        Book your first repair or maintenance visit in a minute.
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
        <div class="card money-card mb-3" data-aos="fade-left">
            <div class="card-body">
                <div class="small fw-semibold text-success mb-2"><i class="bi bi-receipt"></i> Total charged to you</div>
                <div class="amount"><?= e(fmtMoney($spend)) ?></div>
                <p class="small text-secondary mb-0">Across all completed services.</p>
            </div>
        </div>

        <div class="card mb-3" data-aos="fade-left" data-aos-delay="60">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-folder2-open me-1"></i> My documents</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('customer/documents.php') ?>">All</a>
            </div>
            <?php $docs = $recentDocs; $docReturn = 'customer/index.php'; include dirname(__DIR__) . '/includes/_document-list.php'; ?>
            <div class="card-footer"><a class="btn btn-primary btn-sm w-100" href="<?= url('customer/documents.php#upload') ?>"><i class="bi bi-cloud-arrow-up"></i> Upload warranty, receipt or photo</a></div>
        </div>

        <div class="card" data-aos="fade-left" data-aos-delay="100">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> What the statuses mean</div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex gap-2 align-items-center"><?= statusPill(STATUS_NEW) ?> Received; awaiting a technician.</li>
                <li class="list-group-item d-flex gap-2 align-items-center"><?= statusPill(STATUS_ASSIGNED) ?> A technician has been allocated.</li>
                <li class="list-group-item d-flex gap-2 align-items-center"><?= statusPill(STATUS_IN_PROGRESS) ?> Work has begun.</li>
                <li class="list-group-item d-flex gap-2 align-items-center"><?= statusPill(STATUS_COMPLETED) ?> Work is finished and recorded.</li>
                <li class="list-group-item d-flex gap-2 align-items-center"><?= statusPill(STATUS_CANCELLED) ?> The request was cancelled.</li>
            </ul>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
