<?php
/** Administrator: manage the categories of service offered. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Service Types';
$activeMenu = 'servicetypes';

$editId = getInt('edit');
$errors = [];
$form   = ['servicetype' => '', 'description' => ''];

if ($editId > 0) {
    $existing = fetchOne('SELECT * FROM tblservicetype WHERE id = ?', [$editId]);
    if ($existing === null) {
        flashError('That service type could not be found.');
        redirect('admin/service-types.php');
    }
    $form['servicetype'] = (string) $existing['servicetype'];
    $form['description'] = (string) $existing['description'];
}

if (isPost()) {
    requireCsrf();
    $action = post('action');

    if ($action === 'save') {
        $id                  = postInt('id');
        $form['servicetype'] = post('servicetype');
        $form['description'] = post('description');

        if (mb_strlen($form['servicetype']) < 3) {
            $errors[] = 'Please enter a service type of at least three characters.';
        } else {
            $taken = countRows('SELECT COUNT(*) FROM tblservicetype WHERE servicetype = ? AND id <> ?',
                               [$form['servicetype'], $id]);
            if ($taken > 0) { $errors[] = 'That service type already exists.'; }
        }

        if (!$errors) {
            if ($id === 0) {
                q('INSERT INTO tblservicetype (servicetype, description) VALUES (?, ?)',
                  [$form['servicetype'], $form['description']]);
                flashSuccess('Service type "' . $form['servicetype'] . '" has been added.');
            } else {
                q('UPDATE tblservicetype SET servicetype = ?, description = ? WHERE id = ?',
                  [$form['servicetype'], $form['description'], $id]);
                flashSuccess('Service type "' . $form['servicetype'] . '" has been updated.');
            }
            logActivity('admin', currentUserId(), 'save_servicetype', $form['servicetype']);
            redirect('admin/service-types.php');
        }
    }

    if ($action === 'delete') {
        $id   = postInt('id');
        $row  = fetchOne('SELECT servicetype FROM tblservicetype WHERE id = ?', [$id]);
        $used = countRows('SELECT COUNT(*) FROM tblrequest WHERE servicetypeid = ?', [$id]);

        if ($row === null) {
            flashError('That service type could not be found.');
        } elseif ($used > 0) {
            flashError('This service type appears on ' . $used . ' service request(s) and cannot be deleted.');
        } else {
            q('DELETE FROM tblservicetype WHERE id = ?', [$id]);
            flashSuccess('Service type "' . $row['servicetype'] . '" has been deleted.');
        }
        redirect('admin/service-types.php');
    }
}

$types = fetchAll(
    'SELECT s.*, (SELECT COUNT(*) FROM tblrequest r WHERE r.servicetypeid = s.id) AS usagecount
       FROM tblservicetype s ORDER BY s.servicetype'
);

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><?= $editId > 0 ? 'Edit service type' : 'Add a service type' ?></div>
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
                        <label class="form-label required" for="servicetype">Service type</label>
                        <input type="text" class="form-control" id="servicetype" name="servicetype"
                               value="<?= e($form['servicetype']) ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                                  maxlength="255"><?= e($form['description']) ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check2"></i> <?= $editId > 0 ? 'Save changes' : 'Add service type' ?>
                        </button>
                        <?php if ($editId > 0): ?>
                            <a class="btn btn-outline-secondary" href="<?= url('admin/service-types.php') ?>">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><?= count($types) ?> service type<?= count($types) === 1 ? '' : 's' ?></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Service type</th><th>Description</th><th>Requests</th><th class="no-print"></th></tr></thead>
                    <tbody>
                    <?php if (!$types): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-5">No service types have been added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($types as $t): ?>
                        <tr>
                            <td class="fw-medium"><?= e($t['servicetype']) ?></td>
                            <td class="small text-secondary"><?= e($t['description'] ?: '—') ?></td>
                            <td><span class="badge text-bg-light border"><?= (int) $t['usagecount'] ?></span></td>
                            <td class="text-end no-print" style="white-space:nowrap">
                                <a class="btn btn-sm btn-outline-secondary"
                                   href="<?= url('admin/service-types.php?edit=' . (int) $t['id']) ?>"><i class="bi bi-pencil"></i></a>
                                <form method="post" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit"
                                            data-confirm="Delete this service type?"><i class="bi bi-trash"></i></button>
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
