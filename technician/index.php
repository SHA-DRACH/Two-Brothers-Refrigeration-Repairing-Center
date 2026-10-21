<?php
/** Technician dashboard. */
require_once dirname(__DIR__) . '/includes/uploads.php';
requireRole('technician');

$pageTitle     = 'Dashboard';
$activeMenu    = 'dashboard';
$statsEndpoint = 'ajax/dashboard-stats.php';

$techId = currentUserId();

$stats = [
    'assigned'   => countRows(
        'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
          WHERE a.technicianid = ? AND r.status = ?', [$techId, STATUS_ASSIGNED]),
    'inprogress' => countRows(
        'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
          WHERE a.technicianid = ? AND r.status = ?', [$techId, STATUS_IN_PROGRESS]),
    'completed'  => countRows(
        'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
          WHERE a.technicianid = ? AND r.status = ?', [$techId, STATUS_COMPLETED]),
    'total'      => countRows('SELECT COUNT(*) FROM tblassignment WHERE technicianid = ?', [$techId]),
];

$charges = (float) fetchValue(
    'SELECT COALESCE(SUM(servicecharge), 0) FROM tblservicerecord WHERE technicianid = ?', [$techId], 0
);

$openJobs = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation, r.preferreddate,
            r.contactperson, r.contactnumber, u.fullname,
            b.brandname, s.servicetype, a.assigndate, a.assignremark
       FROM tblassignment a
       JOIN tblrequest r          ON r.id = a.requestid
       JOIN tblusers u            ON u.id = r.userid
       LEFT JOIN tblbrands b      ON b.id = r.brandid
       LEFT JOIN tblservicetype s ON s.id = r.servicetypeid
      WHERE a.technicianid = ? AND r.status IN (?, ?)
      ORDER BY r.preferreddate IS NULL, r.preferreddate, a.assigndate',
    [$techId, STATUS_ASSIGNED, STATUS_IN_PROGRESS]
);

$cards = [
    ['assigned',   'New Assignments', $stats['assigned'],   'clipboard-check',      'warning', 'assigned.php?status=1'],
    ['inprogress', 'In Progress',     $stats['inprogress'], 'gear-wide-connected',  'violet', 'assigned.php?status=2'],
    ['completed',  'Completed',       $stats['completed'],  'check2-circle',        'success', 'completed.php'],
    ['total',      'Total Assigned',  $stats['total'],      'card-checklist',       'secondary','assigned.php'],
];

$recentDocs = visibleDocuments(null, [], 5);
$pageSubtitle = date('l, j F Y');

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="welcome-banner" data-aos="fade-up">
    <div class="row g-3 align-items-center">
        <div class="col-xxl-7">
            <h2>Hello, <?= e(explode(' ', currentUserName())[0]) ?>.</h2>
            <p class="mb-0"><?= count($openJobs) ? 'You have <strong class="text-white">' . count($openJobs) . '</strong> open job' . (count($openJobs) === 1 ? '' : 's') . ', ordered by the customer&rsquo;s preferred date.' : 'You have no outstanding jobs. Good work.' ?></p>
        </div>
        <div class="col-xxl-5 d-flex flex-wrap gap-2 justify-content-xxl-end">
            <a class="btn btn-light" href="<?= url('technician/documents.php#upload') ?>"><i class="bi bi-cloud-arrow-up"></i> Upload report</a>
            <a class="btn btn-glass" href="<?= url('technician/assigned.php') ?>"><i class="bi bi-clipboard-check"></i> My jobs</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cards as $i => [$key, $label, $value, $icon, $colour, $link]): ?>
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
            <a class="text-decoration-none" href="<?= url('technician/' . $link) ?>">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="stat-icon tone-<?= $colour ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                        <div>
                            <div class="stat-value text-dark" data-stat="<?= e($key) ?>"><?= (int) $value ?></div>
                            <div class="stat-label"><?= e($label) ?></div>
                        </div>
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
                <span><i class="bi bi-lightning-charge me-1"></i> Jobs requiring your attention</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('technician/assigned.php') ?>">View all</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (!$openJobs): ?>
                    <div class="list-group-item text-center text-secondary py-5">
                        <i class="bi bi-check2-all fs-1 d-block mb-2"></i>
                        You have no outstanding assignments.
                    </div>
                <?php endif; ?>
                <?php foreach ($openJobs as $j): ?>
                    <div class="list-group-item">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                            <div>
                                <span class="text-mono small text-secondary"><?= e($j['servicenumber']) ?></span>
                                <h2 class="h6 mb-0"><?= e($j['servicetype'] ?? 'Service') ?>
                                    <?php if ($j['brandname']): ?>
                                        <span class="text-secondary fw-normal">&middot; <?= e($j['brandname']) ?></span>
                                    <?php endif; ?>
                                </h2>
                            </div>
                            <div class="text-end">
                                <?= statusPill((int) $j['status']) ?>
                                <div class="small text-secondary mt-1">
                                    Assigned <?= e(fmtDate($j['assigndate'])) ?>
                                </div>
                            </div>
                        </div>
                        <div class="small text-secondary mb-2">
                            <i class="bi bi-person"></i> <?= e($j['fullname']) ?>
                            &middot; <i class="bi bi-telephone"></i> <?= e($j['contactnumber']) ?>
                            &middot; <i class="bi bi-geo-alt"></i> <?= e($j['servicelocation']) ?>
                            <?php if ($j['preferreddate']): ?>
                                &middot; <i class="bi bi-calendar-event"></i> Preferred <?= e(fmtDate($j['preferreddate'])) ?>
                            <?php endif; ?>
                        </div>
                        <?php if ($j['assignremark']): ?>
                            <div class="alert alert-light border py-2 px-3 small mb-2">
                                <strong>Instruction:</strong> <?= e($j['assignremark']) ?>
                            </div>
                        <?php endif; ?>
                        <a class="btn btn-sm btn-primary"
                           href="<?= url('technician/service-update.php?id=' . (int) $j['id']) ?>">
                            <i class="bi bi-tools"></i> Open job
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card money-card mb-3" data-aos="fade-left">
            <div class="card-body">
                <div class="small fw-semibold text-success mb-2"><i class="bi bi-cash-stack"></i> Charges recorded by you</div>
                <div class="amount"><?= e(fmtMoney($charges)) ?></div>
                <p class="small text-secondary mb-0">Across all services you have completed.</p>
            </div>
        </div>

        <div class="card mb-3" data-aos="fade-left" data-aos-delay="60">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-folder2-open me-1"></i> Recent job documents</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('technician/documents.php') ?>">All</a>
            </div>
            <?php $docs = $recentDocs; $docReturn = 'technician/index.php'; include dirname(__DIR__) . '/includes/_document-list.php'; ?>
            <div class="card-footer"><a class="btn btn-primary btn-sm w-100" href="<?= url('technician/documents.php#upload') ?>"><i class="bi bi-cloud-arrow-up"></i> Upload a document</a></div>
        </div>

        <div class="card" data-aos="fade-left" data-aos-delay="100">
            <div class="card-header"><i class="bi bi-signpost-split me-1"></i> Quick links</div>
            <div class="list-group list-group-flush">
                <a class="list-group-item list-group-item-action" href="<?= url('technician/assigned.php') ?>">
                    <i class="bi bi-clipboard-check text-primary"></i> Assigned services
                </a>
                <a class="list-group-item list-group-item-action" href="<?= url('technician/completed.php') ?>">
                    <i class="bi bi-check2-circle text-success"></i> Completed services
                </a>
                <a class="list-group-item list-group-item-action" href="<?= url('technician/search.php') ?>">
                    <i class="bi bi-search text-secondary"></i> Search by service number
                </a>
                <a class="list-group-item list-group-item-action" href="<?= url('technician/documents.php') ?>">
                    <i class="bi bi-folder2-open text-primary"></i> Job documents
                </a>
                <a class="list-group-item list-group-item-action" href="<?= url('technician/reports.php') ?>">
                    <i class="bi bi-bar-chart-line text-secondary"></i> My reports
                </a>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
