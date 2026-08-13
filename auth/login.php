<?php
/**
 * Unified sign-in page for all three roles.
 * The role determines which table is consulted; in every case the
 * submitted password is checked with password_verify() against a stored
 * hash, and no password is ever compared in plain text.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

$pageTitle = 'Sign In';

if (isLoggedIn()) {
    redirect(dashboardFor((string) currentRole()));
}

/** Role -> [table, identifier column, display name column] */
const LOGIN_MAP = [
    'customer'   => ['tblusers',      'email', 'fullname'],
    'technician' => ['tbltechnician', 'email', 'techname'],
    'admin'      => ['tbladmin',      'email', 'adminname'],
];

$role   = get('role', 'customer');
$errors = [];
$email  = '';

if (isPost()) {
    requireCsrf();

    $role     = post('role', 'customer');
    $email    = post('email');
    $password = (string) ($_POST['password'] ?? '');

    if (!array_key_exists($role, LOGIN_MAP)) {
        $errors[] = 'Please select a valid account type.';
    } elseif ($email === '' || $password === '') {
        $errors[] = 'Please enter both your e-mail address and your password.';
    } else {
        [$table, $identifier] = LOGIN_MAP[$role];

        // The administrator may sign in with either the username or the e-mail.
        $sql = $role === 'admin'
            ? "SELECT * FROM `$table` WHERE email = ? OR username = ? LIMIT 1"
            : "SELECT * FROM `$table` WHERE `$identifier` = ? LIMIT 1";

        $params = $role === 'admin' ? [$email, $email] : [$email];
        $user   = fetchOne($sql, $params);

        if ($user === null || !password_verify($password, (string) $user['password'])) {
            // A deliberately identical message for both cases, so that the
            // form cannot be used to discover which accounts exist.
            $errors[] = 'The e-mail address or password you entered is incorrect.';
            logActivity($role, null, 'login_failed', 'Attempt for: ' . mb_substr($email, 0, 120));
        } elseif (array_key_exists('status', $user) && (int) $user['status'] === 0) {
            $errors[] = 'This account has been disabled. Please contact the administrator.';
        } else {
            // Transparently upgrade the stored hash if PHP's default cost has changed.
            if (password_needs_rehash((string) $user['password'], PASSWORD_DEFAULT)) {
                q("UPDATE `$table` SET password = ? WHERE id = ?",
                  [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }

            loginUser($role, $user);
            flashSuccess('Welcome back, ' . currentUserName() . '.');

            $intended = $_SESSION['intended'] ?? '';
            unset($_SESSION['intended']);
            if ($intended !== '' && str_contains($intended, '/' . $role . '/')) {
                header('Location: ' . $intended);
                exit;
            }
            redirect(dashboardFor($role));
        }
    }
}

if (!array_key_exists($role, LOGIN_MAP)) {
    $role = 'customer';
}

include dirname(__DIR__) . '/includes/public-header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-snow2 display-6 text-primary"></i>
                    <h1 class="h4 mt-2 mb-1">Sign in to <?= e(APP_SHORTNAME) ?></h1>
                    <p class="text-secondary small mb-0"><?= e(ORG_NAME) ?></p>
                </div>

                <?= renderFlash() ?>
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <ul class="nav nav-pills nav-fill mb-4 bg-light rounded p-1">
                    <?php foreach (['customer' => 'Customer', 'technician' => 'Technician', 'admin' => 'Administrator'] as $key => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link py-1 small<?= $role === $key ? ' active' : '' ?>"
                               href="<?= url('auth/login.php?role=' . $key) ?>"><?= e($label) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="role" value="<?= e($role) ?>">

                    <div class="mb-3">
                        <label class="form-label required" for="email">
                            <?= $role === 'admin' ? 'E-mail address or username' : 'E-mail address' ?>
                        </label>
                        <input type="<?= $role === 'admin' ? 'text' : 'email' ?>" class="form-control form-control-lg"
                               id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required" for="password">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control form-control-lg" id="password"
                                   name="password" autocomplete="current-password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button"
                                    data-target="#password" tabindex="-1"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </button>
                    </div>

                    <div class="d-flex justify-content-between small">
                        <a href="<?= url('auth/forgot-password.php?role=' . $role) ?>">Forgot your password?</a>
                        <?php if ($role === 'customer'): ?>
                            <a href="<?= url('auth/register.php') ?>">Create an account</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <?php if (APP_DEBUG): ?>
            <div class="alert alert-secondary small mt-3 mb-0">
                <strong>Demonstration credentials</strong> (change them before deployment)<br>
                Administrator: <code>admin@acrms.lr</code> / <code>Admin@123</code><br>
                Technician: <code>j.kollie@acrms.lr</code> / <code>Tech@123</code><br>
                Customer: <code>customer@example.com</code> / <code>User@123</code>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/public-footer.php'; ?>
