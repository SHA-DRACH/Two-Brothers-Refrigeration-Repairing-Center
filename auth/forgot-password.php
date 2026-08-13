<?php
/**
 * Password recovery.
 *
 * Because the system sends no electronic mail (see Section 1.6.2 of the
 * report), recovery is performed by challenge: the user must supply the
 * registered e-mail address together with the answer to the security
 * question captured at registration. Both the stored answer and the new
 * password are handled as hashes.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

$pageTitle = 'Recover Password';

if (isLoggedIn()) {
    redirect(dashboardFor((string) currentRole()));
}

const RESET_MAP = [
    'customer'   => 'tblusers',
    'technician' => 'tbltechnician',
    'admin'      => 'tbladmin',
];

$role   = get('role', 'customer');
$errors = [];
$email  = '';

if (isPost()) {
    requireCsrf();

    $role        = post('role', 'customer');
    $email       = post('email');
    $securityans = mb_strtolower(trim(post('securityans')));
    $password    = (string) ($_POST['newpassword'] ?? '');
    $confirm     = (string) ($_POST['confirmpassword'] ?? '');

    if (!array_key_exists($role, RESET_MAP)) {
        $errors[] = 'Please select a valid account type.';
    }
    if (!isValidEmail($email))    { $errors[] = 'Please enter the e-mail address registered on the account.'; }
    if ($securityans === '')      { $errors[] = 'Please answer the security question.'; }
    if (($problem = passwordProblem($password)) !== null) { $errors[] = $problem; }
    if ($password !== $confirm)   { $errors[] = 'The two passwords you entered do not match.'; }

    if (!$errors) {
        $table = RESET_MAP[$role];
        $user  = fetchOne("SELECT id, securityans FROM `$table` WHERE email = ? LIMIT 1", [$email]);

        if ($user === null
            || $user['securityans'] === null
            || !password_verify($securityans, (string) $user['securityans'])) {
            $errors[] = 'The e-mail address and security answer supplied do not match any account.';
            logActivity($role, null, 'reset_failed', 'Attempt for: ' . mb_substr($email, 0, 120));
        } else {
            q("UPDATE `$table` SET password = ? WHERE id = ?",
              [password_hash($password, PASSWORD_DEFAULT), $user['id']]);

            logActivity($role, (int) $user['id'], 'password_reset', 'Password reset by security question');
            flashSuccess('Your password has been reset. You may now sign in with your new password.');
            redirect('auth/login.php?role=' . $role);
        }
    }
}

if (!array_key_exists($role, RESET_MAP)) {
    $role = 'customer';
}

include dirname(__DIR__) . '/includes/public-header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock display-6 text-primary"></i>
                    <h1 class="h4 mt-2 mb-1">Recover your password</h1>
                    <p class="text-secondary small mb-0">
                        Confirm your identity with the security answer you supplied when the account was created.
                    </p>
                </div>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label required" for="role">Account type</label>
                        <select class="form-select" id="role" name="role" required>
                            <?php foreach (['customer' => 'Customer', 'technician' => 'Technician', 'admin' => 'Administrator'] as $k => $v): ?>
                                <option value="<?= e($k) ?>"<?= $role === $k ? ' selected' : '' ?>><?= e($v) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required" for="email">Registered e-mail address</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($email) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required" for="securityans">
                            Security question: what is the name of your home town?
                        </label>
                        <input type="text" class="form-control" id="securityans" name="securityans" required>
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

                    <div class="d-grid mb-3">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="bi bi-arrow-repeat"></i> Reset password
                        </button>
                    </div>

                    <div class="text-center small">
                        <a href="<?= url('auth/login.php?role=' . $role) ?>">Return to sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/public-footer.php'; ?>
