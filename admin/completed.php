<?php
/**
 * Administrator: completed services, showing the technician, the customer,
 * the repair details and the charge recorded for each.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Completed Services';
$activeMenu = 'completed';

$from = get('from');
$to   = get('to');
$tech = getInt('tech');

$where  = ['r.status = ?'];
$params = [STATUS_COMPLETED];

if ($from !== '' && isValidDate($from)) { $where[] = 'DATE(sr.completiondate) >= ?'; $params[] = $from; }
if ($to   !== '' && isValidDate($to))   { $where[] = 'DATE(sr.completiondate) <= ?'; $params[] = $to; }
if ($tech > 0)                          { $where[] = 'sr.technicianid = ?';          $params[] = $tech; }

$whereSql = 'WHERE ' . implode(' AND ', $where);

$rows = fetchAll(
    "SELECT r.id, r.servicenumber, r.requestdate, r.servicelocation,
            u.fullname, u.mobile AS usermobile,
            b.brandname, s.servicetype,
            t.techname,
            sr.workdone, sr.partsused, sr.servicecharge, sr.completiondate
       FROM tblrequest r
       JOIN tblservicerecord sr    ON sr.requestid = r.id
       JOIN tblusers u             ON u.id = r.userid
       JOIN tbltechnician t        ON t.id = sr.technicianid
       LEFT JOIN tblbrands b       ON b.id = r.brandid
       LEFT JOIN tblservicetype s  ON s.id = r.servicetypeid
       $whereSql
      ORDER BY sr.completiondate DESC",
    $params
);

$totalCharge = array_sum(array_map(static fn($r) => (float) $r['servicecharge'], $rows));
$technicians = fetchAll('SELECT id, techname FROM tbltechnician ORDER BY techname');

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label" for="from">Completed from</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="to">Completed to</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="tech">Technician</label>
                <select class="form-select" id="tech" name="tech">
                    <option value="">All technicians</option>
                    <?php foreach ($technicians as $t): ?>
                        <option value="<?= (int) $t['id'] ?>"<?= $tech === (int) $t['id'] ? ' selected' : '' ?>>
                            <?= e($t['techname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-bg-success"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="stat-value"><?= count($rows) ?></div>
                    <div class="stat-label">Completed services</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-bg-primary"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-value"><?= e(fmtMoney($totalCharge)) ?></div>
                    <div class="stat-label">Total charges recorded</div>
                </div>
            </div>
        </div>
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
                <tr><th>Service No.</th><th>Customer</th><th>Service / Brand</th><th>Technician</th>
                    <th>Work performed</th><th>Charge</th><th>Completed</th><th class="no-print"></th></tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="8" class="text-center text-secondary py-5">
                    No completed services match the selected filters.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                    <td class="small"><?= e($r['fullname']) ?><br>
                        <span class="text-secondary"><?= e($r['usermobile']) ?></span></td>
                    <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                        <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                    <td class="small"><?= e($r['techname']) ?></td>
                    <td class="small" style="max-width:260px"><?= e(mb_strimwidth($r['workdone'], 0, 120, '…')) ?>
                        <?php if ($r['partsused']): ?>
                            <div class="text-secondary">Parts: <?= e($r['partsused']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold text-success"><?= e(fmtMoney($r['servicecharge'])) ?></td>
                    <td class="small text-secondary"><?= e(fmtDate($r['completiondate'], true)) ?></td>
                    <td class="text-end no-print">
                        <a class="btn btn-sm btn-outline-secondary"
                           href="<?= url('admin/request-view.php?id=' . (int) $r['id']) ?>">Open</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <?php if ($rows): ?>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="5" class="text-end">Total</th>
                        <th class="text-success"><?= e(fmtMoney($totalCharge)) ?></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
