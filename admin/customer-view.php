<?php
/** Administrator: one customer's record and complete service history. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$id       = getInt('id');
$customer = $id > 0 ? fetchOne('SELECT * FROM tblusers WHERE id = ?', [$id]) : null;

if ($customer === null) {
    flashError('That customer record could not be found.');
    redirect('admin/customers.php');
}

$pageTitle  = $customer['fullname'];
$activeMenu = 'customers';

$requests = fetchAll(
    'SELECT r.id, r.servicenumber, r.status, r.requestdate, r.servicelocation,
            b.brandname, s.servicetype, t.techname, sr.servicecharge, sr.completiondate
       FROM tblrequest r
       LEFT JOIN tblbrands b        ON b.id = r.brandid
       LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
       LEFT JOIN tblassignment a    ON a.requestid = r.id
       LEFT JOIN tbltechnician t    ON t.id = a.technicianid
       LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
      WHERE r.userid = ?
      ORDER BY r.requestdate DESC',
    [$id]
);

$totalSpend = (float) fetchValue(
    'SELECT COALESCE(SUM(sr.servicecharge), 0)
       FROM tblservicerecord sr JOIN tblrequest r ON r.id = sr.requestid
      WHERE r.userid = ? AND r.status = ?', [$id, STATUS_COMPLETED], 0
);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="mb-3 no-print">
    <a class="btn btn-sm btn-outline-secondary" href="<?= url('admin/customers.php') ?>">
        <i class="bi bi-arrow-left"></i> Back to registered users
    </a>
    <button class="btn btn-sm btn-outline-primary btn-print"><i class="bi bi-printer"></i> Print</button>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Customer record</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 fw-normal text-secondary">Full name</dt>
                    <dd class="col-7 fw-medium"><?= e($customer['fullname']) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">E-mail</dt>
                    <dd class="col-7"><?= e($customer['email']) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Telephone</dt>
                    <dd class="col-7"><?= e($customer['mobile']) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Address</dt>
                    <dd class="col-7"><?= e($customer['address'] ?: '—') ?></dd>

                    <dt class="col-5 fw-normal text-secondary">City</dt>
                    <dd class="col-7"><?= e($customer['city'] ?: '—') ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Registered</dt>
                    <dd class="col-7"><?= e(fmtDate($customer['regdate'], true)) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Account status</dt>
                    <dd class="col-7 mb-0">
                        <?= (int) $customer['status'] === 1
                            ? '<span class="badge text-bg-success">Active</span>'
                            : '<span class="badge text-bg-secondary">Disabled</span>' ?>
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary small">Total requests</span>
                    <span class="fw-semibold"><?= count($requests) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary small">Completed services</span>
                    <span class="fw-semibold">
                        <?= count(array_filter($requests, static fn($r) => (int) $r['status'] === STATUS_COMPLETED)) ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small">Charges recorded</span>
                    <span class="fw-semibold text-success"><?= e(fmtMoney($totalSpend)) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Service history</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Service No.</th><th>Service / Brand</th><th>Technician</th>
                            <th>Status</th><th>Charge</th><th>Date</th><th class="no-print"></th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$requests): ?>
                        <tr><td colspan="7" class="text-center text-secondary py-5">
                            This customer has not submitted any service requests.
                        </td></tr>
                    <?php endif; ?>
                    <?php foreach ($requests as $r): ?>
                        <tr>
                            <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                            <td class="small"><?= e($r['servicetype'] ?? '—') ?><br>
                                <span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                            <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                            <td><?= statusPill((int) $r['status']) ?></td>
                            <td class="small"><?= $r['servicecharge'] !== null ? e(fmtMoney($r['servicecharge'])) : '—' ?></td>
                            <td class="small text-secondary"><?= e(fmtDate($r['requestdate'])) ?></td>
                            <td class="text-end no-print">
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
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
