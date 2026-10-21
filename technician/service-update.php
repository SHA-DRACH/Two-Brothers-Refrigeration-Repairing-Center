<?php
/**
 * Technician: record the repair activity, the parts used and the service
 * charge for one assigned request, and move it through the remaining
 * stages of its life cycle.
 *
 * Authorisation: a technician may only open a request that has been
 * assigned to that same technician.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('technician');

$techId    = currentUserId();
$requestId = getInt('id');
$request   = $requestId > 0 ? requestDetail($requestId) : null;

if ($request === null) {
    flashError('That service request could not be found.');
    redirect('technician/assigned.php');
}

if ((int) ($request['technicianid'] ?? 0) !== $techId) {
    logActivity('technician', $techId, 'access_denied', 'Attempted to open request #' . $requestId);
    flashError('That service request is not assigned to you.');
    redirect('technician/assigned.php');
}

$pageTitle  = 'Service ' . $request['servicenumber'];
$activeMenu = 'assigned';

$errors = [];
$form   = [
    'workdone'      => (string) ($request['workdone'] ?? ''),
    'partsused'     => (string) ($request['partsused'] ?? ''),
    'servicecharge' => $request['servicecharge'] !== null ? (string) $request['servicecharge'] : '',
    'techremark'    => (string) ($request['techremark'] ?? ''),
];

if (isPost()) {
    requireCsrf();
    $action = post('action');

    /* -------- Begin work: assigned -> in progress ----------------- */
    if ($action === 'start') {
        if ((int) $request['status'] === STATUS_ASSIGNED) {
            q('UPDATE tblrequest SET status = ? WHERE id = ?', [STATUS_IN_PROGRESS, $requestId]);
            logActivity('technician', $techId, 'start_service', (string) $request['servicenumber']);
            flashSuccess('This service is now marked as in progress.');
        }
        redirect('technician/service-update.php?id=' . $requestId);
    }

    /* -------- Save the repair record, optionally completing -------- */
    if ($action === 'save' || $action === 'complete') {

        if ((int) $request['status'] === STATUS_COMPLETED) {
            flashError('This service has already been completed and can no longer be edited.');
            redirect('technician/service-update.php?id=' . $requestId);
        }
        if ((int) $request['status'] === STATUS_CANCELLED) {
            flashError('This service request has been cancelled.');
            redirect('technician/service-update.php?id=' . $requestId);
        }

        foreach (array_keys($form) as $k) { $form[$k] = post($k); }

        if (mb_strlen($form['workdone']) < 10) {
            $errors[] = 'Please describe the work performed in at least 10 characters.';
        }
        if ($form['servicecharge'] === '' || !is_numeric($form['servicecharge'])) {
            $errors[] = 'Please enter the service charge as a number (enter 0 if no charge applies).';
        } elseif ((float) $form['servicecharge'] < 0) {
            $errors[] = 'The service charge cannot be negative.';
        } elseif ((float) $form['servicecharge'] > 99999999.99) {
            $errors[] = 'The service charge entered is too large.';
        }

        if (!$errors) {
            $charge = round((float) $form['servicecharge'], 2);
            $pdo    = db();
            $pdo->beginTransaction();

            try {
                if ($request['recordid']) {
                    q('UPDATE tblservicerecord
                          SET workdone = ?, partsused = ?, servicecharge = ?, techremark = ?, technicianid = ?
                        WHERE requestid = ?',
                      [$form['workdone'], $form['partsused'], $charge, $form['techremark'], $techId, $requestId]);
                } else {
                    q('INSERT INTO tblservicerecord (requestid, technicianid, workdone, partsused, servicecharge, techremark)
                       VALUES (?, ?, ?, ?, ?, ?)',
                      [$requestId, $techId, $form['workdone'], $form['partsused'], $charge, $form['techremark']]);
                }

                if ($action === 'complete') {
                    q('UPDATE tblservicerecord SET completiondate = NOW() WHERE requestid = ?', [$requestId]);
                    q('UPDATE tblrequest SET status = ? WHERE id = ?', [STATUS_COMPLETED, $requestId]);
                } elseif ((int) $request['status'] === STATUS_ASSIGNED) {
                    q('UPDATE tblrequest SET status = ? WHERE id = ?', [STATUS_IN_PROGRESS, $requestId]);
                }

                $pdo->commit();

                logActivity('technician', $techId,
                            $action === 'complete' ? 'complete_service' : 'save_service_record',
                            $request['servicenumber'] . ' — charge ' . $charge);

                flashSuccess($action === 'complete'
                    ? 'Service ' . $request['servicenumber'] . ' has been completed and recorded.'
                    : 'Your progress on ' . $request['servicenumber'] . ' has been saved.');

                redirect($action === 'complete'
                    ? 'technician/completed.php'
                    : 'technician/service-update.php?id=' . $requestId);

            } catch (Throwable $ex) {
                $pdo->rollBack();
                $errors[] = 'The record could not be saved. Please try again.';
            }
        }
    }
}

$readonly = in_array((int) $request['status'], [STATUS_COMPLETED, STATUS_CANCELLED], true);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="mb-3 no-print">
    <a class="btn btn-sm btn-outline-secondary" href="<?= url('technician/assigned.php') ?>">
        <i class="bi bi-arrow-left"></i> Back to assigned services
    </a>
    <button class="btn btn-sm btn-outline-primary btn-print"><i class="bi bi-printer"></i> Print job sheet</button>
