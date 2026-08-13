<?php
/** Technician: all service requests assigned to the signed-in technician. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('technician');

$pageTitle  = 'Assigned Services';
$activeMenu = 'assigned';

$techId = currentUserId();
$status = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
$from   = get('from');
$to     = get('to');

$where  = ['a.technicianid = ?'];
$params = [$techId];

if ($status !== null && array_key_exists($status, STATUS_LABELS)) {
    $where[]  = 'r.status = ?';
    $params[] = $status;
    $pageTitle = statusLabel($status) . ' Services';
} else {
    // By default show only work that is still open.
    $where[]  = 'r.status IN (?, ?)';
    array_push($params, STATUS_ASSIGNED, STATUS_IN_PROGRESS);
}
if ($from !== '' && isValidDate($from)) { $where[] = 'DATE(a.assigndate) >= ?'; $params[] = $from; }
if ($to   !== '' && isValidDate($to))   { $where[] = 'DATE(a.assigndate) <= ?'; $params[] = $to; }

$jobs = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation, r.city,
            r.contactperson, r.contactnumber, r.preferreddate, r.preferredtime, r.problem, r.acmodel,
            u.fullname, u.email AS useremail, u.mobile AS usermobile,
            b.brandname, s.servicetype,
            a.assigndate, a.assignremark,
            sr.servicecharge, sr.completiondate
       FROM tblassignment a
       JOIN tblrequest r            ON r.id = a.requestid
       JOIN tblusers u              ON u.id = r.userid
       LEFT JOIN tblbrands b        ON b.id = r.brandid
       LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
      WHERE ' . implode(' AND ', $where) . '
      ORDER BY r.status, r.preferreddate IS NULL, r.preferreddate, a.assigndate DESC',
    $params
);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Open jobs only</option>
                    <?php foreach (STATUS_LABELS as $code => $label): ?>
                        <option value="<?= $code ?>"<?= $status === $code ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="from">Assigned from</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="to">Assigned to</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>">
            </div>
            <div class="col-6 col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?= count($jobs) ?> service<?= count($jobs) === 1 ? '' : 's' ?></span>
        <button class="btn btn-sm btn-outline-primary btn-print no-print"><i class="bi bi-printer"></i> Print</button>
    </div>
    <div class="list-group list-group-flush">
        <?php if (!$jobs): ?>
            <div class="list-group-item text-center text-secondary py-5">
                No service requests match the selected filters.
            </div>
        <?php endif; ?>
        <?php foreach ($jobs as $j): ?>
            <div class="list-group-item">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="text-mono small text-secondary"><?= e($j['servicenumber']) ?></span>
                            <?= statusPill((int) $j['status']) ?>
                        </div>
                        <h2 class="h6 mb-2">
                            <?= e($j['servicetype'] ?? 'Service') ?>
                            <?php if ($j['brandname']): ?>
                                <span class="text-secondary fw-normal">&middot; <?= e($j['brandname']) ?></span>
                            <?php endif; ?>
                            <?php if ($j['acmodel']): ?>
                                <span class="text-secondary fw-normal">&middot; <?= e($j['acmodel']) ?></span>
                            <?php endif; ?>
                        </h2>

                        <div class="border rounded bg-light p-2 small mb-2">
                            <strong>Problem reported:</strong> <?= nl2br(e($j['problem'])) ?>
                        </div>

                        <?php if ($j['assignremark']): ?>
                            <div class="small mb-2">
                                <strong>Instruction from the administrator:</strong> <?= e($j['assignremark']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-4">
                        <ul class="list-unstyled small mb-3">
                            <li><i class="bi bi-person text-secondary"></i> <?= e($j['fullname']) ?></li>
                            <li><i class="bi bi-telephone text-secondary"></i> <?= e($j['contactnumber']) ?>
                                <span class="text-secondary">(<?= e($j['contactperson']) ?>)</span></li>
                            <li><i class="bi bi-envelope text-secondary"></i> <?= e($j['useremail']) ?></li>
                            <li><i class="bi bi-geo-alt text-secondary"></i> <?= e($j['servicelocation']) ?><?= $j['city'] ? ', ' . e($j['city']) : '' ?></li>
                            <li><i class="bi bi-calendar-event text-secondary"></i>
                                Preferred: <?= e(fmtDate($j['preferreddate'])) ?>
                                <?= $j['preferredtime'] ? ' &middot; ' . e($j['preferredtime']) : '' ?></li>
                            <li><i class="bi bi-clock-history text-secondary"></i>
                                Assigned <?= e(fmtDate($j['assigndate'], true)) ?></li>
                            <?php if ($j['servicecharge'] !== null): ?>
                                <li><i class="bi bi-cash text-success"></i>
                                    Charge recorded: <strong><?= e(fmtMoney($j['servicecharge'])) ?></strong></li>
                            <?php endif; ?>
                        </ul>
                        <a class="btn btn-sm btn-primary w-100 no-print"
                           href="<?= url('technician/service-update.php?id=' . (int) $j['id']) ?>">
                            <i class="bi bi-tools"></i>
                            <?= (int) $j['status'] === STATUS_COMPLETED ? 'View record' : 'Update this service' ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
