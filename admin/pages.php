<?php
/** Administrator: edit the content of the About Us and Contact Us pages. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Manage Pages';
$activeMenu = 'pages';

if (isPost()) {
    requireCsrf();
    $pagetype = post('pagetype');

    if (!in_array($pagetype, ['aboutus', 'contactus'], true)) {
        flashError('Unknown page.');
    } else {
        q('UPDATE tblpages SET pagetitle = ?, pagedescription = ?, email = ?, mobile = ?, address = ?
            WHERE pagetype = ?',
          [post('pagetitle'), (string) ($_POST['pagedescription'] ?? ''), post('email'),
           post('mobile'), post('address'), $pagetype]);

        logActivity('admin', currentUserId(), 'update_page', $pagetype);
        flashSuccess('The page content has been updated.');
    }
    redirect('admin/pages.php');
}

$about   = pageContent('aboutus');
$contact = pageContent('contactus');

include dirname(__DIR__) . '/includes/panel-header.php';

/** Render one page-editing form. */
function pageForm(array $page, string $pagetype, string $heading): void
{ ?>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><?= e($heading) ?></span>
            <a class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener"
               href="<?= url($pagetype === 'aboutus' ? 'about.php' : 'contact.php') ?>">
                <i class="bi bi-box-arrow-up-right"></i> View page
            </a>
        </div>
        <div class="card-body">
            <form method="post" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <input type="hidden" name="pagetype" value="<?= e($pagetype) ?>">

                <div class="mb-3">
                    <label class="form-label required" for="title_<?= e($pagetype) ?>">Page title</label>
                    <input type="text" class="form-control" id="title_<?= e($pagetype) ?>" name="pagetitle"
                           value="<?= e($page['pagetitle']) ?>" maxlength="150" required>
                </div>

                <div class="mb-3">
                    <label class="form-label required" for="desc_<?= e($pagetype) ?>">Page content</label>
                    <textarea class="form-control" id="desc_<?= e($pagetype) ?>" name="pagedescription"
                              rows="10" required><?= e($page['pagedescription']) ?></textarea>
                    <div class="form-text">
                        Leave a blank line between paragraphs. Text is displayed exactly as entered;
                        HTML markup is escaped and will not be rendered.
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="email_<?= e($pagetype) ?>">Contact e-mail</label>
                        <input type="email" class="form-control" id="email_<?= e($pagetype) ?>" name="email"
                               value="<?= e($page['email']) ?>" maxlength="120">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="mobile_<?= e($pagetype) ?>">Telephone</label>
                        <input type="text" class="form-control" id="mobile_<?= e($pagetype) ?>" name="mobile"
                               value="<?= e($page['mobile']) ?>" maxlength="60">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="addr_<?= e($pagetype) ?>">Address</label>
                        <input type="text" class="form-control" id="addr_<?= e($pagetype) ?>" name="address"
                               value="<?= e($page['address']) ?>" maxlength="255">
                    </div>
                </div>

                <button class="btn btn-primary mt-3" type="submit"><i class="bi bi-check2"></i> Save page</button>
            </form>
        </div>
    </div>
<?php }
?>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i>
    The organisational details shown on the public pages are placeholders supplied with the system.
    They should be replaced with information verified by the management of <?= e(ORG_NAME) ?>
    before the system is made publicly available.
</div>

<?php
pageForm($about,   'aboutus',   'About Us page');
pageForm($contact, 'contactus', 'Contact Us page');

include dirname(__DIR__) . '/includes/panel-footer.php';
