<?php
/** Administrator dashboard. */
require_once dirname(__DIR__) . '/includes/functions.php';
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
$unassigned = countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_NEW]);

$cards = [
    ['technicians', 'Technicians',        $stats['technicians'], 'people',         'primary',   'technicians.php'],
    ['customers',   'Registered Users',   $stats['customers'],   'person-badge',   'info',      'customers.php'],
    ['requests',    'Total Requests',     $stats['requests'],    'inbox',          'secondary', 'requests.php'],
    ['new',         'New / Pending',      $stats['new'],         'hourglass-split','warning',   'requests.php?status=0'],
    ['assigned',    'Assigned',           $stats['assigned'],    'person-check',   'info',      'requests.php?status=1'],
    ['inprogress',  'In Progress',        $stats['inprogress'],  'gear-wide-connected', 'primary', 'requests.php?status=2'],
    ['completed',   'Completed',          $stats['completed'],   'check2-circle',  'success',   'requests.php?status=3'],
    ['cancelled',   'Cancelled',          $stats['cancelled'],   'x-circle',       'danger',    'requests.php?status=4'],
];

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<?php if ($unassigned > 0): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle fs-4"></i>
        <div>
            <strong><?= (int) $unassigned ?></strong> service request<?= $unassigned === 1 ? '' : 's' ?>
            <?= $unassigned === 1 ? 'is' : 'are' ?> awaiting assignment to a technician.
            <a href="<?= url('admin/requests.php?status=0') ?>" class="alert-link">Assign now</a>.
        </div>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$key, $label, $value, $icon, $colour, $link]): ?>
        <div class="col-6 col-lg-3">
            <a class="text-decoration-none" href="<?= url('admin/' . $link) ?>">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon text-bg-<?= $colour ?>"><i class="bi bi-<?= $icon ?>"></i></div>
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
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent service requests</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/requests.php') ?>">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Service No.</th><th>Customer</th><th>Service</th>
                            <th>Technician</th><th>Status</th><th>Date</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$recent): ?>
                        <tr><td colspan="7" class="text-center text-secondary py-4">No service requests have been submitted yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($recent as $r): ?>
                        <tr>
                            <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                            <td><?= e($r['fullname']) ?></td>
                            <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                                <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                            <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                            <td><?= statusPill((int) $r['status']) ?></td>
                            <td class="small text-secondary"><?= e(fmtDate($r['requestdate'])) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary"
                                   href="<?= url('admin/request-view.php?id=' . (int) $r['id']) ?>">Open</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Recorded service charges</div>
            <div class="card-body text-center">
                <div class="display-6 fw-bold text-success"><?= e(fmtMoney($revenue)) ?></div>
                <p class="small text-secondary mb-0">Total charges recorded against completed services.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Technician workload</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/technicians.php') ?>">Manage</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php if (!$workload): ?>
                    <li class="list-group-item text-secondary small">No technicians have been registered yet.</li>
                <?php endif; ?>
                <?php foreach ($workload as $t): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-medium small"><?= e($t['techname']) ?></div>
                            <div class="text-secondary" style="font-size:.78rem"><?= e($t['specialization'] ?? '') ?></div>
                        </div>
                        <div class="text-end">
                            <span class="badge text-bg-primary" title="Open jobs"><?= (int) $t['openjobs'] ?> open</span>
                            <span class="badge text-bg-success" title="Completed jobs"><?= (int) $t['completedjobs'] ?> done</span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
