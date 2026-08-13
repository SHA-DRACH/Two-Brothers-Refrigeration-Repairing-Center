<?php
/** Customer: submit a new service request. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('customer');

$pageTitle  = 'New Service Request';
$activeMenu = 'new';

$userId  = currentUserId();
$account = fetchOne('SELECT * FROM tblusers WHERE id = ?', [$userId]);

$brands = fetchAll('SELECT id, brandname FROM tblbrands ORDER BY brandname');
$types  = fetchAll('SELECT id, servicetype, description FROM tblservicetype ORDER BY servicetype');

$errors = [];
$form = [
    'servicetypeid'   => '',
    'brandid'         => '',
    'acmodel'         => '',
    'contactperson'   => $account['fullname'] ?? '',
    'contactnumber'   => $account['mobile'] ?? '',
    'servicelocation' => $account['address'] ?? '',
    'city'            => $account['city'] ?? '',
    'problem'         => '',
    'preferreddate'   => date('Y-m-d'),
    'preferredtime'   => 'Morning (08:00 – 12:00)',
];

const PREFERRED_TIMES = [
    'Morning (08:00 – 12:00)',
    'Afternoon (12:00 – 16:00)',
    'Evening (16:00 – 19:00)',
    'Any time',
];

if (isPost()) {
    requireCsrf();

    foreach (array_keys($form) as $k) { $form[$k] = post($k); }

    if ($form['servicetypeid'] === '' || (int) $form['servicetypeid'] <= 0) {
        $errors[] = 'Please select the type of service required.';
    }
    if ($form['brandid'] === '' || (int) $form['brandid'] <= 0) {
        $errors[] = 'Please select the brand of the air conditioner.';
    }
    if (mb_strlen($form['contactperson']) < 3)  { $errors[] = 'Please enter the name of the contact person at the service location.'; }
    if (!isValidMobile($form['contactnumber'])) { $errors[] = 'Please enter a valid contact telephone number.'; }
    if (mb_strlen($form['servicelocation']) < 5){ $errors[] = 'Please enter the service location in sufficient detail for the technician to find it.'; }
    if (mb_strlen($form['problem']) < 15)       { $errors[] = 'Please describe the problem in at least 15 characters.'; }

    if ($form['preferreddate'] === '' || !isValidDate($form['preferreddate'])) {
        $errors[] = 'Please choose a valid preferred date.';
    } elseif ($form['preferreddate'] < date('Y-m-d')) {
        $errors[] = 'The preferred date cannot be in the past.';
    }
    if (!in_array($form['preferredtime'], PREFERRED_TIMES, true)) {
        $errors[] = 'Please choose a valid preferred time.';
    }

    // Confirm the selected brand and service type actually exist.
    if (!$errors) {
        if (countRows('SELECT COUNT(*) FROM tblbrands WHERE id = ?', [(int) $form['brandid']]) === 0) {
            $errors[] = 'The brand selected is no longer available. Please choose another.';
        }
        if (countRows('SELECT COUNT(*) FROM tblservicetype WHERE id = ?', [(int) $form['servicetypeid']]) === 0) {
            $errors[] = 'The service type selected is no longer available. Please choose another.';
        }
    }

    if (!$errors) {
        $serviceNumber = generateServiceNumber();

        q('INSERT INTO tblrequest
             (servicenumber, userid, brandid, servicetypeid, acmodel, contactperson, contactnumber,
              servicelocation, city, problem, preferreddate, preferredtime, status)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
          [
              $serviceNumber, $userId, (int) $form['brandid'], (int) $form['servicetypeid'],
              $form['acmodel'], $form['contactperson'], $form['contactnumber'],
              $form['servicelocation'], $form['city'], $form['problem'],
              $form['preferreddate'], $form['preferredtime'], STATUS_NEW,
          ]);

        $newId = (int) db()->lastInsertId();
        logActivity('customer', $userId, 'submit_request', $serviceNumber);

        flashSuccess('Your service request has been submitted. The service number is ' . $serviceNumber
                   . '. Please quote it in any enquiry.');
        redirect('customer/request-view.php?id=' . $newId);
    }
}

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Service request details</div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>

                    <h2 class="h6 text-secondary text-uppercase small mb-3">Equipment</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required" for="servicetypeid">Type of service required</label>
                            <select class="form-select" id="servicetypeid" name="servicetypeid" required>
                                <option value="">— Select a service type —</option>
                                <?php foreach ($types as $t): ?>
                                    <option value="<?= (int) $t['id'] ?>"
                                        <?= (int) $form['servicetypeid'] === (int) $t['id'] ? ' selected' : '' ?>>
                                        <?= e($t['servicetype']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="brandid">Air conditioner brand</label>
                            <select class="form-select" id="brandid" name="brandid" required>
                                <option value="">— Select a brand —</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?= (int) $b['id'] ?>"
                                        <?= (int) $form['brandid'] === (int) $b['id'] ? ' selected' : '' ?>>
                                        <?= e($b['brandname']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Choose "Other" if your brand is not listed.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="acmodel">Model / capacity</label>
                            <input type="text" class="form-control" id="acmodel" name="acmodel"
                                   value="<?= e($form['acmodel']) ?>" maxlength="100"
                                   placeholder="e.g. 1.5 HP split unit, model S12BPX">
                        </div>
                    </div>

                    <h2 class="h6 text-secondary text-uppercase small mb-3">Service location and contact</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required" for="contactperson">Contact person on site</label>
                            <input type="text" class="form-control" id="contactperson" name="contactperson"
                                   value="<?= e($form['contactperson']) ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="contactnumber">Contact telephone number</label>
                            <input type="text" class="form-control" id="contactnumber" name="contactnumber"
                                   value="<?= e($form['contactnumber']) ?>" maxlength="20" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label required" for="servicelocation">Service location</label>
                            <input type="text" class="form-control" id="servicelocation" name="servicelocation"
                                   value="<?= e($form['servicelocation']) ?>" maxlength="255" required
                                   placeholder="Street, community, building and any landmark">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="city">City / Town</label>
                            <input type="text" class="form-control" id="city" name="city"
                                   value="<?= e($form['city']) ?>" maxlength="80">
                        </div>
                    </div>

                    <h2 class="h6 text-secondary text-uppercase small mb-3">The problem</h2>
                    <div class="mb-4">
                        <label class="form-label required" for="problem">Description of the problem</label>
                        <textarea class="form-control" id="problem" name="problem" rows="5" minlength="15" required
                                  placeholder="Describe what the unit is doing or failing to do, when the problem started, and any unusual sounds, smells or leaks."><?= e($form['problem']) ?></textarea>
                        <div class="form-text">
                            The more detail you give, the better the technician can prepare before arriving.
                        </div>
                    </div>

                    <h2 class="h6 text-secondary text-uppercase small mb-3">Preferred appointment</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required" for="preferreddate">Preferred date</label>
                            <input type="date" class="form-control" id="preferreddate" name="preferreddate"
                                   value="<?= e($form['preferreddate']) ?>" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="preferredtime">Preferred time</label>
                            <select class="form-select" id="preferredtime" name="preferredtime" required>
                                <?php foreach (PREFERRED_TIMES as $slot): ?>
                                    <option value="<?= e($slot) ?>"<?= $form['preferredtime'] === $slot ? ' selected' : '' ?>>
                                        <?= e($slot) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert-secondary small">
                        <i class="bi bi-info-circle"></i>
                        The preferred date and time are a request, not a confirmed appointment. The centre will
                        assign a technician and the status of your request will change once this has been done.
                    </div>

                    <button class="btn btn-primary btn-lg" type="submit">
                        <i class="bi bi-send"></i> Submit service request
                    </button>
                    <a class="btn btn-outline-secondary btn-lg" href="<?= url('customer/index.php') ?>">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Your details on file</div>
            <div class="card-body">
                <ul class="list-unstyled small mb-3">
                    <li><i class="bi bi-person text-secondary"></i> <?= e($account['fullname']) ?></li>
                    <li><i class="bi bi-envelope text-secondary"></i> <?= e($account['email']) ?></li>
                    <li><i class="bi bi-telephone text-secondary"></i> <?= e($account['mobile']) ?></li>
                    <li><i class="bi bi-geo-alt text-secondary"></i> <?= e($account['address'] ?: '—') ?></li>
                </ul>
                <p class="small text-secondary mb-2">
                    These details have been used to pre-fill the form. Change them on the form if the
                    service is required at a different location or for a different contact person.
                </p>
                <a class="btn btn-sm btn-outline-secondary" href="<?= url('customer/profile.php') ?>">
                    Update my profile
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Services offered</div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($types as $t): ?>
                    <li class="list-group-item">
                        <strong><?= e($t['servicetype']) ?></strong><br>
                        <span class="text-secondary"><?= e($t['description']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
