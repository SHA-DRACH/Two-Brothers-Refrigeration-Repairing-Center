<?php
/**
 * Documents dashboard shared by the three roles.
 * The including page has already called requireRole() and set $activeMenu.
 *
 *   Administrator: every document; upload general files (optionally shared
 *                  with one customer or technician) or files on any request.
 *   Technician:    own uploads and files on the requests assigned to them.
 *   Customer:      own uploads, files on their own requests (except staff-only
 *                  files) and files the centre has shared with them.
 */
require_once __DIR__ . '/uploads.php';

$role = (string) currentRole();
$uid  = currentUserId();

/** The requests this user may attach a file to: [id => label]. */
$attachable = match ($role) {
    'admin' => fetchAll(
        'SELECT r.id, r.servicenumber, u.fullname FROM tblrequest r JOIN tblusers u ON u.id = r.userid
          ORDER BY r.requestdate DESC LIMIT 300'),
    'technician' => fetchAll(
        'SELECT r.id, r.servicenumber, u.fullname FROM tblrequest r
           JOIN tblassignment a ON a.requestid = r.id JOIN tblusers u ON u.id = r.userid
          WHERE a.technicianid = ? ORDER BY r.requestdate DESC', [$uid]),
    default => fetchAll(
        'SELECT r.id, r.servicenumber, s.servicetype AS fullname FROM tblrequest r
           LEFT JOIN tblservicetype s ON s.id = r.servicetypeid
          WHERE r.userid = ? ORDER BY r.requestdate DESC', [$uid]),
};
$attachOptions = [];
foreach ($attachable as $a) {
    $attachOptions[(int) $a['id']] = $a['servicenumber'] . ' — ' . ($a['fullname'] ?? 'Service');
}

/** Only return to a page inside this role's own area. */
$safeReturn = static function (string $path) use ($role): string {
    $path = ltrim($path, '/');
    return (str_starts_with($path, $role . '/') && !str_contains($path, '..') && preg_match('/^[a-z\/\-]+\.php(\?[a-z]+=\d+)?$/', $path))
        ? $path : $role . '/documents.php';
};

if (isPost()) {
    requireCsrf();
    $return = $safeReturn(post('return'));

    if (post('action') === 'delete') {
        $error = handleDocumentDelete(postInt('id'));
        $error ? flashError($error) : flashSuccess('The document has been deleted.');
        redirect($return);
    }

    if (post('action') === 'upload') {
        $context   = [];
        $requestId = postInt('requestid');
        if ($requestId > 0) {
            if (!array_key_exists($requestId, $attachOptions) && $role !== 'admin') {
                flashError('You cannot attach a file to that service request.');
                redirect($return);
            }
            if ($role === 'admin' && countRows('SELECT COUNT(*) FROM tblrequest WHERE id = ?', [$requestId]) === 0) {
                flashError('That service request no longer exists.');
                redirect($return);
            }
            $context['requestid'] = $requestId;
        } elseif ($role === 'admin' && preg_match('/^(customer|technician):(\d+)$/', post('shareto'), $m)) {
            $table = $m[1] === 'customer' ? 'tblusers' : 'tbltechnician';
            if (countRows("SELECT COUNT(*) FROM `$table` WHERE id = ?", [(int) $m[2]]) > 0) {
                $context['sharedrole'] = $m[1];
                $context['sharedid']   = (int) $m[2];
            }
        }

        $error = handleDocumentUpload($context);
        $error ? flashError($error) : flashSuccess('Your document has been uploaded.');
        redirect($return);
    }
}

/* ------------------------------ Listing ------------------------------ */
$filters = [
    'category'     => get('category'),
    'term'         => get('q'),
    'mine'         => get('scope') === 'mine',
    'uploaderrole' => in_array(get('from'), ['admin', 'technician', 'customer'], true) ? get('from') : '',
];
$docs = visibleDocuments(null, $filters);
$all  = visibleDocuments(null, [], 1000);

$stats = [
    'total'    => count($all),
    'mine'     => count(array_filter($all, static fn($d) => $d['uploaderrole'] === $role && (int) $d['uploaderid'] === $uid)),
    'linked'   => count(array_filter($all, static fn($d) => $d['requestid'] !== null)),
    'bytes'    => array_sum(array_map(static fn($d) => (int) $d['filesize'], $all)),
];
$categories = array_values(array_unique(array_merge(
    DOC_CATEGORIES[$role] ?? [],
    array_map(static fn($d) => $d['category'], $all)
)));

$shareTo = null;
if ($role === 'admin') {
    $shareTo = [
        'customers'   => array_column(fetchAll('SELECT id, fullname FROM tblusers ORDER BY fullname'), 'fullname', 'id'),
        'technicians' => array_column(fetchAll('SELECT id, techname FROM tbltechnician ORDER BY techname'), 'techname', 'id'),
    ];
}

$intro = match ($role) {
    'admin'      => 'Every file in the system: customer uploads, technicians\' service reports and the centre\'s own documents.',
    'technician' => 'Service reports, photos and receipts for the jobs assigned to you.',
    default      => 'Warranty cards, receipts and photos of your units, plus documents the centre has shared with you.',
};
$pageSubtitle = $intro;

include __DIR__ . '/panel-header.php';
?>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['Documents available', $stats['total'],  'folder2-open',   'primary'],
        ['Uploaded by you',     $stats['mine'],   'cloud-arrow-up', 'info'],
        ['Linked to a request', $stats['linked'], 'link-45deg',     'violet'],
        ['Storage used',        fmtBytes($stats['bytes']), 'hdd',   'success'],
    ] as $i => [$label, $value, $icon, $tone]): ?>
        <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="stat-icon tone-<?= $tone ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                    <div><div class="stat-value"><?= e((string) $value) ?></div><div class="stat-label"><?= e($label) ?></div></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-4 order-xl-2">
        <div class="card" data-aos="fade-left" id="upload">
            <div class="card-header"><i class="bi bi-cloud-arrow-up me-1"></i> Upload a document</div>
            <div class="card-body">
                <?php
                $uploadRequests = $attachOptions;
                $uploadCompact  = true;
                $uploadShareTo  = $shareTo;
                include __DIR__ . '/_document-upload-form.php';
                ?>
            </div>
        </div>
        <?php if ($role === 'customer'): ?>
            <div class="alert alert-info small mt-3 mb-0">
                <i class="bi bi-shield-lock"></i> Files you upload are visible only to you, the centre&rsquo;s administrators and
                the technician assigned to the request you attach them to.
            </div>
        <?php endif; ?>
    </div>

    <div class="col-xl-8 order-xl-1">
        <div class="card" data-aos="fade-up">
            <div class="card-header">
                <form method="get" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="search" class="form-control" name="q" value="<?= e($filters['term']) ?>"
                                   placeholder="Title, file name or service no." aria-label="Search documents">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <select class="form-select form-select-sm" name="category" aria-label="Category">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $c): ?>
                                <option<?= $filters['category'] === $c ? ' selected' : '' ?>><?= e($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <?php if ($role === 'admin'): ?>
                            <select class="form-select form-select-sm" name="from" aria-label="Uploaded by">
                                <option value="">Anyone</option>
                                <?php foreach (['admin' => 'Admins', 'technician' => 'Technicians', 'customer' => 'Customers'] as $k => $v): ?>
                                    <option value="<?= $k ?>"<?= $filters['uploaderrole'] === $k ? ' selected' : '' ?>><?= $v ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <select class="form-select form-select-sm" name="scope" aria-label="Whose files">
                                <option value="">All visible</option>
                                <option value="mine"<?= $filters['mine'] ? ' selected' : '' ?>>My uploads</option>
                            </select>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-sm btn-primary" type="submit">Filter</button>
                    </div>
                </form>
            </div>
            <?php
            $docReturn = $role . '/documents.php';
            include __DIR__ . '/_document-list.php';
            ?>
            <?php if (array_filter($filters)): ?>
                <div class="card-footer small d-flex justify-content-between">
                    <span class="text-secondary"><?= count($docs) ?> matching document<?= count($docs) === 1 ? '' : 's' ?></span>
                    <a href="<?= url($role . '/documents.php') ?>">Clear filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/panel-footer.php'; ?>
