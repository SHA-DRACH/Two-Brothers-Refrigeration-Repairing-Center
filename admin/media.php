<?php
/**
 * Administrator: images and video shown on the public home page.
 *   Hero images   — the full-screen background slideshow at the top of the page
 *   Gallery       — the photo gallery section
 *   Welcome video — the one-minute introduction video (the newest active one is shown)
 */
require_once dirname(__DIR__) . '/includes/uploads.php';
requireRole('admin');

$pageTitle    = 'Home Page Media';
$activeMenu   = 'media';
$pageSubtitle = 'Upload the hero images, gallery photos and welcome video shown on the public home page.';

const MEDIA_KINDS = [
    'hero'    => ['Hero images',   'images',       'Full-screen background slideshow. Wide landscape photos (at least 1920 × 1080) look best.'],
    'gallery' => ['Gallery',       'grid-3x3-gap', 'Photos of jobs, the workshop and the team. Shown in the gallery section with a caption.'],
    'video'   => ['Welcome video', 'camera-video', 'A short introduction (about one minute). MP4 or WebM. The newest active video is shown.'],
];

$tab = array_key_exists(get('tab'), MEDIA_KINDS) ? get('tab') : 'hero';

if (isPost()) {
    requireCsrf();
    $action = post('action');
    $kind   = array_key_exists(post('kind'), MEDIA_KINDS) ? post('kind') : $tab;

    if ($action === 'upload') {
        $isVideo = $kind === 'video';
        $result  = storeUpload($_FILES['media'] ?? null, MEDIA_DIR,
                               $isVideo ? VIDEO_TYPES : IMAGE_TYPES,
                               $isVideo ? VIDEO_MAX_BYTES : IMAGE_MAX_BYTES);
        if (is_string($result)) {
            flashError($result);
            redirect('admin/media.php?tab=' . $kind);
        }

        $poster = null;
        if ($isVideo && !empty($_FILES['poster']['name'])) {
            $p = storeUpload($_FILES['poster'], MEDIA_DIR, IMAGE_TYPES, IMAGE_MAX_BYTES);
            if (is_string($p)) {
                deleteStoredFile(MEDIA_DIR, $result['stored']);
                flashError('Cover image: ' . $p);
                redirect('admin/media.php?tab=video');
            }
            $poster = $p['stored'];
        }

        $title = post('title') !== '' ? post('title') : pathinfo($result['original'], PATHINFO_FILENAME);
        $next  = (int) fetchValue('SELECT COALESCE(MAX(sortorder), 0) + 1 FROM tblmedia WHERE kind = ?', [$kind], 1);
        q('INSERT INTO tblmedia (kind, title, caption, storedname, posterstored, mimetype, filesize, sortorder, uploadedby)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
          [$kind, mb_substr($title, 0, 150), mb_substr(post('caption'), 0, 255) ?: null,
           $result['stored'], $poster, $result['mime'], $result['size'], $next, currentUserId()]);
        logActivity('admin', currentUserId(), 'media_upload', $kind . ': ' . $result['original']);
        flashSuccess(MEDIA_KINDS[$kind][0] . ': "' . $title . '" uploaded and published on the home page.');
        redirect('admin/media.php?tab=' . $kind);
    }

    $item = fetchOne('SELECT * FROM tblmedia WHERE id = ?', [postInt('id')]);
    if ($item === null) {
        flashError('That item could not be found.');
        redirect('admin/media.php?tab=' . $kind);
    }
    $kind = $item['kind'];

    if ($action === 'toggle') {
        q('UPDATE tblmedia SET status = 1 - status WHERE id = ?', [$item['id']]);
        flashSuccess('"' . $item['title'] . '" is now ' . ((int) $item['status'] === 1 ? 'hidden from' : 'shown on') . ' the home page.');
    } elseif ($action === 'save') {
        q('UPDATE tblmedia SET title = ?, caption = ?, sortorder = ? WHERE id = ?',
          [mb_substr(post('title') ?: $item['title'], 0, 150), mb_substr(post('caption'), 0, 255) ?: null,
           max(0, postInt('sortorder')), $item['id']]);
        flashSuccess('Details saved.');
    } elseif ($action === 'delete') {
        q('DELETE FROM tblmedia WHERE id = ?', [$item['id']]);
        deleteStoredFile(MEDIA_DIR, $item['storedname']);
        deleteStoredFile(MEDIA_DIR, $item['posterstored']);
        logActivity('admin', currentUserId(), 'media_delete', $kind . ': ' . $item['title']);
        flashSuccess('"' . $item['title'] . '" has been deleted.');
    }
    redirect('admin/media.php?tab=' . $kind);
}

