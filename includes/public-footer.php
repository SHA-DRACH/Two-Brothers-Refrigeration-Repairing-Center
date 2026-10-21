<?php
/** Footer for the public-facing pages. */
$bareLayout = $bareLayout ?? false;
$contact    = pageContent('contactus');
?>
<?php if (!$bareLayout): ?>
<footer class="site-footer">
    <div class="container pt-5 pb-4">
        <div class="row g-4 g-lg-5 pt-lg-3">
            <div class="col-lg-4">
                <a class="d-flex align-items-center gap-2 mb-3 text-white" href="<?= url('index.php') ?>">
                    <?= siteBrand() ?>
                </a>
                <p class="small mb-4" style="max-width: 40ch"><?= e(site('footer_about')) ?></p>
                <?php $socials = array_filter(['facebook' => site('social_facebook'), 'whatsapp' => site('social_whatsapp'), 'instagram' => site('social_instagram')]); ?>
                <?php if ($socials): ?>
                    <div class="d-flex gap-2 mb-4">
                        <?php foreach ($socials as $net => $link): ?>
                            <a class="social-dot" href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(ucfirst($net)) ?>"><i class="bi bi-<?= $net ?>"></i></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <a class="btn btn-warm btn-sm px-3" href="<?= url('auth/register.php') ?>">
                    <i class="bi bi-calendar2-check"></i> Book a service
                </a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Explore</h6>
                <ul class="list-unstyled foot-links mb-0">
                    <li><a href="<?= url('index.php') ?>">Home</a></li>
                    <li><a href="<?= url('about.php') ?>">About Us</a></li>
                    <li><a href="<?= url('index.php#services') ?>">Services</a></li>
                    <li><a href="<?= url('contracts.php') ?>">Past Contracts</a></li>
                    <li><a href="<?= url('index.php#welcome-video') ?>">Welcome Video</a></li>
                    <li><a href="<?= url('track.php') ?>">Track a Request</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Accounts</h6>
                <ul class="list-unstyled foot-links mb-0">
                    <li><a href="<?= url('auth/register.php') ?>">Register as a Customer</a></li>
                    <li><a href="<?= url('auth/login.php') ?>">Customer Sign In</a></li>
                    <li><a href="<?= url('auth/login.php?role=technician') ?>">Technician Sign In</a></li>
                    <li><a href="<?= url('auth/login.php?role=admin') ?>">Administrator Sign In</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Contact</h6>
                <ul class="list-unstyled foot-links mb-0">
                    <?php if ($contact['address']): ?>
                        <li class="d-flex gap-2"><i class="bi bi-geo-alt text-info"></i> <?= e($contact['address']) ?></li>
                    <?php endif; ?>
                    <?php if ($contact['mobile']): ?>
                        <li class="d-flex gap-2"><i class="bi bi-telephone text-info"></i> <?= e($contact['mobile']) ?></li>
                    <?php endif; ?>
                    <?php if ($contact['email']): ?>
                        <li class="d-flex gap-2"><i class="bi bi-envelope text-info"></i>
                            <a href="mailto:<?= e($contact['email']) ?>"><?= e($contact['email']) ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="foot-bottom">
        <div class="container py-3 d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> <?= e(site('site_name')) ?> <?= e(site('site_tagline')) ?>. All rights reserved.</span>
            <span><?= e(APP_NAME) ?></span>
        </div>
    </div>
</footer>
<button class="back-to-top" type="button" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>
<?php endif; ?>

<script src="<?= asset('assets/vendor/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('assets/vendor/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/vendor/aos.js') ?>"></script>
<script>window.ACRMS_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
