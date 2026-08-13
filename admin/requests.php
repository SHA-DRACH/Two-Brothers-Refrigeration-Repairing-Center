<?php
/** Administrator: list and filter all customer service requests. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Service Requests';
$activeMenu = 'requests';

/* ---- Filters ---------------------------------------------------- */
$status   = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
$from     = get('from');
$to       = get('to');
$keyword  = get('q');

$where  = [];
$params = [];

if ($status !== null && array_key_exists($status, STATUS_LABELS)) {
    $where[]  = 'r.status = ?';
    $params[] = $status;
    $pageTitle = statusLabel($status) . ' Requests';
    if ($status === STATUS_NEW) { $activeMenu = 'assign'; }
}
if ($from !== '' && isValidDate($from)) { $where[] = 'DATE(r.requestdate) >= ?'; $params[] = $from; }
if ($to   !== '' && isValidDate($to))   { $where[] = 'DATE(r.requestdate) <= ?'; $params[] = $to; }
if ($keyword !== '') {
    $where[]  = '(r.servicenumber LIKE ? OR u.fullname LIKE ? OR u.email LIKE ? OR u.mobile LIKE ? OR r.servicelocation LIKE ?)';
    $like     = '%' . $keyword . '%';
    array_push($params, $like, $like, $like, $like, $like);
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ---- Pagination -------------------------------------------------- */
$perPage = 15;
$page    = max(1, getInt('page', 1));
$total   = countRows("SELECT COUNT(*) FROM tblrequest r JOIN tblusers u ON u.id = r.userid $whereSql", $params);
$pages   = max(1, (int) ceil($total / $perPage));
$page    = min($page, $pages);
$offset  = ($page - 1) * $perPage;

$requests = fetchAll(
    "SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation, r.preferreddate,
            u.fullname, u.mobile AS usermobile,
            b.brandname, s.servicetype,
            t.techname, a.assigndate,
            sr.servicecharge
       FROM tblrequest r
       JOIN tblusers u             ON u.id = r.userid
       LEFT JOIN tblbrands b       ON b.id = r.brandid
       LEFT JOIN tblservicetype s  ON s.id = r.servicetypeid
       LEFT JOIN tblassignment a   ON a.requestid = r.id
       LEFT JOIN tbltechnician t   ON t.id = a.technicianid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
       $whereSql
      ORDER BY r.requestdate DESC
      LIMIT $perPage OFFSET $offset",
    $params
);

/** Preserve the current filters when building a page link. */
function pageLink(int $n): string
{
    $qs = $_GET;
    $qs['page'] = $n;
    return url('admin/requests.php?' . http_build_query($qs));
}

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (STATUS_LABELS as $code => $label): ?>
                        <option value="<?= $code ?>"<?= $status === $code ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" for="from">From</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" for="to">To</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="q">Keyword</label>
                <input type="text" class="form-control" id="q" name="q" value="<?= e($keyword) ?>"
                       placeholder="Service no., name, phone…">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><?= (int) $total ?> request<?= $total === 1 ? '' : 's' ?> found</span>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-secondary" href="<?= url('admin/requests.php') ?>">Reset filters</a>
            <button class="btn btn-sm btn-outline-primary btn-print"><i class="bi bi-printer"></i> Print</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Service No.</th><th>Customer</th><th>Service / Brand</th>
                    <th>Location</th><th>Technician</th><th>Status</th>
                    <th>Charge</th><th>Requested</th><th class="no-print"></th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$requests): ?>
                <tr><td colspan="9" class="text-center text-secondary py-5">
                    No service requests match the selected filters.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                    <td>
                        <div class="fw-medium"><?= e($r['fullname']) ?></div>
                        <div class="small text-secondary"><?= e($r['usermobile']) ?></div>
                    </td>
                    <td class="small">
                        <?= e($r['servicetype'] ?? '—') ?><br>
                        <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span>
                    </td>
                    <td class="small" style="max-width:180px"><?= e($r['servicelocation']) ?></td>
                    <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                    <td><?= statusPill((int) $r['status']) ?></td>
                    <td class="small"><?= $r['servicecharge'] !== null ? e(fmtMoney($r['servicecharge'])) : '—' ?></td>
                    <td class="small text-secondary"><?= e(fmtDate($r['requestdate'])) ?></td>
                    <td class="text-end no-print">
                        <a class="btn btn-sm btn-outline-primary"
                           href="<?= url('admin/request-view.php?id=' . (int) $r['id']) ?>">
                            <?= (int) $r['status'] === STATUS_NEW ? 'Assign' : 'View' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <div class="card-footer bg-white no-print">
            <nav>
                <ul class="pagination pagination-sm mb-0 justify-content-center flex-wrap">
                    <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                        <a class="page-link" href="<?= pageLink(max(1, $page - 1)) ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item<?= $i === $page ? ' active' : '' ?>">
                            <a class="page-link" href="<?= pageLink($i) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item<?= $page >= $pages ? ' disabled' : '' ?>">
                        <a class="page-link" href="<?= pageLink(min($pages, $page + 1)) ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
