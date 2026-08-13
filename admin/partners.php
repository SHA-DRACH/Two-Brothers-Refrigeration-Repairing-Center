<?php
/**
 * Administrator: manage partner and supplier stores shown on the public site.
 *
 * A partner is published as confirmed only when the "partnership confirmed"
 * flag is set. Unconfirmed entries are displayed on the public site with an
 * explicit "pending confirmation" label, so that the centre never asserts a
 * commercial relationship that has not been agreed with the store.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Partner Stores';
$activeMenu = 'partners';

$editId = getInt('edit');
$errors = [];
$form   = [
    'partnername' => '', 'category' => '', 'location' => '',
    'description' => '', 'website' => '', 'sortorder' => '0',
];
$isVerified = 0;
$status     = 1;

if ($editId > 0) {
    $existing = fetchOne('SELECT * FROM tblpartners WHERE id = ?', [$editId]);
    if ($existing === null) {
        flashError('That partner record could not be found.');
        redirect('admin/partners.php');
    }
    foreach (array_keys($form) as $k) { $form[$k] = (string) $existing[$k]; }
    $isVerified = (int) $existing['isverified'];
    $status     = (int) $existing['status'];
}

if (isPost()) {
    requireCsrf();
    $action = post('action');

    if ($action === 'save') {
        $id = postInt('id');
        foreach (array_keys($form) as $k) { $form[$k] = post($k); }
        $isVerified = isset($_POST['isverified']) ? 1 : 0;
        $status     = isset($_POST['status']) ? 1 : 0;

        if (mb_strlen($form['partnername']) < 2) {
            $errors[] = 'Please enter the name of the partner store.';
        }
        if ($form['website'] !== '' && !filter_var($form['website'], FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid website address, including http:// or https://.';
        }
        if ($isVerified === 1 && str_contains($form['partnername'], '[')) {
            $errors[] = 'A placeholder entry cannot be marked as a confirmed partnership. '
                      . 'Enter the store\'s real name first.';
        }

        if (!$errors) {
            $params = [
                $form['partnername'], $form['category'], $form['location'],
                $form['description'], $form['website'], $isVerified,
                (int) $form['sortorder'], $status,
            ];

            if ($id === 0) {
                q('INSERT INTO tblpartners
                     (partnername, category, location, description, website, isverified, sortorder, status)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)', $params);
                flashSuccess('Partner store "' . $form['partnername'] . '" has been added.');
            } else {
                $params[] = $id;
                q('UPDATE tblpartners
                      SET partnername = ?, category = ?, location = ?, description = ?, website = ?,
                          isverified = ?, sortorder = ?, status = ?
                    WHERE id = ?', $params);
                flashSuccess('Partner store "' . $form['partnername'] . '" has been updated.');
            }
            logActivity('admin', currentUserId(), 'save_partner', $form['partnername']);
            redirect('admin/partners.php');
        }
    }

    if ($action === 'delete') {
        $id  = postInt('id');
        $row = fetchOne('SELECT partnername FROM tblpartners WHERE id = ?', [$id]);
        if ($row !== null) {
            q('DELETE FROM tblpartners WHERE id = ?', [$id]);
            logActivity('admin', currentUserId(), 'delete_partner', (string) $row['partnername']);
            flashSuccess('Partner store "' . $row['partnername'] . '" has been removed.');
        }
        redirect('admin/partners.php');
    }
}

$partners    = fetchAll('SELECT * FROM tblpartners ORDER BY sortorder, partnername');
$unconfirmed = countRows('SELECT COUNT(*) FROM tblpartners WHERE isverified = 0 AND status = 1');

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i>
    <strong>Publish a partnership only after the store has agreed to it.</strong>
    The system ships with placeholder entries that name no real business. Replace them with stores
    that have actually agreed to partner with <?= e(ORG_NAME) ?>, and tick
    <em>partnership confirmed</em> only once that agreement exists. Entries left unconfirmed are shown
    on the public site with a "pending confirmation" label.
    <?php if ($unconfirmed > 0): ?>
        <br><span class="badge text-bg-warning mt-2"><?= (int) $unconfirmed ?> entr<?= $unconfirmed === 1 ? 'y is' : 'ies are' ?> still unconfirmed.</span>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><?= $editId > 0 ? 'Edit partner store' : 'Add a partner store' ?></div>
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
                        <label class="form-label required" for="partnername">Store name</label>
                        <input type="text" class="form-control" id="partnername" name="partnername"
                               value="<?= e($form['partnername']) ?>" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="category">Category</label>
                        <input type="text" class="form-control" id="category" name="category"
                               value="<?= e($form['category']) ?>" maxlength="80"
                               placeholder="e.g. Air conditioner retailer; spare parts">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="location">Location</label>
                        <input type="text" class="form-control" id="location" name="location"
                               value="<?= e($form['location']) ?>" maxlength="150"
                               placeholder="e.g. Monrovia, Liberia">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Short description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                                  maxlength="255"><?= e($form['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="website">Website</label>
                        <input type="url" class="form-control" id="website" name="website"
                               value="<?= e($form['website']) ?>" maxlength="180" placeholder="https://">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="sortorder">Display order</label>
                        <input type="number" class="form-control" id="sortorder" name="sortorder"
                               value="<?= e($form['sortorder']) ?>" min="0" max="999">
                        <div class="form-text">Lower numbers appear first.</div>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="isverified" name="isverified"
                               value="1"<?= $isVerified ? ' checked' : '' ?>>
                        <label class="form-check-label" for="isverified">
                            Partnership confirmed with the store
                        </label>
                        <div class="form-text">Tick only when the store has actually agreed to the partnership.</div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="status" name="status"
                               value="1"<?= $status ? ' checked' : '' ?>>
                        <label class="form-check-label" for="status">Show on the public website</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check2"></i> <?= $editId > 0 ? 'Save changes' : 'Add partner' ?>
                        </button>
                        <?php if ($editId > 0): ?>
                            <a class="btn btn-outline-secondary" href="<?= url('admin/partners.php') ?>">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><?= count($partners) ?> partner store<?= count($partners) === 1 ? '' : 's' ?></span>
                <a class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener"
                   href="<?= url('index.php') ?>#partners">
                    <i class="bi bi-box-arrow-up-right"></i> View on site
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Store</th><th>Category</th><th>Location</th>
                               <th>Confirmed</th><th>Public</th><th class="no-print"></th></tr></thead>
                    <tbody>
                    <?php if (!$partners): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-5">
                            No partner stores have been added yet.
                        </td></tr>
                    <?php endif; ?>
                    <?php foreach ($partners as $p): ?>
                        <tr>
                            <td>
                                <div class="fw-medium"><?= e($p['partnername']) ?></div>
                                <?php if ($p['website']): ?>
                                    <a class="small" href="<?= e($p['website']) ?>" target="_blank" rel="noopener noreferrer">
                                        <?= e($p['website']) ?>
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="small text-secondary"><?= e($p['category'] ?: '—') ?></td>
                            <td class="small text-secondary"><?= e($p['location'] ?: '—') ?></td>
                            <td>
                                <?= (int) $p['isverified'] === 1
                                    ? '<span class="badge text-bg-success">Confirmed</span>'
                                    : '<span class="badge text-bg-warning">Pending</span>' ?>
                            </td>
                            <td>
                                <?= (int) $p['status'] === 1
                                    ? '<span class="badge text-bg-primary">Shown</span>'
                                    : '<span class="badge text-bg-secondary">Hidden</span>' ?>
                            </td>
                            <td class="text-end no-print" style="white-space:nowrap">
                                <a class="btn btn-sm btn-outline-secondary"
                                   href="<?= url('admin/partners.php?edit=' . (int) $p['id']) ?>"><i class="bi bi-pencil"></i></a>
                                <form method="post" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit"
                                            data-confirm="Remove this partner store?"><i class="bi bi-trash"></i></button>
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
