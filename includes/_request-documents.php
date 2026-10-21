<?php
/**
 * Documents attached to one service request, with an upload form.
 * Expects $requestId; the caller has already confirmed that the signed-in
 * user may see this request. Optional $docsCanUpload (default true).
 */
require_once __DIR__ . '/uploads.php';
$docsCanUpload = $docsCanUpload ?? true;
$docs          = visibleDocuments($requestId);
$docReturn     = currentRole() . '/' . basename((string) $_SERVER['SCRIPT_NAME']) . '?id=' . (int) $requestId;
$docShowRequest = false;
?>
<div class="card mt-3" id="documents" data-aos="fade-up">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-folder2-open me-1"></i> Documents for this request</span>
        <span class="soft-badge"><?= count($docs) ?> file<?= count($docs) === 1 ? '' : 's' ?></span>
    </div>
    <div class="row g-0">
        <div class="<?= $docsCanUpload ? 'col-lg-7 border-end' : 'col-12' ?>">
            <?php include __DIR__ . '/_document-list.php'; ?>
        </div>
        <?php if ($docsCanUpload): ?>
            <div class="col-lg-5">
                <div class="card-body">
                    <?php
                    $uploadRequestId = $requestId;
                    $uploadReturn    = $docReturn;
                    $uploadCompact   = true;
                    $uploadRequests  = [];
                    include __DIR__ . '/_document-upload-form.php';
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
