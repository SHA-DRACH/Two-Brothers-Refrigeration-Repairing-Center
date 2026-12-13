<?php
/**
 * Public request tracking by service number.
 * Only non-identifying progress information is disclosed: the customer's
 * personal details are never shown here, since no authentication has
 * taken place. The full record is available in the customer panel.
 */
require_once __DIR__ . '/includes/functions.php';

$pageTitle     = 'Track Request';
$serviceNumber = get('servicenumber');
$request       = null;
$notFound      = false;

if ($serviceNumber !== '') {
    $request = fetchOne(
        'SELECT r.servicenumber, r.status, r.requestdate, r.updationdate, r.problem,
                b.brandname, s.servicetype,
                a.assigndate, t.techname,
                sr.completiondate, sr.servicecharge
           FROM tblrequest r
           LEFT JOIN tblbrands b        ON b.id = r.brandid
           LEFT JOIN tblservicetype s   ON s.id = r.servicetypeid
           LEFT JOIN tblassignment a    ON a.requestid = r.id
           LEFT JOIN tbltechnician t    ON t.id = a.technicianid
           LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
          WHERE r.servicenumber = ?',
        [$serviceNumber]
    );
    $notFound = ($request === null);
}

$hasHero = true;
$activeNav = 'track';
include __DIR__ . '/includes/public-header.php';

$headerTitle    = 'Track a Service Request';
$headerSubtitle = 'Enter the service number issued when the request was submitted.';
$headerIcon     = 'search';
$headerCrumb    = 'Track Request';
include __DIR__ . '/includes/page-header.php';
?>

<div class="container page-body pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="get" class="card p-3 p-md-4 mb-4 flex-row flex-wrap gap-2" data-aos="fade-up">
                <div class="flex-grow-1">
                    <label class="visually-hidden" for="servicenumber">Service number</label>
                    <input id="servicenumber" type="text" class="form-control form-control-lg text-mono" name="servicenumber"
                           value="<?= e($serviceNumber) ?>" placeholder="TB-<?= date('Y') ?>-000000" required>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-search"></i> Track</button>
                </div>
            </form>

            <?php if ($notFound): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    No service request was found with the number <strong class="text-mono"><?= e($serviceNumber) ?></strong>.
                    Please check the number and try again.
                </div>
            <?php endif; ?>

            <?php if ($request): ?>
                <?php $status = (int) $request['status']; ?>
                <div class="card" data-aos="fade-up">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="text-mono"><?= e($request['servicenumber']) ?></span>
                        <?= statusPill($status) ?>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-4">
                            <dt class="col-sm-4 fw-normal text-secondary">Service type</dt>
                            <dd class="col-sm-8"><?= e($request['servicetype'] ?? '—') ?></dd>

                            <dt class="col-sm-4 fw-normal text-secondary">Brand</dt>
                            <dd class="col-sm-8"><?= e($request['brandname'] ?? '—') ?></dd>

                            <dt class="col-sm-4 fw-normal text-secondary">Date submitted</dt>
                            <dd class="col-sm-8"><?= e(fmtDate($request['requestdate'], true)) ?></dd>

                            <?php if ($status === STATUS_COMPLETED && $request['servicecharge'] !== null): ?>
                                <dt class="col-sm-4 fw-normal text-secondary">Service charge</dt>
                                <dd class="col-sm-8 fw-semibold"><?= e(fmtMoney($request['servicecharge'])) ?></dd>
                            <?php endif; ?>
                        </dl>

                        <?php $stage = match ($status) { STATUS_NEW => 1, STATUS_ASSIGNED => 2, STATUS_IN_PROGRESS => 3, STATUS_COMPLETED => 4, default => 0 }; ?>
                        <?php if ($status !== STATUS_CANCELLED): ?>
                        <div class="progress-steps mb-4">
                            <?php foreach ([['inbox', 'Received'], ['person-check', 'Assigned'], ['gear-wide-connected', 'In progress'], ['check2-circle', 'Completed']] as $i => [$ic, $lb]): ?>
                                <div class="ps<?= $i < $stage ? ' done' : '' ?>"><span class="dot"><i class="bi bi-<?= $ic ?>"></i></span><?= $lb ?></div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <h2 class="h6 mb-3">Timeline</h2>
                        <ul class="timeline">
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
                                <strong>Repair in progress</strong>
                                <div class="small text-secondary">
                                    <?= in_array($status, [STATUS_IN_PROGRESS, STATUS_COMPLETED], true)
                                        ? 'Work has commenced' : 'Not yet started' ?>
                                </div>
                            </li>
                            <li class="<?= $status === STATUS_COMPLETED ? '' : 'muted' ?>">
                                <strong>Service completed</strong>
                                <div class="small text-secondary">
                                    <?= $status === STATUS_COMPLETED && $request['completiondate']
                                        ? e(fmtDate($request['completiondate'], true)) : 'Not yet completed' ?>
                                </div>
                            </li>
                        </ul>

                        <?php if ($status === STATUS_CANCELLED): ?>
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-x-circle"></i> This service request has been cancelled.
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer small text-secondary">
                        <i class="bi bi-shield-lock"></i>
                        Customer contact details and the full repair record are visible only after signing in.
                        <a href="<?= url('auth/login.php') ?>">Sign in</a> to view the complete record.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/public-footer.php'; ?>
