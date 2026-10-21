<?php
/**
 * Administrator: past contracts showcase.
 * Each contract carries its client, sector, location, completion date and
 * description, and any number of photographs. Visible contracts appear on
 * the home page and on the public Past Contracts page (contracts.php).
 */
require_once dirname(__DIR__) . '/includes/uploads.php';
requireRole('admin');

$pageTitle    = 'Past Contracts';
$activeMenu   = 'contracts';
$pageSubtitle = 'Showcase completed contracts with photographs on the public website.';

$editId   = getInt('edit');
$editing  = $editId > 0 ? fetchOne('SELECT * FROM tblcontracts WHERE id = ?', [$editId]) : null;
$errors   = [];

/** Store every image in the multiple-file field "images" against a contract. */
$storeImages = static function (int $contractId): array {
    $saved = 0;
    $problems = [];
    $next = (int) fetchValue('SELECT COALESCE(MAX(sortorder), 0) FROM tblcontractimages WHERE contractid = ?', [$contractId], 0);
    foreach (uploadedFileList('images') as $file) {
        $r = storeUpload($file, MEDIA_DIR, IMAGE_TYPES, IMAGE_MAX_BYTES);
        if (is_string($r)) {
            $problems[] = basename((string) $file['name']) . ': ' . $r;
            continue;
        }
        q('INSERT INTO tblcontractimages (contractid, storedname, caption, filesize, sortorder) VALUES (?, ?, ?, ?, ?)',
          [$contractId, $r['stored'], null, $r['size'], ++$next]);
        $saved++;
    }
    return [$saved, $problems];
};

