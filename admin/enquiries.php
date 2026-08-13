<?php
/** Administrator: messages received through the public Contact Us form. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Enquiries';
$activeMenu = 'enquiries';

if (isPost()) {
    requireCsrf();
    $id     = postInt('id');
    $action = post('action');

    if ($action === 'read') {
        q('UPDATE tblenquiry SET isread = 1 WHERE id = ?', [$id]);
        flashSuccess('The enquiry has been marked as read.');
    } elseif ($action === 'delete') {
        q('DELETE FROM tblenquiry WHERE id = ?', [$id]);
        logActivity('admin', currentUserId(), 'delete_enquiry', 'Enquiry #' . $id);
        flashSuccess('The enquiry has been deleted.');
    }
    redirect('admin/enquiries.php');
}

$enquiries = fetchAll('SELECT * FROM tblenquiry ORDER BY isread ASC, postingdate DESC');
$unread    = countRows('SELECT COUNT(*) FROM tblenquiry WHERE isread = 0');

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?= count($enquiries) ?> enquir<?= count($enquiries) === 1 ? 'y' : 'ies' ?></span>
        <?php if ($unread > 0): ?>
            <span class="badge text-bg-warning"><?= (int) $unread ?> unread</span>
        <?php endif; ?>
    </div>
    <div class="list-group list-group-flush">
        <?php if (!$enquiries): ?>
            <div class="list-group-item text-center text-secondary py-5">
                No enquiries have been received through the Contact Us page.
            </div>
        <?php endif; ?>
        <?php foreach ($enquiries as $en): ?>
            <div class="list-group-item<?= (int) $en['isread'] === 0 ? ' bg-light' : '' ?>">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h2 class="h6 mb-1">
                            <?= e($en['name']) ?>
                            <?php if ((int) $en['isread'] === 0): ?>
                                <span class="badge text-bg-warning ms-1">New</span>
                            <?php endif; ?>
                        </h2>
                        <div class="small text-secondary mb-2">
                            <i class="bi bi-envelope"></i> <?= e($en['email']) ?>
                            <?php if ($en['mobile']): ?>
                                &middot; <i class="bi bi-telephone"></i> <?= e($en['mobile']) ?>
                            <?php endif; ?>
                            &middot; <?= e(fmtDate($en['postingdate'], true)) ?>
                        </div>
                    </div>
                    <div class="d-flex gap-2 align-items-start no-print">
                        <?php if ((int) $en['isread'] === 0): ?>
                            <form method="post">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="read">
                                <input type="hidden" name="id" value="<?= (int) $en['id'] ?>">
                                <button class="btn btn-sm btn-outline-success" type="submit">
                                    <i class="bi bi-check2"></i> Mark read
                                </button>
                            </form>
                        <?php endif; ?>
                        <form method="post">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $en['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit"
                                    data-confirm="Delete this enquiry permanently?">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="mb-0 small"><?= nl2br(e($en['message'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
