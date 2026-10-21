<?php
/** Public "Contact Us" page with an enquiry form. */
require_once __DIR__ . '/includes/functions.php';

$page      = pageContent('contactus');
$pageTitle = $page['pagetitle'] ?: 'Contact Us';
$errors    = [];
$old       = ['name' => '', 'email' => '', 'mobile' => '', 'message' => ''];

if (isPost()) {
    requireCsrf();

    $old = [
        'name'    => post('name'),
        'email'   => post('email'),
        'mobile'  => post('mobile'),
        'message' => post('message'),
    ];

    if ($old['name'] === '')                       { $errors[] = 'Please enter your name.'; }
    if (!isValidEmail($old['email']))              { $errors[] = 'Please enter a valid e-mail address.'; }
    if ($old['mobile'] !== '' && !isValidMobile($old['mobile'])) { $errors[] = 'Please enter a valid telephone number.'; }
    if (mb_strlen($old['message']) < 10)           { $errors[] = 'Please enter a message of at least 10 characters.'; }

    if (!$errors) {
        q('INSERT INTO tblenquiry (name, email, mobile, message) VALUES (?, ?, ?, ?)',
          [$old['name'], $old['email'], $old['mobile'], $old['message']]);
        flashSuccess('Thank you. Your message has been received and will be reviewed by the centre.');
        redirect('contact.php');
    }
}

$hasHero = true;
$activeNav = 'contact';
include __DIR__ . '/includes/public-header.php';

$headerTitle    = $page['pagetitle'] ?: 'Contact Us';
$headerSubtitle = ORG_NAME . ', ' . ORG_COUNTRY;
$headerIcon     = 'envelope';
$headerCrumb    = 'Contact Us';
include __DIR__ . '/includes/page-header.php';
?>

<div class="container page-body pb-5">
    <div class="row g-5">
        <div class="col-lg-5" data-aos="fade-right">
            <div class="card p-4 mb-4">
            <span class="eyebrow">Get in touch</span>
            <div class="lh-lg">
                <?php foreach (preg_split('/\R{2,}/', (string) $page['pagedescription']) as $para): ?>
                    <?php if (trim($para) !== ''): ?><p><?= nl2br(e(trim($para))) ?></p><?php endif; ?>
                <?php endforeach; ?>
            </div>
            </div>
            <div class="contact-tile"><span class="icon-tile sm"><i class="bi bi-envelope"></i></span><div><small>E-mail</small><?= e($page['email']) ?></div></div>
            <div class="contact-tile"><span class="icon-tile sm ice"><i class="bi bi-telephone"></i></span><div><small>Telephone</small><?= e($page['mobile']) ?></div></div>
            <div class="contact-tile mb-4"><span class="icon-tile sm warm"><i class="bi bi-geo-alt"></i></span><div><small>Location</small><?= e($page['address']) ?></div></div>
            <div class="alert alert-info small">
                <i class="bi bi-info-circle"></i>
                To request a repair or maintenance service that can be tracked,
                <a href="<?= url('auth/register.php') ?>">register</a> or
                <a href="<?= url('auth/login.php') ?>">sign in</a> and submit a service request.
            </div>
        </div>

        <div class="col-lg-7" data-aos="fade-left">
            <div class="card">
                <div class="card-header"><i class="bi bi-chat-dots me-1"></i> Send an enquiry</div>
                <div class="card-body">
                    <?= renderFlash() ?>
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
                                <label class="form-label required" for="name">Full name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="<?= e($old['name']) ?>" maxlength="100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required" for="email">E-mail address</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?= e($old['email']) ?>" maxlength="120" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mobile">Telephone number</label>
                                <input type="text" class="form-control" id="mobile" name="mobile"
                                       value="<?= e($old['mobile']) ?>" maxlength="20">
                            </div>
                            <div class="col-12">
                                <label class="form-label required" for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5"
                                          minlength="10" required><?= e($old['message']) ?></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary btn-lg" type="submit">
                                    <i class="bi bi-send"></i> Send enquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/public-footer.php'; ?>
