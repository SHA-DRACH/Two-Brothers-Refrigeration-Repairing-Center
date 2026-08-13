<?php /** Closing markup for the authenticated panels. */ ?>
        </div><!-- /.container-fluid -->
        <footer class="panel-footer text-center small text-secondary py-3">
            &copy; <?= date('Y') ?> <?= e(ORG_NAME) ?> &middot; <?= e(APP_NAME) ?>
        </footer>
    </main>
</div><!-- /.panel-shell -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>window.ACRMS_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= url('assets/js/app.js') ?>"></script>
<?php if (!empty($pageScripts)) echo $pageScripts; ?>
</body>
</html>
