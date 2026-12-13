<?php
/**
 * Customer: full detail and progress of one of the customer's own requests.
 * A customer may cancel a request only while it has not yet been started.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('customer');

$userId    = currentUserId();
$requestId = getInt('id');
$request   = $requestId > 0 ? requestDetail($requestId) : null;

if ($request === null || (int) $request['userid'] !== $userId) {
    flashError('That service request could not be found in your account.');
    redirect('customer/requests.php');
}

$pageTitle  = 'Request ' . $request['servicenumber'];
$activeMenu = 'requests';

if (isPost()) {
    requireCsrf();

    if (post('action') === 'cancel') {
        if (in_array((int) $request['status'], [STATUS_NEW, STATUS_ASSIGNED], true)) {
            q('UPDATE tblrequest SET status = ?, adminremark = ? WHERE id = ? AND userid = ?',
              [STATUS_CANCELLED, 'Cancelled by the customer.', $requestId, $userId]);
            logActivity('customer', $userId, 'cancel_request', (string) $request['servicenumber']);
            flashSuccess('Request ' . $request['servicenumber'] . ' has been cancelled.');
        } else {
            flashError('This request can no longer be cancelled because work has already begun. '
                     . 'Please contact the centre directly.');
        }
        redirect('customer/request-view.php?id=' . $requestId);
    }
}

$status     = (int) $request['status'];
$canCancel  = in_array($status, [STATUS_NEW, STATUS_ASSIGNED], true);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="mb-3 no-print">
    <a class="btn btn-sm btn-outline-secondary" href="<?= url('customer/requests.php') ?>">
        <i class="bi bi-arrow-left"></i> Back to my requests
    </a>
    <button class="btn btn-sm btn-outline-primary btn-print"><i class="bi bi-printer"></i> Print</button>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-mono"><?= e($request['servicenumber']) ?></span>
                <?= statusPill($status) ?>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 fw-normal text-secondary">Service type</dt>
                    <dd class="col-sm-8"><?= e($request['servicetype'] ?? '—') ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Brand</dt>
                    <dd class="col-sm-8"><?= e($request['brandname'] ?? '—') ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Model / capacity</dt>
                    <dd class="col-sm-8"><?= e($request['acmodel'] ?: '—') ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Service location</dt>
                    <dd class="col-sm-8"><?= e($request['servicelocation']) ?><?= $request['city'] ? ', ' . e($request['city']) : '' ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Contact on site</dt>
                    <dd class="col-sm-8"><?= e($request['contactperson']) ?> &middot; <?= e($request['contactnumber']) ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Preferred appointment</dt>
                    <dd class="col-sm-8"><?= e(fmtDate($request['preferreddate'])) ?>
                        <?= $request['preferredtime'] ? ' &middot; ' . e($request['preferredtime']) : '' ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Submitted on</dt>
                    <dd class="col-sm-8"><?= e(fmtDate($request['requestdate'], true)) ?></dd>

                    <dt class="col-sm-12 fw-normal text-secondary mt-3">Problem you reported</dt>
                    <dd class="col-sm-12 mb-0">
                        <div class="note-box"><?= nl2br(e($request['problem'])) ?></div>
                    </dd>
                </dl>

                <?php if ($request['adminremark']): ?>
                    <div class="alert alert-info mt-3 mb-0 small">
                        <strong>Message from the centre:</strong> <?= e($request['adminremark']) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($request['recordid']): ?>
            <div class="card">
                <div class="card-header">Work carried out</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 fw-normal text-secondary">Work performed</dt>
                        <dd class="col-sm-8"><?= nl2br(e($request['workdone'])) ?></dd>

                        <dt class="col-sm-4 fw-normal text-secondary">Parts used</dt>
                        <dd class="col-sm-8"><?= e($request['partsused'] ?: '—') ?></dd>

                        <dt class="col-sm-4 fw-normal text-secondary">Service charge</dt>
                        <dd class="col-sm-8"><span class="fs-5 fw-semibold text-success"><?= e(fmtMoney($request['servicecharge'])) ?></span></dd>

                        <?php if ($request['techremark']): ?>
                            <dt class="col-sm-4 fw-normal text-secondary">Technician's recommendation</dt>
                            <dd class="col-sm-8"><?= e($request['techremark']) ?></dd>
                        <?php endif; ?>

                        <dt class="col-sm-4 fw-normal text-secondary">Completed on</dt>
                        <dd class="col-sm-8 mb-0"><?= (int) $request['status'] === STATUS_COMPLETED ? e(fmtDate($request['completiondate'], true)) : 'Not yet completed' ?></dd>
                    </dl>
                </div>
                <div class="card-footer small text-secondary">
                    Charges are recorded for your reference. Payment is settled directly with the centre;
                    the system does not process payments.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">Progress</div>
            <div class="card-body">
                <ul class="timeline mb-0">
                    <li>
                        <strong>Request received</strong>
                        <div class="small text-secondary"><?= e(fmtDate($request['requestdate'], true)) ?></div>
                    </li>
                    <li class="<?= $request['assigndate'] ? '' : 'muted' ?>">
                        <strong>Technician assigned</strong>
                        <div class="small text-secondary">
                            <?= $request['assigndate']
                                ? e($request['techname']) . ' &middot; ' . e(fmtDate($request['assigndate'], true))
                                : 'Awaiting assignment' ?>
                        </div>
                    </li>
                    <li class="<?= in_array($status, [STATUS_IN_PROGRESS, STATUS_COMPLETED], true) ? '' : 'muted' ?>">
                        <strong>Work in progress</strong>
                        <div class="small text-secondary">
                            <?= in_array($status, [STATUS_IN_PROGRESS, STATUS_COMPLETED], true)
                                ? 'The technician has started work' : 'Not yet started' ?>
                        </div>
                    </li>
                    <li class="<?= $status === STATUS_COMPLETED ? '' : 'muted' ?>">
                        <strong>Service completed</strong>
                        <div class="small text-secondary">
                            <?= $status === STATUS_COMPLETED && $request['completiondate'] ? e(fmtDate($request['completiondate'], true)) : 'Not yet completed' ?>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <?php if ($request['techname'] && $status !== STATUS_CANCELLED): ?>
            <div class="card mb-3">
                <div class="card-header">Assigned technician</div>
                <div class="card-body d-flex gap-3 align-items-start">
                    <?php if (!empty($request['techpic'])): require_once dirname(__DIR__) . '/includes/uploads.php'; ?>
                        <img class="avatar lg" src="<?= e(avatarUrl($request['techpic'])) ?>" alt="Photo of <?= e($request['techname']) ?>">
                    <?php else: ?>
                        <span class="avatar lg"><i class="bi bi-person-gear"></i></span>
                    <?php endif; ?>
                    <div>
                    <h2 class="h6 mb-1"><?= e($request['techname']) ?></h2>
                    <ul class="list-unstyled small mb-0">
                        <li><i class="bi bi-telephone text-secondary"></i> <?= e($request['techmobile']) ?></li>
                        <li><i class="bi bi-envelope text-secondary"></i> <?= e($request['techemail']) ?></li>
                    </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($canCancel): ?>
            <div class="card no-print">
                <div class="card-header">Cancel this request</div>
                <div class="card-body">
                    <p class="small text-secondary">
                        You may cancel this request while work has not yet begun. Once a technician has
                        started the repair, cancellation must be arranged with the centre directly.
                    </p>
                    <form method="post">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="cancel">
                        <button class="btn btn-outline-danger w-100" type="submit"
                                data-confirm="Cancel this service request? This cannot be undone.">
                            <i class="bi bi-x-circle"></i> Cancel request
                        </button>
                    </form>
                </div>
            </div>
        <?php elseif ($status === STATUS_CANCELLED): ?>
            <div class="alert alert-danger">
                <i class="bi bi-x-circle"></i> This service request has been cancelled.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/_request-documents.php'; ?>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
