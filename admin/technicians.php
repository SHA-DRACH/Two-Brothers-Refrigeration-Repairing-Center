<?php
/** Administrator: manage technician records and accounts. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Technicians';
$activeMenu = 'technicians';

$editId = getInt('edit');
$errors = [];
$form   = ['techname' => '', 'email' => '', 'mobile' => '', 'specialization' => '', 'address' => ''];

if ($editId > 0) {
    $existing = fetchOne('SELECT * FROM tbltechnician WHERE id = ?', [$editId]);
    if ($existing === null) {
        flashError('That technician record could not be found.');
        redirect('admin/technicians.php');
    }
    foreach (array_keys($form) as $k) { $form[$k] = (string) $existing[$k]; }
}

if (isPost()) {
    requireCsrf();
    $action = post('action');

    /* ---------------- Create or update ---------------------------- */
    if ($action === 'save') {
        $id = postInt('id');
        foreach (array_keys($form) as $k) { $form[$k] = post($k); }
        $password = (string) ($_POST['password'] ?? '');
        $security = trim(post('securityans'));

        if (mb_strlen($form['techname']) < 3) { $errors[] = 'Please enter the technician\'s full name.'; }
        if (!isValidEmail($form['email']))    { $errors[] = 'Please enter a valid e-mail address.'; }
        if (!isValidMobile($form['mobile']))  { $errors[] = 'Please enter a valid telephone number.'; }

        if (!$errors) {
            $taken = countRows('SELECT COUNT(*) FROM tbltechnician WHERE email = ? AND id <> ?',
                               [$form['email'], $id]);
            if ($taken > 0) { $errors[] = 'Another technician is already registered with that e-mail address.'; }
        }

        if ($id === 0) {
            if (($problem = passwordProblem($password)) !== null) { $errors[] = $problem; }
            if ($security === '') { $errors[] = 'Please supply a security answer so the technician can recover the password.'; }
        } elseif ($password !== '' && ($problem = passwordProblem($password)) !== null) {
            $errors[] = $problem;
        }

        if (!$errors) {
            if ($id === 0) {
                q('INSERT INTO tbltechnician (techname, email, mobile, specialization, address, password, securityans)
                   VALUES (?, ?, ?, ?, ?, ?, ?)',
                  [$form['techname'], $form['email'], $form['mobile'], $form['specialization'], $form['address'],
                   password_hash($password, PASSWORD_DEFAULT),
                   password_hash(mb_strtolower($security), PASSWORD_DEFAULT)]);
                logActivity('admin', currentUserId(), 'add_technician', $form['techname']);
                flashSuccess('Technician ' . $form['techname'] . ' has been added.');
            } else {
                q('UPDATE tbltechnician SET techname = ?, email = ?, mobile = ?, specialization = ?, address = ?
                    WHERE id = ?',
                  [$form['techname'], $form['email'], $form['mobile'], $form['specialization'], $form['address'], $id]);

                if ($password !== '') {
                    q('UPDATE tbltechnician SET password = ? WHERE id = ?',
                      [password_hash($password, PASSWORD_DEFAULT), $id]);
                }
                if ($security !== '') {
                    q('UPDATE tbltechnician SET securityans = ? WHERE id = ?',
                      [password_hash(mb_strtolower($security), PASSWORD_DEFAULT), $id]);
                }
                logActivity('admin', currentUserId(), 'update_technician', $form['techname']);
                flashSuccess('The record for ' . $form['techname'] . ' has been updated.');
            }
            redirect('admin/technicians.php');
        }
    }

    /* ---------------- Enable / disable ---------------------------- */
    if ($action === 'toggle') {
        $id  = postInt('id');
        $row = fetchOne('SELECT techname, status FROM tbltechnician WHERE id = ?', [$id]);
        if ($row !== null) {
            $new = (int) $row['status'] === 1 ? 0 : 1;
            q('UPDATE tbltechnician SET status = ? WHERE id = ?', [$new, $id]);
            logActivity('admin', currentUserId(), 'toggle_technician',
                        $row['techname'] . ' -> ' . ($new ? 'active' : 'disabled'));
            flashSuccess('The account for ' . $row['techname'] . ' is now '
                       . ($new ? 'active' : 'disabled') . '.');
        }
        redirect('admin/technicians.php');
    }

    /* ---------------- Delete -------------------------------------- */
    if ($action === 'delete') {
        $id   = postInt('id');
        $row  = fetchOne('SELECT techname FROM tbltechnician WHERE id = ?', [$id]);
        $jobs = countRows('SELECT COUNT(*) FROM tblassignment WHERE technicianid = ?', [$id]);

        if ($row === null) {
            flashError('That technician record could not be found.');
        } elseif ($jobs > 0) {
            flashError('This technician has ' . $jobs . ' service assignment(s) on record and cannot be '
                     . 'deleted without destroying the service history. Disable the account instead.');
        } else {
            q('DELETE FROM tbltechnician WHERE id = ?', [$id]);
            logActivity('admin', currentUserId(), 'delete_technician', (string) $row['techname']);
            flashSuccess('Technician ' . $row['techname'] . ' has been deleted.');
        }
        redirect('admin/technicians.php');
    }
}

