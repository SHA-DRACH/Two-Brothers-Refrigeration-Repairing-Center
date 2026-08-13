<?php
/** Administrator: manage the list of air conditioner brands. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'AC Brands';
$activeMenu = 'brands';

$editId = getInt('edit');
$errors = [];
$form   = ['brandname' => '', 'description' => ''];

if ($editId > 0) {
    $existing = fetchOne('SELECT * FROM tblbrands WHERE id = ?', [$editId]);
    if ($existing === null) {
        flashError('That brand could not be found.');
        redirect('admin/brands.php');
    }
    $form['brandname']   = (string) $existing['brandname'];
    $form['description'] = (string) $existing['description'];
}

if (isPost()) {
    requireCsrf();
    $action = post('action');

    if ($action === 'save') {
        $id                  = postInt('id');
        $form['brandname']   = post('brandname');
        $form['description'] = post('description');

        if (mb_strlen($form['brandname']) < 2) {
            $errors[] = 'Please enter a brand name of at least two characters.';
        } else {
            $taken = countRows('SELECT COUNT(*) FROM tblbrands WHERE brandname = ? AND id <> ?',
                               [$form['brandname'], $id]);
            if ($taken > 0) { $errors[] = 'That brand is already on the list.'; }
        }

        if (!$errors) {
            if ($id === 0) {
                q('INSERT INTO tblbrands (brandname, description) VALUES (?, ?)',
                  [$form['brandname'], $form['description']]);
                logActivity('admin', currentUserId(), 'add_brand', $form['brandname']);
                flashSuccess('Brand "' . $form['brandname'] . '" has been added.');
            } else {
                q('UPDATE tblbrands SET brandname = ?, description = ? WHERE id = ?',
                  [$form['brandname'], $form['description'], $id]);
                logActivity('admin', currentUserId(), 'update_brand', $form['brandname']);
                flashSuccess('Brand "' . $form['brandname'] . '" has been updated.');
            }
            redirect('admin/brands.php');
        }
    }

    if ($action === 'delete') {
        $id   = postInt('id');
        $row  = fetchOne('SELECT brandname FROM tblbrands WHERE id = ?', [$id]);
        $used = countRows('SELECT COUNT(*) FROM tblrequest WHERE brandid = ?', [$id]);

        if ($row === null) {
            flashError('That brand could not be found.');
        } elseif ($used > 0) {
            flashError('This brand appears on ' . $used . ' service request(s) and cannot be deleted.');
        } else {
            q('DELETE FROM tblbrands WHERE id = ?', [$id]);
            logActivity('admin', currentUserId(), 'delete_brand', (string) $row['brandname']);
            flashSuccess('Brand "' . $row['brandname'] . '" has been deleted.');
        }
        redirect('admin/brands.php');
    }
}

$brands = fetchAll(
    'SELECT b.*, (SELECT COUNT(*) FROM tblrequest r WHERE r.brandid = b.id) AS usagecount
       FROM tblbrands b ORDER BY b.brandname'
);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><?= $editId > 0 ? 'Edit brand' : 'Add a brand' ?></div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>
                <form method="post" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= (int) $editId ?>">
                    <div class="mb-3">
                        <label class="form-label required" for="brandname">Brand name</label>
                        <input type="text" class="form-control" id="brandname" name="brandname"
                               value="<?= e($form['brandname']) ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                                  maxlength="255"><?= e($form['description']) ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check2"></i> <?= $editId > 0 ? 'Save changes' : 'Add brand' ?>
                        </button>
                        <?php if ($editId > 0): ?>
                            <a class="btn btn-outline-secondary" href="<?= url('admin/brands.php') ?>">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><?= count($brands) ?> brand<?= count($brands) === 1 ? '' : 's' ?> available</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Brand</th><th>Description</th><th>Requests</th><th>Added</th><th class="no-print"></th></tr></thead>
                    <tbody>
                    <?php if (!$brands): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-5">No brands have been added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($brands as $b): ?>
                        <tr>
                            <td class="fw-medium"><?= e($b['brandname']) ?></td>
                            <td class="small text-secondary"><?= e($b['description'] ?: '—') ?></td>
                            <td><span class="badge text-bg-light border"><?= (int) $b['usagecount'] ?></span></td>
                            <td class="small text-secondary"><?= e(fmtDate($b['creationdate'])) ?></td>
                            <td class="text-end no-print" style="white-space:nowrap">
                                <a class="btn btn-sm btn-outline-secondary"
                                   href="<?= url('admin/brands.php?edit=' . (int) $b['id']) ?>"><i class="bi bi-pencil"></i></a>
                                <form method="post" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit"
                                            data-confirm="Delete this brand?"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
