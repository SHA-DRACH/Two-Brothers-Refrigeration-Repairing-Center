<?php
/** Technician: personal activity report over a chosen date range. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('technician');

$pageTitle  = 'My Reports';
$activeMenu = 'reports';

$techId = currentUserId();
$from   = get('from', date('Y-m-01'));
$to     = get('to', date('Y-m-d'));

if (!isValidDate($from)) { $from = date('Y-m-01'); }
if (!isValidDate($to))   { $to   = date('Y-m-d'); }
if ($from > $to)         { [$from, $to] = [$to, $from]; }

$assigned = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation,
            u.fullname, b.brandname, s.servicetype, a.assigndate,
            sr.servicecharge, sr.completiondate
       FROM tblassignment a
       JOIN tblrequest r            ON r.id = a.requestid
       JOIN tblusers u              ON u.id = r.userid
       LEFT JOIN tblbrands b        ON b.id = r.brandid
       LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
      WHERE a.technicianid = ? AND DATE(a.assigndate) BETWEEN ? AND ?
      ORDER BY a.assigndate DESC',
    [$techId, $from, $to]
);

$completedCount = count(array_filter($assigned, static fn($r) => (int) $r['status'] === STATUS_COMPLETED));
$openCount      = count(array_filter($assigned, static fn($r) => in_array((int) $r['status'], [STATUS_ASSIGNED, STATUS_IN_PROGRESS], true)));
$totalCharge    = array_sum(array_map(static fn($r) => (float) ($r['servicecharge'] ?? 0), $assigned));

$byServiceType = fetchAll(
    'SELECT COALESCE(s.servicetype, "Unspecified") AS servicetype,
            COUNT(*) AS jobs,
            COALESCE(SUM(sr.servicecharge), 0) AS charges
       FROM tblassignment a
       JOIN tblrequest r            ON r.id = a.requestid
       LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
      WHERE a.technicianid = ? AND DATE(a.assigndate) BETWEEN ? AND ?
      GROUP BY COALESCE(s.servicetype, "Unspecified")
      ORDER BY jobs DESC',
    [$techId, $from, $to]
);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-4">
                <label class="form-label" for="from">From</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>" required>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="to">To</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>" required>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-file-earmark-bar-graph"></i> Generate report
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <?php foreach ([
        ['Jobs assigned',   count($assigned),        'card-checklist', 'secondary'],
        ['Completed',       $completedCount,         'check2-circle',  'success'],
        ['Still open',      $openCount,              'hourglass-split','warning'],
        ['Charges recorded', fmtMoney($totalCharge), 'cash-stack',     'primary'],
    ] as [$label, $value, $icon, $colour]): ?>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-bg-<?= $colour ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                <div><div class="stat-value"><?= e((string) $value) ?></div>
                     <div class="stat-label"><?= e($label) ?></div></div>
            </div></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Jobs assigned between <?= e(fmtDate($from)) ?> and <?= e(fmtDate($to)) ?></span>
                <button class="btn btn-sm btn-outline-primary btn-print no-print">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Service No.</th><th>Customer</th><th>Service</th>
                            <th>Status</th><th>Charge</th><th>Assigned</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$assigned): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-5">
                            No jobs were assigned to you in the selected period.
                        </td></tr>
                    <?php endif; ?>
                    <?php foreach ($assigned as $r): ?>
                        <tr>
                            <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                            <td class="small"><?= e($r['fullname']) ?></td>
                            <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                                <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                            <td><?= statusPill((int) $r['status']) ?></td>
                            <td class="small"><?= $r['servicecharge'] !== null ? e(fmtMoney($r['servicecharge'])) : '—' ?></td>
                            <td class="small text-secondary"><?= e(fmtDate($r['assigndate'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white small text-secondary">
                Report generated on <?= e(date('d M Y, H:i')) ?> for <?= e(currentUserName()) ?>.
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Breakdown by service type</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Service type</th><th>Jobs</th><th>Charges</th></tr></thead>
                    <tbody>
                    <?php if (!$byServiceType): ?>
                        <tr><td colspan="3" class="text-center text-secondary py-4">No data.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($byServiceType as $r): ?>
                        <tr>
                            <td class="small"><?= e($r['servicetype']) ?></td>
                            <td><span class="badge text-bg-light border"><?= (int) $r['jobs'] ?></span></td>
                            <td class="small"><?= e(fmtMoney($r['charges'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
