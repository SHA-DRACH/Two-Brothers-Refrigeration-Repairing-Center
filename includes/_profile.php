<?php
/**
 * Shared profile view/update screen used by all three panels.
 *
 * The including page must define, before including this file:
 *   $role   -- 'admin' | 'technician' | 'customer'
 *   $table  -- the table holding the account row
 *   $fields -- ordered map of column => [label, type, required, maxlength, help]
 * Columns not listed in $fields are never written.
 */

require_once __DIR__ . '/functions.php';
requireRole($role);

$pageTitle  = 'My Profile';
$activeMenu = 'profile';

$account = fetchOne("SELECT * FROM `$table` WHERE id = ?", [currentUserId()]);
if ($account === null) {
    logoutUser();
    session_start();
    flashError('Your account could not be found. Please sign in again.');
    redirect('auth/login.php');
}

$errors = [];

/*
 * Profile picture. Enabled by the including page with $avatarEnabled = true
 * (currently the administrator's profile); the table needs a `profilepic` column.
 */
$avatarEnabled = ($avatarEnabled ?? false) && array_key_exists('profilepic', $account);

if ($avatarEnabled && isPost() && in_array(post('action'), ['avatar', 'removeavatar'], true)) {
    requireCsrf();
    require_once __DIR__ . '/uploads.php';

    if (post('action') === 'avatar') {
        $result = storeUpload($_FILES['profilepic'] ?? null, AVATAR_DIR, IMAGE_TYPES, AVATAR_MAX_BYTES);
        if (is_string($result)) {
            flashError('Profile picture: ' . $result);
            redirect($role . '/profile.php');
        }
        q("UPDATE `$table` SET profilepic = ? WHERE id = ?", [$result['stored'], currentUserId()]);
        deleteStoredFile(AVATAR_DIR, $account['profilepic']);
        $_SESSION['auth']['avatar'] = $result['stored'];
        logActivity($role, currentUserId(), 'update_avatar', 'Profile picture changed');
        flashSuccess('Your profile picture has been updated.');
    } else {
        q("UPDATE `$table` SET profilepic = NULL WHERE id = ?", [currentUserId()]);
        deleteStoredFile(AVATAR_DIR, $account['profilepic']);
        $_SESSION['auth']['avatar'] = null;
        logActivity($role, currentUserId(), 'remove_avatar', 'Profile picture removed');
        flashSuccess('Your profile picture has been removed.');
    }
    redirect($role . '/profile.php');
}

if (isPost()) {
    requireCsrf();

    $values = [];
    foreach ($fields as $column => [$label, $type, $required]) {
        $values[$column] = post($column);

        if ($required && $values[$column] === '') {
            $errors[] = $label . ' is required.';
        }
        if ($type === 'email' && $values[$column] !== '' && !isValidEmail($values[$column])) {
            $errors[] = 'Please enter a valid e-mail address.';
        }
        if ($type === 'tel' && $values[$column] !== '' && !isValidMobile($values[$column])) {
            $errors[] = 'Please enter a valid telephone number.';
        }
    }

    // The e-mail address is the sign-in identifier and must stay unique.
    if (!$errors && array_key_exists('email', $values)) {
        $taken = countRows("SELECT COUNT(*) FROM `$table` WHERE email = ? AND id <> ?",
                           [$values['email'], currentUserId()]);
        if ($taken > 0) {
            $errors[] = 'That e-mail address is already in use by another account.';
        }
    }

    if (!$errors) {
        $set    = implode(', ', array_map(static fn($c) => "`$c` = ?", array_keys($values)));
        $params = array_values($values);
        $params[] = currentUserId();

        q("UPDATE `$table` SET $set WHERE id = ?", $params);

        // Keep the name and e-mail shown in the navigation bar in step.
        $_SESSION['auth']['name']  = $values['adminname'] ?? $values['techname'] ?? $values['fullname'] ?? currentUserName();
        $_SESSION['auth']['email'] = $values['email'] ?? ($_SESSION['auth']['email'] ?? '');

        logActivity($role, currentUserId(), 'update_profile', 'Profile details updated');
        flashSuccess('Your profile has been updated.');
        redirect($role . '/profile.php');
    }

    $account = array_merge($account, $values);
}

