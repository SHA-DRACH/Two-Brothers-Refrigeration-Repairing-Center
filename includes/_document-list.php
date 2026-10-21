<?php
/**
 * Renders a list of documents with open / download / delete actions.
 * Expects $docs (rows from visibleDocuments()) and optionally
 * $docReturn (path to return to after a delete) and $docShowRequest.
 */
require_once __DIR__ . '/uploads.php';
$docReturn      = $docReturn      ?? (currentRole() . '/documents.php');
$docShowRequest = $docShowRequest ?? true;

$docTone = static function (string $mime): string {
    return match (true) {
        $mime === 'application/pdf'                         => 'pdf',
        str_starts_with($mime, 'image/')                    => 'img',
        str_contains($mime, 'word')                         => 'word',
        str_contains($mime, 'sheet') || str_contains($mime, 'excel') || $mime === 'text/csv' => 'sheet',
        default                                             => 'other',
    };
};
$requestLink = static function (array $d): string {
    return match (currentRole()) {
        'admin'      => url('admin/request-view.php?id=' . (int) $d['requestid']),
        'technician' => url('technician/service-update.php?id=' . (int) $d['requestid']),
        default      => url('customer/request-view.php?id=' . (int) $d['requestid']),
    };
};
$roleNames = ['admin' => 'Administrator', 'technician' => 'Technician', 'customer' => 'Customer'];
?>
<?php if (!$docs): ?>
    <div class="empty-state">
        <span class="icon-tile"><i class="bi bi-folder2-open"></i></span>
        <h3>No documents yet</h3>
        <p class="small mb-0">Uploaded files will appear here.</p>
    </div>
<?php else: ?>
    <ul class="doc-list">
        <?php foreach ($docs as $d):
            $viewable = str_starts_with($d['mimetype'], 'image/') || $d['mimetype'] === 'application/pdf';
            $mine     = $d['uploaderrole'] === currentRole() && (int) $d['uploaderid'] === currentUserId(); ?>
            <li class="doc-item">
                <span class="doc-icon <?= $docTone($d['mimetype']) ?>"><i class="bi bi-<?= fileIcon($d['mimetype']) ?>"></i></span>
                <div class="doc-meta">
                    <a class="doc-title" href="<?= url('documents/download.php?id=' . (int) $d['id'] . ($viewable ? '&inline=1' : '')) ?>"
                       <?= $viewable ? 'target="_blank" rel="noopener"' : '' ?> title="<?= e($d['originalname']) ?>"><?= e($d['title']) ?></a>
                    <div class="doc-sub">
                        <span class="soft-badge"><?= e($d['category']) ?></span>
                        <?php if ($docShowRequest && $d['requestid']): ?>
                            <a class="text-mono" href="<?= $requestLink($d) ?>"><i class="bi bi-link-45deg"></i><?= e($d['servicenumber']) ?></a>
                        <?php endif; ?>
                        <?php if ((int) $d['internal'] === 1): ?>
                            <span class="soft-badge warning" title="Not visible to the customer"><i class="bi bi-eye-slash"></i> Staff only</span>
                        <?php endif; ?>
                        <?php if ($d['sharedrole'] && currentRole() === 'admin'): ?>
                            <span class="soft-badge primary"><i class="bi bi-share"></i> Shared with <?= e($roleNames[$d['sharedrole']] ?? '') ?></span>
                        <?php endif; ?>
                        <span><?= e(fmtBytes((int) $d['filesize'])) ?></span>
                        <span><?= $mine ? 'You' : e($d['uploadername'] ?? 'Unknown') ?> &middot; <?= e($roleNames[$d['uploaderrole']] ?? '') ?></span>
                        <span><?= e(fmtDate($d['uploaddate'], true)) ?></span>
                    </div>
                    <?php if ($d['description']): ?>
                        <div class="small text-secondary mt-1"><?= e($d['description']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="doc-actions">
                    <?php if ($viewable): ?>
                        <a class="btn btn-outline-secondary btn-icon btn-sm" target="_blank" rel="noopener" title="Open"
                           aria-label="Open <?= e($d['title']) ?>"
                           href="<?= url('documents/download.php?id=' . (int) $d['id'] . '&inline=1') ?>"><i class="bi bi-eye"></i></a>
                    <?php endif; ?>
                    <a class="btn btn-outline-secondary btn-icon btn-sm" title="Download" aria-label="Download <?= e($d['title']) ?>"
                       href="<?= url('documents/download.php?id=' . (int) $d['id']) ?>"><i class="bi bi-download"></i></a>
                    <?php if (canDeleteDocument($d)): ?>
                        <form method="post" action="<?= url(currentRole() . '/documents.php') ?>" class="d-inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                            <input type="hidden" name="return" value="<?= e($docReturn) ?>">
                            <button class="btn btn-outline-secondary btn-icon btn-sm text-danger" type="submit" title="Delete"
                                    aria-label="Delete <?= e($d['title']) ?>"
                                    data-confirm="Delete &quot;<?= e($d['title']) ?>&quot;? This cannot be undone."><i class="bi bi-trash"></i></button>
                        </form>
                    <?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