$technicians = techniciansWithWorkload();

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <?= $editId > 0 ? 'Edit technician' : 'Add a technician' ?>
            </div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= (int) $editId ?>">

                    <div class="mb-3">
                        <label class="form-label required" for="techname">Full name</label>
                        <input type="text" class="form-control" id="techname" name="techname"
                               value="<?= e($form['techname']) ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="email">E-mail address (used to sign in)</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($form['email']) ?>" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="mobile">Telephone number</label>
                        <input type="text" class="form-control" id="mobile" name="mobile"
                               value="<?= e($form['mobile']) ?>" maxlength="20" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="specialization">Specialisation</label>
                        <input type="text" class="form-control" id="specialization" name="specialization"
                               value="<?= e($form['specialization']) ?>" maxlength="150"
                               placeholder="e.g. Split units; compressor repair">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address"
                               value="<?= e($form['address']) ?>" maxlength="255">
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label<?= $editId > 0 ? '' : ' required' ?>" for="password">
                            <?= $editId > 0 ? 'New password (leave blank to keep the current one)' : 'Password' ?>
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password"
                                   minlength="8" autocomplete="new-password" <?= $editId > 0 ? '' : 'required' ?>>
                            <button class="btn btn-outline-secondary toggle-password" type="button"
                                    data-target="#password" tabindex="-1"><i class="bi bi-eye"></i></button>
                        </div>
                        <div class="form-text">At least 8 characters, including a letter and a number.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label<?= $editId > 0 ? '' : ' required' ?>" for="securityans">
                            Security answer — home town
                            <?= $editId > 0 ? ' (leave blank to keep the current one)' : '' ?>
                        </label>
                        <input type="text" class="form-control" id="securityans" name="securityans"
                               maxlength="100" <?= $editId > 0 ? '' : 'required' ?>>
                        <div class="form-text">Required for password recovery. Stored hashed.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check2"></i> <?= $editId > 0 ? 'Save changes' : 'Add technician' ?>
                        </button>
                        <?php if ($editId > 0): ?>
                            <a class="btn btn-outline-secondary" href="<?= url('admin/technicians.php') ?>">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><?= count($technicians) ?> technician<?= count($technicians) === 1 ? '' : 's' ?></span>
                <button class="btn btn-sm btn-outline-primary btn-print no-print"><i class="bi bi-printer"></i> Print</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Technician</th><th>Contact</th><th>Workload</th><th>Status</th><th class="no-print"></th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$technicians): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-5">
                            No technicians have been registered. Use the form to add the first one.
                        </td></tr>
                    <?php endif; ?>
                    <?php foreach ($technicians as $t): ?>
                        <tr>
                            <td>
                                <div class="fw-medium"><?= e($t['techname']) ?></div>
                                <div class="small text-secondary"><?= e($t['specialization'] ?: '—') ?></div>
                            </td>
                            <td class="small">
                                <?= e($t['email']) ?><br>
                                <span class="text-secondary"><?= e($t['mobile']) ?></span>
                            </td>
                            <td>
                                <span class="badge text-bg-primary"><?= (int) $t['openjobs'] ?> open</span>
                                <span class="badge text-bg-success"><?= (int) $t['completedjobs'] ?> done</span>
                            </td>
                            <td>
                                <?php if ((int) $t['status'] === 1): ?>
                                    <span class="badge text-bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end no-print" style="white-space:nowrap">
                                <a class="btn btn-sm btn-outline-secondary"
                                   href="<?= url('admin/technicians.php?edit=' . (int) $t['id']) ?>" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                    <button class="btn btn-sm btn-outline-warning" type="submit"
                                            title="<?= (int) $t['status'] === 1 ? 'Disable' : 'Enable' ?>"
                                            data-confirm="<?= (int) $t['status'] === 1
                                                ? 'Disable this technician account? They will not be able to sign in or receive new assignments.'
                                                : 'Re-enable this technician account?' ?>">
                                        <i class="bi bi-<?= (int) $t['status'] === 1 ? 'pause' : 'play' ?>"></i>
                                    </button>
                                </form>
                                <form method="post" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete"
                                            data-confirm="Permanently delete this technician? This is only possible when no service assignments exist.">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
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
