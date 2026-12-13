<?php
/**
 * Administrator: full detail of one service request, with the actions
 * that drive the request life cycle — assignment to a technician,
 * status change and cancellation.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$requestId = getInt('id');
$request   = $requestId > 0 ? requestDetail($requestId) : null;

if ($request === null) {
    flashError('The service request requested could not be found.');
    redirect('admin/requests.php');
}

$pageTitle  = 'Service Request ' . $request['servicenumber'];
$activeMenu = 'requests';

/* ---------------- Actions ---------------------------------------- */
if (isPost()) {
    requireCsrf();
    $action = post('action');

    if ($action === 'assign') {
        $technicianId = postInt('technicianid');
        $remark       = post('assignremark');
        $tech         = fetchOne('SELECT id, techname, status FROM tbltechnician WHERE id = ?', [$technicianId]);

        if ($tech === null) {
            flashError('Please select a technician.');
        } elseif ((int) $tech['status'] === 0) {
            flashError('That technician account is disabled and cannot receive assignments.');
        } elseif ((int) $request['status'] === STATUS_COMPLETED) {
            flashError('A completed service cannot be reassigned.');
        } else {
            $pdo = db();
            $pdo->beginTransaction();
            try {
                if ($request['assignmentid']) {
                    q('UPDATE tblassignment SET technicianid = ?, adminid = ?, assignremark = ?, assigndate = NOW()
                        WHERE requestid = ?',
                      [$technicianId, currentUserId(), $remark, $requestId]);
                    $msg = 'reassigned';
                } else {
                    q('INSERT INTO tblassignment (requestid, technicianid, adminid, assignremark)
                       VALUES (?, ?, ?, ?)',
                      [$requestId, $technicianId, currentUserId(), $remark]);
                    $msg = 'assigned';
                }

                if ((int) $request['status'] === STATUS_NEW) {
                    q('UPDATE tblrequest SET status = ? WHERE id = ?', [STATUS_ASSIGNED, $requestId]);
                }
                $pdo->commit();

                logActivity('admin', currentUserId(), 'assign_request',
                            $request['servicenumber'] . ' -> ' . $tech['techname']);
                flashSuccess('Request ' . $request['servicenumber'] . ' has been ' . $msg
                           . ' to ' . $tech['techname'] . '.');
            } catch (Throwable $ex) {
                $pdo->rollBack();
                flashError('The assignment could not be saved. Please try again.');
            }
        }
        redirect('admin/request-view.php?id=' . $requestId);
    }

    if ($action === 'status') {
        $newStatus = postInt('status', -1);
        $remark    = post('adminremark');

        if (!array_key_exists($newStatus, STATUS_LABELS)) {
            flashError('Please select a valid status.');
        } elseif ($newStatus === STATUS_COMPLETED && !$request['recordid']) {
            flashError('A request cannot be marked completed until the technician has recorded '
                     . 'the work performed and the service charge.');
        } elseif (in_array($newStatus, [STATUS_ASSIGNED, STATUS_IN_PROGRESS], true) && !$request['assignmentid']) {
            flashError('Assign a technician before setting this status.');
        } else {
            q('UPDATE tblrequest SET status = ?, adminremark = ? WHERE id = ?',
              [$newStatus, $remark, $requestId]);
            logActivity('admin', currentUserId(), 'status_change',
                        $request['servicenumber'] . ' -> ' . statusLabel($newStatus));
            flashSuccess('The status of ' . $request['servicenumber'] . ' is now "'
                       . statusLabel($newStatus) . '".');
        }
        redirect('admin/request-view.php?id=' . $requestId);
    }
}

$technicians = techniciansWithWorkload();

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="mb-3 no-print">
    <a class="btn btn-sm btn-outline-secondary" href="<?= url('admin/requests.php') ?>">
        <i class="bi bi-arrow-left"></i> Back to all requests
    </a>
    <button class="btn btn-sm btn-outline-primary btn-print"><i class="bi bi-printer"></i> Print</button>
</div>

