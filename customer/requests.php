<?php
/** Customer: complete history of the signed-in customer's requests. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('customer');

$userId = currentUserId();
$status = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
$from   = get('from');
$to     = get('to');

$pageTitle  = 'My Requests';
$activeMenu = 'requests';

$where  = ['r.userid = ?'];
$params = [$userId];

if ($status !== null && array_key_exists($status, STATUS_LABELS)) {
    $where[]  = 'r.status = ?';
    $params[] = $status;
    $pageTitle = statusLabel($status) . ' Requests';
    if ($status === STATUS_COMPLETED) { $activeMenu = 'history'; }
}
if ($from !== '' && isValidDate($from)) { $where[] = 'DATE(r.requestdate) >= ?'; $params[] = $from; }
if ($to   !== '' && isValidDate($to))   { $where[] = 'DATE(r.requestdate) <= ?'; $params[] = $to; }

$requests = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation, r.preferreddate,
            r.adminremark, b.brandname, s.servicetype,
            t.techname, a.assigndate,
            sr.servicecharge, sr.completiondate
       FROM tblrequest r
       LEFT JOIN tblbrands b        ON b.id = r.brandid
       LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
       LEFT JOIN tblassignment a    ON a.requestid = r.id
       LEFT JOIN tbltechnician t    ON t.id = a.technicianid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
      WHERE ' . implode(' AND ', $where) . '
      ORDER BY r.requestdate DESC',
    $params
);

$totalCharge = array_sum(array_map(static fn($r) => (float) ($r['servicecharge'] ?? 0), $requests));

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (STATUS_LABELS as $code => $label): ?>
                        <option value="<?= $code ?>"<?= $status === $code ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="from">From</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="to">To</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>">
            </div>
            <div class="col-6 col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><?= count($requests) ?> request<?= count($requests) === 1 ? '' : 's' ?></span>
        <div class="d-flex gap-2 no-print">
            <a class="btn btn-sm btn-primary" href="<?= url('customer/new-request.php') ?>">
                <i class="bi bi-plus-circle"></i> New request
            </a>
            <button class="btn btn-sm btn-outline-primary btn-print"><i class="bi bi-printer"></i> Print</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Service No.</th><th>Service / Brand</th><th>Location</th><th>Technician</th>
                    <th>Status</th><th>Charge</th><th>Submitted</th><th class="no-print"></th></tr>
            </thead>
            <tbody>
            <?php if (!$requests): ?>
                <tr><td colspan="8" class="text-center text-secondary py-5">
                    No requests match the selected filters.
                    <div class="mt-3 no-print">
                        <a class="btn btn-primary" href="<?= url('customer/new-request.php') ?>">
                            Submit a service request
                        </a>
                    </div>
                </td></tr>
            <?php endif; ?>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                    <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                        <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                    <td class="small" style="max-width:180px"><?= e($r['servicelocation']) ?></td>
                    <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                    <td><?= statusPill((int) $r['status']) ?></td>
                    <td class="small"><?= $r['servicecharge'] !== null ? e(fmtMoney($r['servicecharge'])) : '—' ?></td>
                    <td class="small text-secondary"><?= e(fmtDate($r['requestdate'])) ?></td>
                    <td class="text-end no-print">
                        <a class="btn btn-sm btn-outline-primary"
                           href="<?= url('customer/request-view.php?id=' . (int) $r['id']) ?>">Details</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <?php if ($requests && $totalCharge > 0): ?>
                <tfoot><tr class="table-light">
                    <th colspan="5" class="text-end">Total charged</th>
                    <th class="text-success"><?= e(fmtMoney($totalCharge)) ?></th>
                    <th colspan="2"></th>
                </tr></tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
