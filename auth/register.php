<?php
/**
 * Customer self-registration.
 * Technician and administrator accounts are created by the administrator
 * and are therefore not obtainable through this page.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

$pageTitle = 'Register';

if (isLoggedIn()) {
    redirect(dashboardFor((string) currentRole()));
}

$errors = [];
$old    = ['fullname' => '', 'email' => '', 'mobile' => '', 'address' => '', 'city' => '', 'securityans' => ''];

if (isPost()) {
    requireCsrf();

    foreach (array_keys($old) as $k) {
        $old[$k] = post($k);
    }
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirmpassword'] ?? '');

    if (mb_strlen($old['fullname']) < 3)   { $errors[] = 'Please enter your full name.'; }
    if (!isValidEmail($old['email']))      { $errors[] = 'Please enter a valid e-mail address.'; }
    if (!isValidMobile($old['mobile']))    { $errors[] = 'Please enter a valid telephone number.'; }
    if ($old['address'] === '')            { $errors[] = 'Please enter your address.'; }
    if ($old['securityans'] === '')        { $errors[] = 'Please answer the security question; it is required to recover your password.'; }

    if (($problem = passwordProblem($password)) !== null) { $errors[] = $problem; }
    if ($password !== $confirm)            { $errors[] = 'The two passwords you entered do not match.'; }

    if (!$errors) {
        $taken = countRows('SELECT COUNT(*) FROM tblusers WHERE email = ?', [$old['email']]);
        if ($taken > 0) {
            $errors[] = 'An account already exists with that e-mail address. Please sign in instead.';
        }
    }

    if (!$errors) {
        q('INSERT INTO tblusers (fullname, email, mobile, address, city, password, securityans)
           VALUES (?, ?, ?, ?, ?, ?, ?)',
          [
              $old['fullname'], $old['email'], $old['mobile'], $old['address'], $old['city'],
              password_hash($password, PASSWORD_DEFAULT),
              password_hash(mb_strtolower(trim($old['securityans'])), PASSWORD_DEFAULT),
          ]);

        logActivity('customer', (int) db()->lastInsertId(), 'register', 'New customer account created');
        flashSuccess('Your account has been created. Please sign in to submit a service request.');
        redirect('auth/login.php');
    }
}

$bareLayout = true;
$authWide = true;
$authHeading = 'Create your customer account.';
$authText = 'One account keeps every request, technician visit, charge and document for your air conditioners.';
include dirname(__DIR__) . '/includes/public-header.php';
include dirname(__DIR__) . '/includes/auth-shell-start.php';
?>


                <div class="mb-4">
                    <h1 class="h3 mb-1">Create a customer account</h1>
                    <p class="text-secondary mb-0">
                        Registration is required so that your service requests can be tracked and retained.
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
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required" for="fullname">Full name</label>
                            <input type="text" class="form-control" id="fullname" name="fullname"
                                   value="<?= e($old['fullname']) ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="email">E-mail address</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= e($old['email']) ?>" maxlength="120" required
                                   data-check-email="emailNote" data-check-scope="customer">
                            <div class="form-text" id="emailNote"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="mobile">Telephone number</label>
                            <input type="text" class="form-control" id="mobile" name="mobile"
                                   value="<?= e($old['mobile']) ?>" maxlength="20" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">City / Town</label>
                            <input type="text" class="form-control" id="city" name="city"
                                   value="<?= e($old['city']) ?>" maxlength="80" placeholder="e.g. Monrovia">
                        </div>
                        <div class="col-12">
                            <label class="form-label required" for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address"
                                   value="<?= e($old['address']) ?>" maxlength="255" required
                                   placeholder="Street, community and any landmark">
                        </div>

                        <div class="col-12"><hr class="my-2"></div>

                        <div class="col-md-6">
                            <label class="form-label required" for="password">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                       autocomplete="new-password" minlength="8" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button"
                                        data-target="#password" tabindex="-1"><i class="bi bi-eye"></i></button>
                            </div>
                            <div class="form-text">At least 8 characters, including a letter and a number.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="confirmpassword">Confirm password</label>
                            <input type="password" class="form-control" id="confirmpassword"
                                   name="confirmpassword" autocomplete="new-password" required>
                            <div class="form-text" id="passwordMatchNote"></div>
                        </div>

                        <div class="col-12">
                            <label class="form-label required" for="securityans">
                                Security question: what is the name of your home town?
                            </label>
                            <input type="text" class="form-control" id="securityans" name="securityans"
                                   value="<?= e($old['securityans']) ?>" maxlength="100" required>
                            <div class="form-text">
                                This answer is used to verify your identity if you forget your password. It is stored
                                in hashed form and cannot be read by anyone, including the administrator.
                            </div>
                        </div>

                        <div class="col-12 d-grid">
                            <button class="btn btn-primary btn-lg" type="submit">
                                <i class="bi bi-check2-circle"></i> Create account
                            </button>
                        </div>
                        <div class="col-12 text-center small">
                            Already registered? <a href="<?= url('auth/login.php') ?>">Sign in here</a>.
                        </div>
                    </div>
                </form>
            
<?php include dirname(__DIR__) . '/includes/auth-shell-end.php'; ?>
<?php include dirname(__DIR__) . '/includes/public-footer.php'; ?>
