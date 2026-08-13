<?php
/** Administrator: registered customer records. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Registered Users';
$activeMenu = 'customers';

if (isPost()) {
    requireCsrf();
    $action = post('action');
    $id     = postInt('id');
    $row    = fetchOne('SELECT fullname, status FROM tblusers WHERE id = ?', [$id]);

    if ($row === null) {
        flashError('That customer record could not be found.');
    } elseif ($action === 'toggle') {
        $new = (int) $row['status'] === 1 ? 0 : 1;
        q('UPDATE tblusers SET status = ? WHERE id = ?', [$new, $id]);
        logActivity('admin', currentUserId(), 'toggle_customer',
                    $row['fullname'] . ' -> ' . ($new ? 'active' : 'disabled'));
        flashSuccess('The account for ' . $row['fullname'] . ' is now ' . ($new ? 'active' : 'disabled') . '.');
    } elseif ($action === 'delete') {
        $requests = countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ?', [$id]);
        if ($requests > 0) {
            flashError('This customer has ' . $requests . ' service request(s) on record. Deleting the account '
                     . 'would destroy that service history; disable the account instead.');
        } else {
            q('DELETE FROM tblusers WHERE id = ?', [$id]);
            logActivity('admin', currentUserId(), 'delete_customer', (string) $row['fullname']);
            flashSuccess('The account for ' . $row['fullname'] . ' has been deleted.');
        }
    }
    redirect('admin/customers.php');
}

$keyword = get('q');
$params  = [];
$where   = '';
if ($keyword !== '') {
    $where  = 'WHERE u.fullname LIKE ? OR u.email LIKE ? OR u.mobile LIKE ? OR u.city LIKE ?';
    $like   = '%' . $keyword . '%';
    $params = [$like, $like, $like, $like];
}

$customers = fetchAll(
    "SELECT u.*,
            (SELECT COUNT(*) FROM tblrequest r WHERE r.userid = u.id) AS totalrequests,
            (SELECT COUNT(*) FROM tblrequest r WHERE r.userid = u.id AND r.status = " . STATUS_COMPLETED . ") AS completedrequests
       FROM tblusers u
       $where
      ORDER BY u.regdate DESC",
    $params
);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2">
            <div class="col-md-9">
                <input type="text" class="form-control" name="q" value="<?= e($keyword) ?>"
                       placeholder="Search by name, e-mail address, telephone number or city…">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?= count($customers) ?> registered customer<?= count($customers) === 1 ? '' : 's' ?></span>
        <button class="btn btn-sm btn-outline-primary btn-print no-print"><i class="bi bi-printer"></i> Print</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Customer</th><th>Contact</th><th>Location</th><th>Requests</th>
                    <th>Status</th><th>Registered</th><th class="no-print"></th></tr>
            </thead>
            <tbody>
            <?php if (!$customers): ?>
                <tr><td colspan="7" class="text-center text-secondary py-5">No customer records match your search.</td></tr>
            <?php endif; ?>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td class="fw-medium"><?= e($c['fullname']) ?></td>
                    <td class="small"><?= e($c['email']) ?><br><span class="text-secondary"><?= e($c['mobile']) ?></span></td>
                    <td class="small text-secondary" style="max-width:200px"><?= e($c['address'] ?: '—') ?></td>
                    <td>
                        <span class="badge text-bg-secondary"><?= (int) $c['totalrequests'] ?> total</span>
                        <span class="badge text-bg-success"><?= (int) $c['completedrequests'] ?> done</span>
                    </td>
                    <td>
                        <?php if ((int) $c['status'] === 1): ?>
                            <span class="badge text-bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Disabled</span>
                        <?php endif; ?>
                    </td>
                    <td class="small text-secondary"><?= e(fmtDate($c['regdate'])) ?></td>
                    <td class="text-end no-print" style="white-space:nowrap">
                        <a class="btn btn-sm btn-outline-primary"
                           href="<?= url('admin/customer-view.php?id=' . (int) $c['id']) ?>">View</a>
                        <form method="post" class="d-inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button class="btn btn-sm btn-outline-warning" type="submit"
                                    data-confirm="<?= (int) $c['status'] === 1
                                        ? 'Disable this customer account?' : 'Re-enable this customer account?' ?>">
                                <i class="bi bi-<?= (int) $c['status'] === 1 ? 'pause' : 'play' ?>"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
