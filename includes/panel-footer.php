<?php /** Closing markup for the authenticated panels. */ ?>
        </main>
        <footer class="app-footer">
            <span>&copy; <?= date('Y') ?> <?= e(ORG_NAME) ?></span>
            <span><?= e(APP_NAME) ?></span>
        </footer>
    </div><!-- /.app-main -->
</div><!-- /.app-shell -->

<script src="<?= asset('assets/vendor/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('assets/vendor/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/vendor/aos.js') ?>"></script>
<script>window.ACRMS_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<?php if (!empty($pageScripts)) echo $pageScripts; ?>
</body>
</html>