</div>

<div class="row g-3">
    <!-- ------------------------- Job details ------------------------- -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-mono"><?= e($request['servicenumber']) ?></span>
                <?= statusPill((int) $request['status']) ?>
            </div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 fw-normal text-secondary">Service type</dt>
                    <dd class="col-7"><?= e($request['servicetype'] ?? '—') ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Brand</dt>
                    <dd class="col-7"><?= e($request['brandname'] ?? '—') ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Model / capacity</dt>
                    <dd class="col-7"><?= e($request['acmodel'] ?: '—') ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Customer</dt>
                    <dd class="col-7 fw-medium"><?= e($request['fullname']) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Contact on site</dt>
                    <dd class="col-7"><?= e($request['contactperson']) ?><br><?= e($request['contactnumber']) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Location</dt>
                    <dd class="col-7"><?= e($request['servicelocation']) ?><?= $request['city'] ? ', ' . e($request['city']) : '' ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Preferred</dt>
                    <dd class="col-7"><?= e(fmtDate($request['preferreddate'])) ?>
                        <?= $request['preferredtime'] ? '<br>' . e($request['preferredtime']) : '' ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Requested on</dt>
                    <dd class="col-7"><?= e(fmtDate($request['requestdate'], true)) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Assigned on</dt>
                    <dd class="col-7 mb-0"><?= e(fmtDate($request['assigndate'], true)) ?></dd>
                </dl>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Problem reported by the customer</div>
            <div class="card-body">
                <p class="mb-0"><?= nl2br(e($request['problem'])) ?></p>
            </div>
        </div>

        <?php if ($request['assignremark']): ?>
            <div class="card">
                <div class="card-header">Instruction from the administrator</div>
                <div class="card-body"><p class="mb-0 small"><?= nl2br(e($request['assignremark'])) ?></p></div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ----------------------- Repair record ------------------------ -->
    <div class="col-lg-7">
        <?php if ((int) $request['status'] === STATUS_ASSIGNED): ?>
            <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
                <div>
                    <i class="bi bi-info-circle"></i>
                    This job has not yet been started. Mark it as in progress when you begin work,
                    so the customer and the administrator can see that it is under way.
                </div>
                <form method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="start">
                    <button class="btn btn-sm btn-primary" type="submit">
                        <i class="bi bi-play-circle"></i> Start work
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Repair record</div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <?php if ($readonly): ?>
                    <div class="alert alert-<?= (int) $request['status'] === STATUS_COMPLETED ? 'success' : 'danger' ?>">
                        <i class="bi bi-<?= (int) $request['status'] === STATUS_COMPLETED ? 'check2-circle' : 'x-circle' ?>"></i>
                        <?= (int) $request['status'] === STATUS_COMPLETED
                            ? 'This service was completed on ' . e(fmtDate($request['completiondate'], true))
                              . ' and the record can no longer be edited.'
                            : 'This service request has been cancelled.' ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label required" for="workdone">Work performed</label>
                        <textarea class="form-control" id="workdone" name="workdone" rows="6"
                                  minlength="10" <?= $readonly ? 'readonly' : 'required' ?>
                                  placeholder="Describe the diagnosis carried out and the repair or maintenance performed."><?= e($form['workdone']) ?></textarea>
                        <div class="form-text">
                            This description is retained permanently as part of the customer's service history.
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label" for="partsused">Parts and materials used</label>
                            <input type="text" class="form-control" id="partsused" name="partsused"
                                   value="<?= e($form['partsused']) ?>" maxlength="255" <?= $readonly ? 'readonly' : '' ?>
                                   placeholder="e.g. Capacitor 35µF; 450 g R-410A refrigerant">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label required" for="servicecharge">Service charge (<?= e(CURRENCY) ?>)</label>
                            <input type="number" class="form-control" id="servicecharge" name="servicecharge"
                                   value="<?= e($form['servicecharge']) ?>" step="0.01" min="0" max="99999999.99"
                                   <?= $readonly ? 'readonly' : 'required' ?>>
                            <div class="form-text">Enter 0 if no charge applies.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="techremark">Remark / recommendation</label>
                            <input type="text" class="form-control" id="techremark" name="techremark"
                                   value="<?= e($form['techremark']) ?>" maxlength="255" <?= $readonly ? 'readonly' : '' ?>
                                   placeholder="e.g. Recommend servicing again in six months">
                        </div>
                    </div>

                    <?php if (!$readonly): ?>
                        <hr>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-outline-primary" type="submit" name="action" value="save">
                                <i class="bi bi-save"></i> Save progress
                            </button>
                            <button class="btn btn-success" type="submit" name="action" value="complete"
                                    data-confirm="Mark this service as completed? The record cannot be edited afterwards.">
                                <i class="bi bi-check2-circle"></i> Complete this service
                            </button>
                        </div>
                        <p class="form-text mb-0 mt-2">
                            "Save progress" keeps the job open so you can return to it. "Complete this service"
                            closes the job, records the completion date and makes the record visible to the
                            customer and the administrator.
                        </p>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ($request['recordid']): ?>
                <div class="card-footer small text-secondary">
                    Record first created <?= e(fmtDate($request['completiondate'], true)) ?>
                    &middot; charge on file: <strong><?= e(fmtMoney($request['servicecharge'])) ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/_request-documents.php'; ?>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
