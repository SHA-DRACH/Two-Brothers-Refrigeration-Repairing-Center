<?php /** Footer for the public-facing pages. */ ?>
<footer class="acrms-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <h5 class="d-flex align-items-center gap-2"><i class="bi bi-snow2"></i> <?= e(ORG_NAME) ?></h5>
                <p class="small mb-0 opacity-75">
                    Air conditioning and refrigeration repair, servicing, installation and preventive
                    maintenance for residential, commercial and institutional customers in <?= e(ORG_COUNTRY) ?>.
                </p>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-uppercase small fw-bold">Quick Links</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="<?= url('index.php') ?>">Home</a></li>
                    <li><a href="<?= url('about.php') ?>">About Us</a></li>
                    <li><a href="<?= url('contact.php') ?>">Contact Us</a></li>
                    <li><a href="<?= url('track.php') ?>">Track a Request</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6 class="text-uppercase small fw-bold">Account</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="<?= url('auth/register.php') ?>">Register as a Customer</a></li>
                    <li><a href="<?= url('auth/login.php') ?>">Customer Sign In</a></li>
                    <li><a href="<?= url('auth/login.php?role=technician') ?>">Technician Sign In</a></li>
                    <li><a href="<?= url('auth/login.php?role=admin') ?>">Administrator Sign In</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25 my-4">
        <div class="d-flex flex-wrap justify-content-between gap-2 small opacity-75">
            <span>&copy; <?= date('Y') ?> <?= e(ORG_NAME) ?>. All rights reserved.</span>
            <span><?= e(APP_NAME) ?></span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>window.ACRMS_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>
