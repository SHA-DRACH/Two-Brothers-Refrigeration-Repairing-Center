<?php
/**
 * AJAX endpoint: live search over service requests.
 * Returns an HTML fragment (a results table) rather than JSON, so that the
 * calling page can insert it directly.
 *
 * The scope is taken from the session, never from the request, so a
 * technician cannot widen the search to another technician's jobs.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (!isLoggedIn()) {
    http_response_code(401);
    echo '<div class="alert alert-warning mb-0">Your session has expired. Please sign in again.</div>';
    exit;
}

$role = (string) currentRole();
$term = get('term');

if (mb_strlen($term) < 2) {
    echo '<p class="text-secondary small mb-0">Type at least two characters to search.</p>';
    exit;
}

$like = '%' . $term . '%';

$select = 'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation,
                  u.fullname, u.mobile AS usermobile,
                  b.brandname, s.servicetype, t.techname, sr.servicecharge
             FROM tblrequest r
             JOIN tblusers u              ON u.id = r.userid
             LEFT JOIN tblbrands b        ON b.id = r.brandid
             LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
             LEFT JOIN tblassignment a    ON a.requestid = r.id
             LEFT JOIN tbltechnician t    ON t.id = a.technicianid
             LEFT JOIN tblservicerecord sr ON sr.requestid = r.id';

$match = '(r.servicenumber LIKE ? OR u.fullname LIKE ? OR u.email LIKE ?
           OR u.mobile LIKE ? OR r.servicelocation LIKE ? OR r.contactnumber LIKE ?)';

switch ($role) {
    case 'admin':
        $sql    = "$select WHERE $match ORDER BY r.requestdate DESC LIMIT 25";
        $params = array_fill(0, 6, $like);
        $base   = 'admin/request-view.php?id=';
        break;

    case 'technician':
        $sql    = "$select WHERE a.technicianid = ? AND $match ORDER BY r.requestdate DESC LIMIT 25";
        $params = array_merge([currentUserId()], array_fill(0, 6, $like));
        $base   = 'technician/service-update.php?id=';
        break;

    default: // customer
        $sql    = "$select WHERE r.userid = ? AND $match ORDER BY r.requestdate DESC LIMIT 25";
        $params = array_merge([currentUserId()], array_fill(0, 6, $like));
        $base   = 'customer/request-view.php?id=';
        break;
}

$rows = fetchAll($sql, $params);

if (!$rows) {
    echo '<div class="alert alert-warning mb-0">'
       . '<i class="bi bi-search"></i> No service request matches <strong>' . e($term) . '</strong>.'
       . '</div>';
    exit;
}
?>
<p class="small text-secondary">
    <?= count($rows) ?> result<?= count($rows) === 1 ? '' : 's' ?> for "<strong><?= e($term) ?></strong>"
    <?= count($rows) === 25 ? ' (showing the first 25)' : '' ?>
</p>
<div class="table-responsive">
    <table class="table table-hover table-sm align-middle mb-0">
        <thead>
            <tr>
                <th>Service No.</th>
                <?php if ($role !== 'customer'): ?><th>Customer</th><?php endif; ?>
                <th>Service / Brand</th>
                <th>Location</th>
                <?php if ($role === 'admin'): ?><th>Technician</th><?php endif; ?>
                <th>Status</th><th>Charge</th><th>Date</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                <?php if ($role !== 'customer'): ?>
                    <td class="small"><?= e($r['fullname']) ?><br>
                        <span class="text-secondary"><?= e($r['usermobile']) ?></span></td>
                <?php endif; ?>
                <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                    <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                <td class="small" style="max-width:180px"><?= e($r['servicelocation']) ?></td>
                <?php if ($role === 'admin'): ?>
                    <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                <?php endif; ?>
                <td><?= statusPill((int) $r['status']) ?></td>
                <td class="small"><?= $r['servicecharge'] !== null ? e(fmtMoney($r['servicecharge'])) : '—' ?></td>
                <td class="small text-secondary"><?= e(fmtDate($r['requestdate'])) ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="<?= url($base . (int) $r['id']) ?>">Open</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
