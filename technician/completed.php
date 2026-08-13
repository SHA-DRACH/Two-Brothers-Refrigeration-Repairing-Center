<?php
/** Technician: services completed by the signed-in technician. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('technician');

$pageTitle  = 'Completed Services';
$activeMenu = 'completed';

$techId = currentUserId();
$from   = get('from');
$to     = get('to');

$where  = ['sr.technicianid = ?', 'r.status = ?'];
$params = [$techId, STATUS_COMPLETED];

if ($from !== '' && isValidDate($from)) { $where[] = 'DATE(sr.completiondate) >= ?'; $params[] = $from; }
if ($to   !== '' && isValidDate($to))   { $where[] = 'DATE(sr.completiondate) <= ?'; $params[] = $to; }

$rows = fetchAll(
    'SELECT r.id, r.servicenumber, r.requestdate, r.servicelocation,
            u.fullname, u.mobile AS usermobile,
            b.brandname, s.servicetype,
            sr.workdone, sr.partsused, sr.servicecharge, sr.techremark, sr.completiondate,
            DATEDIFF(sr.completiondate, r.requestdate) AS turnarounddays
       FROM tblservicerecord sr
       JOIN tblrequest r           ON r.id = sr.requestid
       JOIN tblusers u             ON u.id = r.userid
       LEFT JOIN tblbrands b       ON b.id = r.brandid
       LEFT JOIN tblservicetype s  ON s.id = r.servicetypeid
      WHERE ' . implode(' AND ', $where) . '
      ORDER BY sr.completiondate DESC',
    $params
);

$totalCharge = array_sum(array_map(static fn($r) => (float) $r['servicecharge'], $rows));

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-4">
                <label class="form-label" for="from">Completed from</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="to">Completed to</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>">
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon text-bg-success"><i class="bi bi-check2-circle"></i></div>
            <div><div class="stat-value"><?= count($rows) ?></div>
                 <div class="stat-label">Services completed</div></div>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon text-bg-primary"><i class="bi bi-cash-stack"></i></div>
            <div><div class="stat-value"><?= e(fmtMoney($totalCharge)) ?></div>
                 <div class="stat-label">Charges recorded</div></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Completed service records</span>
        <button class="btn btn-sm btn-outline-primary btn-print no-print"><i class="bi bi-printer"></i> Print</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Service No.</th><th>Customer</th><th>Service</th><th>Work performed</th>
                    <th>Charge</th><th>Turnaround</th><th>Completed</th><th class="no-print"></th></tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="8" class="text-center text-secondary py-5">
                    You have not completed any services in the selected period.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                    <td class="small"><?= e($r['fullname']) ?><br>
                        <span class="text-secondary"><?= e($r['usermobile']) ?></span></td>
                    <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                        <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                    <td class="small" style="max-width:260px">
                        <?= e(mb_strimwidth((string) $r['workdone'], 0, 120, '…')) ?>
                        <?php if ($r['partsused']): ?>
                            <div class="text-secondary">Parts: <?= e($r['partsused']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold text-success"><?= e(fmtMoney($r['servicecharge'])) ?></td>
                    <td class="small"><?= (int) $r['turnarounddays'] ?> day<?= (int) $r['turnarounddays'] === 1 ? '' : 's' ?></td>
                    <td class="small text-secondary"><?= e(fmtDate($r['completiondate'], true)) ?></td>
                    <td class="text-end no-print">
                        <a class="btn btn-sm btn-outline-secondary"
                           href="<?= url('technician/service-update.php?id=' . (int) $r['id']) ?>">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <?php if ($rows): ?>
                <tfoot><tr class="table-light">
                    <th colspan="4" class="text-end">Total</th>
                    <th class="text-success"><?= e(fmtMoney($totalCharge)) ?></th>
                    <th colspan="3"></th>
                </tr></tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