<div class="row g-3">
    <!-- ------------------------ Request detail ------------------------ -->
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-mono"><?= e($request['servicenumber']) ?></span>
                <?= statusPill((int) $request['status']) ?>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 fw-normal text-secondary">Service type</dt>
                    <dd class="col-sm-8"><?= e($request['servicetype'] ?? '—') ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Air conditioner brand</dt>
                    <dd class="col-sm-8"><?= e($request['brandname'] ?? '—') ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Model / capacity</dt>
                    <dd class="col-sm-8"><?= e($request['acmodel'] ?: '—') ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Service location</dt>
                    <dd class="col-sm-8"><?= e($request['servicelocation']) ?><?= $request['city'] ? ', ' . e($request['city']) : '' ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Contact on site</dt>
                    <dd class="col-sm-8"><?= e($request['contactperson']) ?> &middot; <?= e($request['contactnumber']) ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Preferred date / time</dt>
                    <dd class="col-sm-8"><?= e(fmtDate($request['preferreddate'])) ?>
                        <?= $request['preferredtime'] ? ' &middot; ' . e($request['preferredtime']) : '' ?></dd>

                    <dt class="col-sm-4 fw-normal text-secondary">Date submitted</dt>
                    <dd class="col-sm-8"><?= e(fmtDate($request['requestdate'], true)) ?></dd>

                    <dt class="col-sm-12 fw-normal text-secondary mt-3">Problem reported by the customer</dt>
                    <dd class="col-sm-12">
                        <div class="note-box"><?= nl2br(e($request['problem'])) ?></div>
                    </dd>

                    <?php if ($request['adminremark']): ?>
                        <dt class="col-sm-12 fw-normal text-secondary mt-3">Administrator remark</dt>
                        <dd class="col-sm-12 mb-0"><?= nl2br(e($request['adminremark'])) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <!-- ---------------------- Repair record ----------------------- -->
        <div class="card">
            <div class="card-header">Repair record</div>
            <div class="card-body">
                <?php if (!$request['recordid']): ?>
                    <p class="text-secondary mb-0">
                        <i class="bi bi-hourglass-split"></i>
                        The assigned technician has not yet recorded the work performed.
                    </p>
                <?php else: ?>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 fw-normal text-secondary">Work performed</dt>
                        <dd class="col-sm-8"><?= nl2br(e($request['workdone'])) ?></dd>

                        <dt class="col-sm-4 fw-normal text-secondary">Parts used</dt>
                        <dd class="col-sm-8"><?= e($request['partsused'] ?: '—') ?></dd>

                        <dt class="col-sm-4 fw-normal text-secondary">Service charge</dt>
                        <dd class="col-sm-8 fw-semibold text-success fs-5"><?= e(fmtMoney($request['servicecharge'])) ?></dd>

                        <dt class="col-sm-4 fw-normal text-secondary">Technician remark</dt>
                        <dd class="col-sm-8"><?= e($request['techremark'] ?: '—') ?></dd>

                        <dt class="col-sm-4 fw-normal text-secondary">Completed on</dt>
                        <dd class="col-sm-8 mb-0"><?= (int) $request['status'] === STATUS_COMPLETED ? e(fmtDate($request['completiondate'], true)) : 'Not yet completed' ?></dd>
                    </dl>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- --------------------- Customer + actions ---------------------- -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">Customer</div>
            <div class="card-body">
                <h2 class="h6 mb-1"><?= e($request['fullname']) ?></h2>
                <ul class="list-unstyled small mb-0">
                    <li><i class="bi bi-envelope text-secondary me-2"></i><?= e($request['useremail']) ?></li>
                    <li><i class="bi bi-telephone text-secondary me-2"></i><?= e($request['usermobile']) ?></li>
                    <li><i class="bi bi-geo-alt text-secondary me-2"></i><?= e($request['useraddress'] ?: '—') ?></li>
                </ul>
                <a class="btn btn-sm btn-outline-secondary mt-3 no-print"
                   href="<?= url('admin/customer-view.php?id=' . (int) $request['userid']) ?>">
                    View customer record
                </a>
            </div>
        </div>

        <!-- Assignment -->
        <div class="card mb-3 no-print">
            <div class="card-header">
                <?= $request['assignmentid'] ? 'Reassign technician' : 'Assign a technician' ?>
            </div>
            <div class="card-body">
                <?php if ($request['assignmentid']): ?>
                    <div class="alert alert-info small">
                        Currently assigned to <strong><?= e($request['techname']) ?></strong>
                        on <?= e(fmtDate($request['assigndate'], true)) ?>.
                        <?php if ($request['assignremark']): ?>
                            <br>Remark: <?= e($request['assignremark']) ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ((int) $request['status'] === STATUS_COMPLETED): ?>
                    <p class="text-secondary small mb-0">This service is complete and can no longer be reassigned.</p>
                <?php elseif (!$technicians): ?>
                    <p class="text-secondary small mb-0">
                        No technicians are registered.
                        <a href="<?= url('admin/technicians.php') ?>">Add a technician</a> first.
                    </p>
                <?php else: ?>
                    <form method="post" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="assign">
                        <div class="mb-3">
                            <label class="form-label required" for="technicianid">Technician</label>
                            <select class="form-select" id="technicianid" name="technicianid" required>
                                <option value="">— Select a technician —</option>
                                <?php foreach ($technicians as $t): ?>
                                    <option value="<?= (int) $t['id'] ?>"
                                        <?= (int) $t['id'] === (int) ($request['technicianid'] ?? 0) ? ' selected' : '' ?>
                                        <?= (int) $t['status'] === 0 ? ' disabled' : '' ?>>
                                        <?= e($t['techname']) ?>
                                        — <?= (int) $t['openjobs'] ?> open, <?= (int) $t['completedjobs'] ?> completed
                                        <?= (int) $t['status'] === 0 ? ' (disabled)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
                                The number of jobs already held by each technician is shown so that
                                work can be distributed evenly.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="assignremark">Instruction to the technician</label>
                            <textarea class="form-control" id="assignremark" name="assignremark" rows="2"
                                      maxlength="255"><?= e($request['assignremark'] ?? '') ?></textarea>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">
                            <i class="bi bi-person-check"></i>
                            <?= $request['assignmentid'] ? 'Reassign' : 'Assign technician' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Status control -->
        <div class="card no-print">
            <div class="card-header">Change status</div>
            <div class="card-body">
                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="status">
                    <div class="mb-3">
                        <label class="form-label required" for="status">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <?php foreach (STATUS_LABELS as $code => $label): ?>
                                <option value="<?= $code ?>"<?= (int) $request['status'] === $code ? ' selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="adminremark">Remark (visible to the customer)</label>
                        <textarea class="form-control" id="adminremark" name="adminremark" rows="2"
                                  maxlength="255"><?= e($request['adminremark'] ?? '') ?></textarea>
                    </div>
                    <button class="btn btn-outline-primary w-100" type="submit"
                            data-confirm="Change the status of this service request?">
                        <i class="bi bi-arrow-repeat"></i> Update status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/_request-documents.php'; ?>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