if (isPost()) {
    requireCsrf();
    $action = post('action');

    if ($action === 'save') {
        $data = [
            'title'          => post('title'),
            'client'         => post('client'),
            'sector'         => in_array(post('sector'), CONTRACT_SECTORS, true) ? post('sector') : null,
            'location'       => post('location'),
            'completiondate' => post('completiondate'),
            'description'    => post('description'),
            'status'         => post('status') === '1' ? 1 : 0,
        ];
        if (mb_strlen($data['title']) < 4) {
            $errors[] = 'Please give the contract a title of at least four characters.';
        }
        if ($data['completiondate'] !== '' && !isValidDate($data['completiondate'])) {
            $errors[] = 'Please enter a valid completion date.';
        }

        if (!$errors) {
            $params = [mb_substr($data['title'], 0, 150), $data['client'] ?: null, $data['sector'],
                       $data['location'] ?: null, $data['completiondate'] ?: null, $data['description'] ?: null, $data['status']];
            $id = postInt('id');
            if ($id > 0) {
                q('UPDATE tblcontracts SET title = ?, client = ?, sector = ?, location = ?, completiondate = ?,
                          description = ?, status = ? WHERE id = ?', [...$params, $id]);
            } else {
                $order = (int) fetchValue('SELECT COALESCE(MAX(sortorder), 0) + 1 FROM tblcontracts', [], 1);
                q('INSERT INTO tblcontracts (title, client, sector, location, completiondate, description, status, sortorder)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [...$params, $order]);
                $id = (int) db()->lastInsertId();
            }
            [$saved, $problems] = $storeImages($id);
            logActivity('admin', currentUserId(), 'contract_save', $data['title'] . " (+$saved images)");
            flashSuccess('Contract "' . $data['title'] . '" saved' . ($saved ? " with $saved new photo" . ($saved === 1 ? '' : 's') : '') . '.');
            foreach ($problems as $p) {
                flashError($p);
            }
            redirect('admin/contracts.php?edit=' . $id);
        }
        $editing = array_merge($editing ?? [], $data, ['id' => postInt('id')]);
    }

    if ($action === 'addimages') {
        $id = postInt('id');
        if (countRows('SELECT COUNT(*) FROM tblcontracts WHERE id = ?', [$id]) === 0) {
            flashError('That contract no longer exists.');
            redirect('admin/contracts.php');
        }
        [$saved, $problems] = $storeImages($id);
        $saved ? flashSuccess("$saved photo" . ($saved === 1 ? '' : 's') . ' added.') : (!$problems ? flashError('Please choose at least one image.') : null);
        foreach ($problems as $p) {
            flashError($p);
        }
        redirect('admin/contracts.php?edit=' . $id);
    }

    if ($action === 'caption' || $action === 'delimage' || $action === 'cover') {
        $img = fetchOne('SELECT * FROM tblcontractimages WHERE id = ?', [postInt('imageid')]);
        if ($img) {
            if ($action === 'caption') {
                q('UPDATE tblcontractimages SET caption = ? WHERE id = ?', [mb_substr(post('caption'), 0, 255) ?: null, $img['id']]);
                flashSuccess('Caption saved.');
            } elseif ($action === 'cover') {
                // The first image (lowest sort order) is the cover.
                q('UPDATE tblcontractimages SET sortorder = sortorder + 1 WHERE contractid = ?', [$img['contractid']]);
                q('UPDATE tblcontractimages SET sortorder = 0 WHERE id = ?', [$img['id']]);
                flashSuccess('Cover photo changed.');
            } else {
                q('DELETE FROM tblcontractimages WHERE id = ?', [$img['id']]);
                deleteStoredFile(MEDIA_DIR, $img['storedname']);
                flashSuccess('Photo deleted.');
            }
            redirect('admin/contracts.php?edit=' . (int) $img['contractid']);
        }
        redirect('admin/contracts.php');
    }

    if ($action === 'toggle' || $action === 'delete') {
        $c = fetchOne('SELECT * FROM tblcontracts WHERE id = ?', [postInt('id')]);
        if ($c && $action === 'toggle') {
            q('UPDATE tblcontracts SET status = 1 - status WHERE id = ?', [$c['id']]);
            flashSuccess('"' . $c['title'] . '" is now ' . ((int) $c['status'] === 1 ? 'hidden from' : 'shown on') . ' the website.');
        } elseif ($c) {
            foreach (fetchAll('SELECT storedname FROM tblcontractimages WHERE contractid = ?', [$c['id']]) as $img) {
                deleteStoredFile(MEDIA_DIR, $img['storedname']);
            }
            q('DELETE FROM tblcontracts WHERE id = ?', [$c['id']]);
            logActivity('admin', currentUserId(), 'contract_delete', $c['title']);
            flashSuccess('Contract "' . $c['title'] . '" and its photos have been deleted.');
        }
        redirect('admin/contracts.php');
    }
}

$contracts = contractsWithImages(false);
$images    = $editing && !empty($editing['id'])
    ? fetchAll('SELECT * FROM tblcontractimages WHERE contractid = ? ORDER BY sortorder, id', [(int) $editing['id']])
    : [];

$pageActions = '<a class="btn btn-outline-primary" href="' . url('contracts.php') . '" target="_blank" rel="noopener">'
             . '<i class="bi bi-box-arrow-up-right"></i> View public page</a>'
             . ($editing ? '<a class="btn btn-primary" href="' . url('admin/contracts.php') . '"><i class="bi bi-plus-lg"></i> New contract</a>' : '');

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="card" data-aos="fade-up">
            <div class="card-header">
                <i class="bi bi-<?= $editing ? 'pencil-square' : 'plus-circle' ?> me-1"></i>
                <?= $editing ? 'Edit contract' : 'Add a past contract' ?>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate data-upload-form>
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label required" for="ctitle">Contract title</label>
                            <input class="form-control" id="ctitle" name="title" maxlength="150" required minlength="4"
                                   value="<?= e($editing['title'] ?? '') ?>" placeholder="e.g. Installation of 12 split units">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="cclient">Client</label>
                            <input class="form-control" id="cclient" name="client" maxlength="150" value="<?= e($editing['client'] ?? '') ?>">
                            <div class="form-text">Name a client only with their permission.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="csector">Sector</label>
                            <select class="form-select" id="csector" name="sector">
                                <option value="">—</option>
                                <?php foreach (CONTRACT_SECTORS as $s): ?>
                                    <option<?= ($editing['sector'] ?? '') === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="clocation">Location</label>
                            <input class="form-control" id="clocation" name="location" maxlength="150"
                                   value="<?= e($editing['location'] ?? '') ?>" placeholder="e.g. Sinkor, Monrovia">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="cdate">Completed on</label>
                            <input class="form-control" type="date" id="cdate" name="completiondate"
                                   max="<?= date('Y-m-d') ?>" value="<?= e($editing['completiondate'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="cdesc">Description of the work</label>
                            <textarea class="form-control" id="cdesc" name="description" rows="4"
                                      placeholder="Scope, units installed or serviced, duration&hellip;"><?= e($editing['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="dropzone d-block">
                                <input type="file" name="images[]" multiple accept="<?= e(acceptAttr(IMAGE_TYPES)) ?>" aria-label="Choose photos">
                                <div class="dz-icon"><i class="bi bi-images"></i></div>
                                <div class="dz-title">Add photos of this contract</div>
                                <div class="dz-hint">Select several at once &middot; JPG, PNG or WebP &middot; up to <?= e(fmtBytes(IMAGE_MAX_BYTES)) ?> each</div>
                                <div class="dz-file"><i class="bi bi-paperclip"></i><span></span></div>
                            </label>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="cstatus" name="status" value="1"
                                       <?= (int) ($editing['status'] ?? 1) === 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="cstatus">Show on the public website</label>
                            </div>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-check2-circle"></i> Save contract</button>
                            <?php if ($editing): ?>
                                <a class="btn btn-outline-secondary" href="<?= url('admin/contracts.php') ?>">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($editing && !empty($editing['id'])): ?>
            <div class="card mt-4" data-aos="fade-up">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-images me-1"></i> Photos of this contract</span>
                    <span class="soft-badge"><?= count($images) ?></span>
                </div>
                <div class="card-body">
                    <?php if (!$images): ?>
                        <p class="small text-secondary mb-0">No photos yet. Add them with the form above.</p>
                    <?php else: ?>
                        <div class="media-grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr))">
                            <?php foreach ($images as $i => $img): ?>
                                <div class="media-tile">
                                    <a class="media-thumb d-block" href="<?= e(mediaUrl($img['storedname'])) ?>" target="_blank" rel="noopener"
                                       style="background-image:url('<?= e(mediaUrl($img['storedname'])) ?>')" aria-label="Open photo">
                                        <?php if ($i === 0): ?><span class="soft-badge success">Cover</span><?php endif; ?>
                                    </a>
                                    <div class="media-body">
                                        <form method="post" class="d-flex gap-1">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="caption">
                                            <input type="hidden" name="imageid" value="<?= (int) $img['id'] ?>">
                                            <input class="form-control form-control-sm" name="caption" maxlength="255"
                                                   value="<?= e($img['caption'] ?? '') ?>" placeholder="Caption" aria-label="Caption">
                                            <button class="btn btn-sm btn-outline-primary" type="submit" aria-label="Save caption"><i class="bi bi-check2"></i></button>
                                        </form>
                                        <div class="d-flex gap-1">
                                            <?php if ($i > 0): ?>
                                                <form method="post" class="flex-grow-1">
                                                    <?= csrfField() ?>
                                                    <input type="hidden" name="action" value="cover">
                                                    <input type="hidden" name="imageid" value="<?= (int) $img['id'] ?>">
                                                    <button class="btn btn-sm btn-outline-secondary w-100" type="submit">Make cover</button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="post" class="<?= $i === 0 ? 'ms-auto' : '' ?>">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="action" value="delimage">
                                                <input type="hidden" name="imageid" value="<?= (int) $img['id'] ?>">
                                                <button class="btn btn-sm btn-outline-secondary text-danger" type="submit"
                                                        data-confirm="Delete this photo?" aria-label="Delete photo"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-xl-7">
        <div class="card" data-aos="fade-up" data-aos-delay="80">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-briefcase me-1"></i> All contracts</span>
                <span class="small text-secondary fw-normal"><?= count($contracts) ?> on record</span>
            </div>
            <?php if (!$contracts): ?>
                <div class="empty-state">
                    <span class="icon-tile"><i class="bi bi-briefcase"></i></span>
                    <h3>No past contracts yet</h3>
                    <p class="small mb-0">Add a completed contract with photos and it will appear on the home page.</p>
                </div>
            <?php else: ?>
                <ul class="doc-list">
                    <?php foreach ($contracts as $c): $cover = $c['images'][0]['storedname'] ?? null; $on = (int) $c['status'] === 1; ?>
                        <li class="doc-item<?= (int) ($editing['id'] ?? 0) === (int) $c['id'] ? ' bg-light' : '' ?>">
                            <span class="doc-icon other" style="width:64px;height:48px;flex-basis:64px;<?= $cover ? 'background:url(\'' . e(mediaUrl($cover)) . '\') center/cover' : '' ?>">
                                <?php if (!$cover): ?><i class="bi bi-image"></i><?php endif; ?>
                            </span>
                            <div class="doc-meta">
                                <a class="doc-title" href="<?= url('admin/contracts.php?edit=' . (int) $c['id']) ?>"><?= e($c['title']) ?></a>
                                <div class="doc-sub">
                                    <span class="soft-badge <?= $on ? 'success' : '' ?>"><?= $on ? 'On website' : 'Hidden' ?></span>
                                    <?php if ($c['sector']): ?><span><?= e($c['sector']) ?></span><?php endif; ?>
                                    <?php if ($c['location']): ?><span><i class="bi bi-geo-alt"></i> <?= e($c['location']) ?></span><?php endif; ?>
                                    <?php if ($c['completiondate']): ?><span><i class="bi bi-calendar-check"></i> <?= e(fmtDate($c['completiondate'])) ?></span><?php endif; ?>
                                    <span><i class="bi bi-images"></i> <?= count($c['images']) ?></span>
                                </div>
                            </div>
                            <div class="doc-actions">
                                <a class="btn btn-outline-secondary btn-icon btn-sm" href="<?= url('admin/contracts.php?edit=' . (int) $c['id']) ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="post">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button class="btn btn-outline-secondary btn-icon btn-sm" type="submit" title="<?= $on ? 'Hide' : 'Show' ?>" aria-label="<?= $on ? 'Hide' : 'Show' ?>">
                                        <i class="bi bi-eye<?= $on ? '-slash' : '' ?>"></i></button>
                                </form>
                                <form method="post">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button class="btn btn-outline-secondary btn-icon btn-sm text-danger" type="submit" aria-label="Delete"
                                            data-confirm="Delete &quot;<?= e($c['title']) ?>&quot; and all its photos?"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
