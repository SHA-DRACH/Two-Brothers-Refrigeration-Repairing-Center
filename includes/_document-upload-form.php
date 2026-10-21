<?php
/**
 * Upload form for a document.
 * Options (set before including):
 *   $uploadAction     URL the form posts to (default: the role's documents page)
 *   $uploadRequestId  fixed request id (the form is shown on a request page)
 *   $uploadRequests   [id => label] choices when the request is selectable
 *   $uploadReturn     path to return to after uploading
 *   $uploadCompact    true for the narrower version used in a side column
 *   $uploadShareTo    (admin only) ['customers' => [id => name], 'technicians' => [id => name]]
 */
require_once __DIR__ . '/uploads.php';
$uploadRole      = (string) currentRole();
$uploadAction    = $uploadAction    ?? url($uploadRole . '/documents.php');
$uploadRequestId = $uploadRequestId ?? null;
$uploadRequests  = $uploadRequests  ?? [];
$uploadReturn    = $uploadReturn    ?? ($uploadRole . '/documents.php');
$uploadCompact   = $uploadCompact   ?? false;
$uploadShareTo   = $uploadShareTo   ?? null;
$uid             = 'up' . substr(md5($uploadReturn . ($uploadRequestId ?? '')), 0, 6);
$col             = $uploadCompact ? 'col-12' : 'col-md-6';
?>
<form method="post" action="<?= e($uploadAction) ?>" enctype="multipart/form-data" class="needs-validation" novalidate data-upload-form>
    <?= csrfField() ?>
    <input type="hidden" name="action" value="upload">
    <input type="hidden" name="return" value="<?= e($uploadReturn) ?>">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= DOC_MAX_BYTES ?>">
    <?php if ($uploadRequestId !== null): ?>
        <input type="hidden" name="requestid" value="<?= (int) $uploadRequestId ?>">
    <?php endif; ?>

    <label class="dropzone mb-3 d-block" data-title-target="#<?= $uid ?>title">
        <input type="file" name="document" accept="<?= e(acceptAttr(DOC_TYPES)) ?>" required aria-label="Choose a file to upload">
        <div class="dz-icon"><i class="bi bi-cloud-arrow-up"></i></div>
        <div class="dz-title">Drop a file here or click to browse</div>
        <div class="dz-hint">PDF, Word, Excel, CSV, text or images (JPG, PNG, WebP) &middot; up to <?= e(fmtBytes(DOC_MAX_BYTES)) ?></div>
        <div class="dz-file"><i class="bi bi-paperclip"></i><span></span></div>
    </label>

    <div class="row g-3">
        <div class="<?= $col ?>">
            <label class="form-label" for="<?= $uid ?>title">Title</label>
            <input type="text" class="form-control" id="<?= $uid ?>title" name="title" maxlength="150"
                   placeholder="e.g. Warranty card for bedroom unit">
        </div>
        <div class="<?= $col ?>">
            <label class="form-label required" for="<?= $uid ?>cat">Category</label>
            <select class="form-select" id="<?= $uid ?>cat" name="category" required>
                <?php foreach (DOC_CATEGORIES[$uploadRole] ?? ['Other'] as $c): ?>
                    <option><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($uploadRequestId === null && $uploadRequests): ?>
            <div class="<?= $col ?>">
                <label class="form-label" for="<?= $uid ?>req">Attach to service request</label>
                <select class="form-select" id="<?= $uid ?>req" name="requestid">
                    <option value="">— Not linked to a request —</option>
                    <?php foreach ($uploadRequests as $rid => $label): ?>
                        <option value="<?= (int) $rid ?>"<?= getInt('request') === (int) $rid ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <?php if ($uploadRole === 'admin' && $uploadShareTo !== null && $uploadRequestId === null): ?>
            <div class="<?= $col ?>">
                <label class="form-label" for="<?= $uid ?>share">Share with (general files)</label>
                <select class="form-select" id="<?= $uid ?>share" name="shareto">
                    <option value="">Administrators only</option>
                    <?php if ($uploadShareTo['customers']): ?>
                        <optgroup label="Customers">
                            <?php foreach ($uploadShareTo['customers'] as $id => $name): ?>
                                <option value="customer:<?= (int) $id ?>"><?= e($name) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endif; ?>
                    <?php if ($uploadShareTo['technicians']): ?>
                        <optgroup label="Technicians">
                            <?php foreach ($uploadShareTo['technicians'] as $id => $name): ?>
                                <option value="technician:<?= (int) $id ?>"><?= e($name) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endif; ?>
                </select>
                <div class="form-text">Ignored when the file is attached to a request &mdash; then everyone on that job can see it.</div>
            </div>
        <?php endif; ?>

        <div class="col-12">
            <label class="form-label" for="<?= $uid ?>desc">Note <span class="text-secondary fw-normal">(optional)</span></label>
            <input type="text" class="form-control" id="<?= $uid ?>desc" name="description" maxlength="255"
                   placeholder="Anything the reader should know about this file">
        </div>

        <?php if ($uploadRole !== 'customer'): ?>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="<?= $uid ?>int" name="internal" value="1">
                    <label class="form-check-label small" for="<?= $uid ?>int">
                        Staff only &mdash; hide this file from the customer
                    </label>
                </div>
            </div>
        <?php endif; ?>

        <div class="col-12 d-grid">
            <button class="btn btn-primary" type="submit"><i class="bi bi-upload"></i> Upload document</button>
        </div>
    </div>
</form>
