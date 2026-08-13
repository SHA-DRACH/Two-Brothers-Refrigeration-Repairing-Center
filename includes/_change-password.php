<?php
/**
 * Shared "change password" screen used by all three panels.
 * The including page must define $role and $table beforehand.
 */

require_once __DIR__ . '/functions.php';
requireRole($role);

$pageTitle  = 'Change Password';
$activeMenu = 'password';
$errors     = [];

if (isPost()) {
    requireCsrf();

    $current = (string) ($_POST['currentpassword'] ?? '');
    $new     = (string) ($_POST['newpassword'] ?? '');
    $confirm = (string) ($_POST['confirmpassword'] ?? '');

    if ($current === '') {
        $errors[] = 'Please enter your current password.';
    } elseif (!verifyCurrentPassword($table, currentUserId(), $current)) {
        $errors[] = 'The current password you entered is incorrect.';
        logActivity($role, currentUserId(), 'password_change_failed', 'Incorrect current password');
    }

    if (($problem = passwordProblem($new)) !== null) { $errors[] = $problem; }
    if ($new !== $confirm)  { $errors[] = 'The two new passwords you entered do not match.'; }
    if ($new === $current && $new !== '') { $errors[] = 'The new password must be different from the current one.'; }

    if (!$errors) {
        q("UPDATE `$table` SET password = ? WHERE id = ?",
          [password_hash($new, PASSWORD_DEFAULT), currentUserId()]);

        logActivity($role, currentUserId(), 'password_changed', 'Password changed successfully');
        flashSuccess('Your password has been changed. Please use it the next time you sign in.');
        redirect($role . '/change-password.php');
    }
}

include __DIR__ . '/panel-header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Change your password</div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label required" for="currentpassword">Current password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="currentpassword"
                                   name="currentpassword" autocomplete="current-password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button"
                                    data-target="#currentpassword" tabindex="-1"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label required" for="newpassword">New password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="newpassword" name="newpassword"
                                   minlength="8" autocomplete="new-password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button"
                                    data-target="#newpassword" tabindex="-1"><i class="bi bi-eye"></i></button>
                        </div>
                        <div class="form-text">At least 8 characters, including a letter and a number.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label required" for="confirmpassword">Confirm new password</label>
                        <input type="password" class="form-control" id="confirmpassword"
                               name="confirmpassword" autocomplete="new-password" required>
                        <div class="form-text" id="passwordMatchNote"></div>
                    </div>

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-shield-check"></i> Change password
                    </button>
                    <a class="btn btn-outline-secondary" href="<?= url($role . '/profile.php') ?>">Cancel</a>
                </form>
            </div>
        </div>

        <div class="alert alert-secondary small mt-3 mb-0">
            <i class="bi bi-info-circle"></i>
            If you forget your password, use the
            <a href="<?= url('auth/forgot-password.php?role=' . $role) ?>">password recovery</a> page,
            where your identity is confirmed with the security answer recorded on your account.
        </div>
    </div>
</div>

<?php include __DIR__ . '/panel-footer.php'; ?>