include __DIR__ . '/panel-header.php';
?>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Profile details</div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <div class="row g-3">
                        <?php foreach ($fields as $column => [$label, $type, $required, $maxlength, $help]): ?>
                            <div class="<?= $type === 'textarea' ? 'col-12' : 'col-md-6' ?>">
                                <label class="form-label<?= $required ? ' required' : '' ?>" for="<?= e($column) ?>">
                                    <?= e($label) ?>
                                </label>
                                <?php if ($type === 'textarea'): ?>
                                    <textarea class="form-control" id="<?= e($column) ?>" name="<?= e($column) ?>"
                                              rows="2" maxlength="<?= (int) $maxlength ?>"
                                              <?= $required ? 'required' : '' ?>><?= e($account[$column] ?? '') ?></textarea>
                                <?php else: ?>
                                    <input type="<?= e($type) ?>" class="form-control" id="<?= e($column) ?>"
                                           name="<?= e($column) ?>" value="<?= e($account[$column] ?? '') ?>"
                                           maxlength="<?= (int) $maxlength ?>" <?= $required ? 'required' : '' ?>>
                                <?php endif; ?>
                                <?php if ($help !== ''): ?>
                                    <div class="form-text"><?= e($help) ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="btn btn-primary mt-3" type="submit">
                        <i class="bi bi-check2"></i> Save changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <?php if ($avatarEnabled): require_once __DIR__ . '/uploads.php'; $pic = $account['profilepic'] ?? null; ?>
            <div class="card mb-3" id="profile-picture">
                <div class="card-header"><i class="bi bi-person-bounding-box me-1"></i> Profile picture</div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <?php if ($pic): ?>
                            <img class="avatar xl" id="avatarPreview" src="<?= e(avatarUrl($pic)) ?>" alt="Your profile picture">
                        <?php else: ?>
                            <span class="avatar xl" id="avatarInitials"><?= e($userInitials) ?></span>
                            <img class="avatar xl d-none" id="avatarPreview" src="" alt="Selected profile picture">
                        <?php endif; ?>
                        <div class="small text-secondary">
                            Shown in the sidebar and the top bar. A square photo of your face works best.
                            JPG, PNG or WebP, up to <?= e(fmtBytes(AVATAR_MAX_BYTES)) ?>.
                        </div>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate data-upload-form>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="avatar">
                        <input type="hidden" name="MAX_FILE_SIZE" value="<?= AVATAR_MAX_BYTES ?>">
                        <div class="input-group mb-2">
                            <input type="file" class="form-control" id="profilepic" name="profilepic" required
                                   accept="<?= e(acceptAttr(IMAGE_TYPES)) ?>" aria-label="Choose a profile picture">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-upload"></i> <?= $pic ? 'Change' : 'Upload' ?></button>
                        </div>
                    </form>
                    <?php if ($pic): ?>
                        <form method="post">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="removeavatar">
                            <button class="btn btn-sm btn-outline-secondary text-danger" type="submit"
                                    data-confirm="Remove your profile picture?"><i class="bi bi-trash"></i> Remove picture</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-header">Account</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 fw-normal text-secondary">Role</dt>
                    <dd class="col-7 text-capitalize"><?= e($role) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Account created</dt>
                    <dd class="col-7"><?= e(fmtDate($account['regdate'] ?? $account['creationdate'] ?? null, true)) ?></dd>

                    <dt class="col-5 fw-normal text-secondary">Last updated</dt>
                    <dd class="col-7 mb-0"><?= e(fmtDate($account['updationdate'] ?? null, true)) ?></dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Security</div>
            <div class="card-body">
                <p class="small text-secondary">
                    Your password is stored only as a one-way hash and cannot be read by anyone,
                    including the system administrator.
                </p>
                <a class="btn btn-outline-primary w-100" href="<?= url($role . '/change-password.php') ?>">
                    <i class="bi bi-shield-lock"></i> Change my password
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/panel-footer.php'; ?>