$items  = fetchAll('SELECT * FROM tblmedia WHERE kind = ? ORDER BY sortorder, id DESC', [$tab]);
$counts = [];
foreach (array_keys(MEDIA_KINDS) as $k) {
    $counts[$k] = countRows('SELECT COUNT(*) FROM tblmedia WHERE kind = ? AND status = 1', [$k]);
}
[$tabLabel, $tabIcon, $tabHelp] = MEDIA_KINDS[$tab];
$isVideo = $tab === 'video';

$pageActions = '<a class="btn btn-outline-primary" href="' . url('index.php') . '" target="_blank" rel="noopener">'
             . '<i class="bi bi-box-arrow-up-right"></i> View home page</a>';

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<ul class="nav nav-pills gap-1 mb-4 p-1 bg-white rounded-3 border d-inline-flex flex-wrap">
    <?php foreach (MEDIA_KINDS as $k => [$label, $icon]): ?>
        <li class="nav-item">
            <a class="nav-link<?= $tab === $k ? ' active' : '' ?>" href="<?= url('admin/media.php?tab=' . $k) ?>">
                <i class="bi bi-<?= $icon ?>"></i> <?= e($label) ?>
                <span class="soft-badge ms-1"><?= (int) $counts[$k] ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="card" data-aos="fade-up">
            <div class="card-header"><i class="bi bi-cloud-arrow-up me-1"></i> Upload to <?= e(strtolower($tabLabel)) ?></div>
            <div class="card-body">
                <p class="small text-secondary"><?= e($tabHelp) ?></p>
                <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate data-upload-form>
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="upload">
                    <input type="hidden" name="kind" value="<?= e($tab) ?>">
                    <label class="dropzone mb-3 d-block" data-title-target="#mediaTitle">
                        <input type="file" name="media" required
                               accept="<?= e(acceptAttr($isVideo ? VIDEO_TYPES : IMAGE_TYPES)) ?>" aria-label="Choose a file">
                        <div class="dz-icon"><i class="bi bi-<?= $isVideo ? 'film' : 'image' ?>"></i></div>
                        <div class="dz-title">Drop <?= $isVideo ? 'a video' : 'an image' ?> here or click to browse</div>
                        <div class="dz-hint">
                            <?= $isVideo ? 'MP4 or WebM' : 'JPG, PNG or WebP' ?> &middot; up to
                            <?= e(fmtBytes($isVideo ? VIDEO_MAX_BYTES : IMAGE_MAX_BYTES)) ?>
                        </div>
                        <div class="dz-file"><i class="bi bi-paperclip"></i><span></span></div>
                    </label>
                    <div class="mb-3">
                        <label class="form-label" for="mediaTitle">Title</label>
                        <input type="text" class="form-control" id="mediaTitle" name="title" maxlength="150"
                               placeholder="<?= $isVideo ? 'Welcome to Two Brothers Refrigeration' : 'e.g. Split unit service in Sinkor' ?>">
                    </div>
                    <?php if (!$isVideo): ?>
                        <div class="mb-3">
                            <label class="form-label" for="mediaCaption">Caption <span class="text-secondary fw-normal">(optional)</span></label>
                            <input type="text" class="form-control" id="mediaCaption" name="caption" maxlength="255">
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label" for="mediaPoster">Cover image <span class="text-secondary fw-normal">(optional)</span></label>
                            <input type="file" class="form-control" id="mediaPoster" name="poster" accept="<?= e(acceptAttr(IMAGE_TYPES)) ?>">
                            <div class="form-text">Shown before the video plays. Without one, the default cover is used.</div>
                        </div>
                    <?php endif; ?>
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-upload"></i> Upload &amp; publish</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="alert alert-secondary small mt-3 mb-0">
            <i class="bi bi-info-circle"></i>
            The server accepts uploads up to <?= e(ini_get('upload_max_filesize')) ?> per file.
            <?php if ($isVideo): ?>For a one-minute video, export at 720p to stay well inside the limit.<?php endif; ?>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card" data-aos="fade-up" data-aos-delay="80">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-<?= $tabIcon ?> me-1"></i> <?= e($tabLabel) ?> on the home page</span>
                <span class="small text-secondary fw-normal"><?= count($items) ?> uploaded</span>
            </div>
            <div class="card-body">
                <?php if (!$items): ?>
                    <div class="empty-state py-4">
                        <span class="icon-tile"><i class="bi bi-<?= $tabIcon ?>"></i></span>
                        <h3>Nothing uploaded yet</h3>
                        <p class="small mb-3">
                            The home page is currently using the built-in
                            <?= $isVideo ? 'welcome video' : 'illustrations' ?>. Upload your own to replace them.
                        </p>
                        <?php if ($isVideo): ?>
                            <video class="rounded-3 w-100" style="max-width:520px" controls preload="metadata"
                                   poster="<?= asset('assets/media/welcome-poster.jpg') ?>">
                                <source src="<?= asset('assets/media/welcome.webm') ?>" type="video/webm">
                            </video>
                            <div class="small text-secondary mt-2">Built-in welcome video &middot; 1:00</div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="media-grid">
                        <?php foreach ($items as $m): $on = (int) $m['status'] === 1; ?>
                            <div class="media-tile<?= $on ? '' : ' is-off' ?>">
                                <?php if ($isVideo): ?>
                                    <div class="media-thumb">
                                        <video controls preload="metadata"
                                               <?= $m['posterstored'] ? 'poster="' . e(mediaUrl($m['posterstored'])) . '"' : '' ?>>
                                            <source src="<?= e(mediaUrl($m['storedname'])) ?>" type="<?= e($m['mimetype']) ?>">
                                        </video>
                                    </div>
                                <?php else: ?>
                                    <a class="media-thumb d-block" href="<?= e(mediaUrl($m['storedname'])) ?>" target="_blank" rel="noopener"
                                       style="background-image:url('<?= e(mediaUrl($m['storedname'])) ?>')" aria-label="Open <?= e($m['title']) ?>">
                                        <span class="soft-badge <?= $on ? 'success' : '' ?>"><?= $on ? 'Live' : 'Hidden' ?></span>
                                    </a>
                                <?php endif; ?>
                                <div class="media-body">
                                    <form method="post" class="d-flex flex-column gap-2">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="save">
                                        <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                        <input class="form-control form-control-sm fw-semibold" name="title" value="<?= e($m['title']) ?>"
                                               maxlength="150" aria-label="Title">
                                        <?php if (!$isVideo): ?>
                                            <input class="form-control form-control-sm" name="caption" value="<?= e($m['caption'] ?? '') ?>"
                                                   maxlength="255" placeholder="Caption" aria-label="Caption">
                                        <?php endif; ?>
                                        <div class="d-flex gap-2 align-items-center">
                                            <label class="small text-secondary" for="ord<?= (int) $m['id'] ?>">Order</label>
                                            <input class="form-control form-control-sm" style="width:4.5rem" type="number" min="0"
                                                   id="ord<?= (int) $m['id'] ?>" name="sortorder" value="<?= (int) $m['sortorder'] ?>">
                                            <button class="btn btn-sm btn-outline-primary ms-auto" type="submit">Save</button>
                                        </div>
                                    </form>
                                    <div class="d-flex gap-2 mt-auto pt-1">
                                        <form method="post" class="flex-grow-1">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                            <button class="btn btn-sm btn-outline-secondary w-100" type="submit">
                                                <i class="bi bi-eye<?= $on ? '-slash' : '' ?>"></i> <?= $on ? 'Hide' : 'Show' ?>
                                            </button>
                                        </form>
                                        <form method="post">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                            <button class="btn btn-sm btn-outline-secondary text-danger" type="submit"
                                                    data-confirm="Delete &quot;<?= e($m['title']) ?>&quot; permanently?" aria-label="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="small text-secondary"><?= e(fmtBytes((int) $m['filesize'])) ?> &middot; <?= e(fmtDate($m['uploaddate'])) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
