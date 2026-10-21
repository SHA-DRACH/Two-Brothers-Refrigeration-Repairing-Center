<?php
/**
 * File uploads: service documents and home-page media.
 *
 * Every upload is checked three ways before it is kept — the size, the
 * file extension, and the MIME type PHP detects from the file's actual
 * content (finfo), which must agree with the extension. The file is then
 * stored under a random name, so a user can neither choose the name on
 * disk nor overwrite another file. Documents live in uploads/documents,
 * which the web server refuses to serve directly; they are delivered only
 * by documents/download.php after canAccessDocument() has approved the
 * request (Section 4.10 of the project report).
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

const DOC_DIR   = APP_ROOT . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'documents';
const MEDIA_DIR = APP_ROOT . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'media';

const DOC_MAX_BYTES   = 10 * 1024 * 1024;   // 10 MB per document
const IMAGE_MAX_BYTES = 8 * 1024 * 1024;    // 8 MB per home-page image
const VIDEO_MAX_BYTES = 38 * 1024 * 1024;   // just under XAMPP's 40 MB post_max_size

/** Extension => MIME types accepted for that extension. */
const DOC_TYPES = [
    'pdf'  => ['application/pdf'],
    'doc'  => ['application/msword', 'application/vnd.ms-office', 'application/octet-stream'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xls'  => ['application/vnd.ms-excel', 'application/vnd.ms-office', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'csv'  => ['text/csv', 'text/plain', 'application/csv'],
    'txt'  => ['text/plain'],
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'webp' => ['image/webp'],
];

const IMAGE_TYPES = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'webp' => ['image/webp'],
];

const VIDEO_TYPES = [
    'mp4'  => ['video/mp4'],
    'webm' => ['video/webm', 'audio/webm'],
];

/** Document categories offered to each role. */
const DOC_CATEGORIES = [
    'customer'   => ['Warranty card', 'Purchase receipt', 'Photo of unit or fault', 'Previous service record', 'Identification', 'Other'],
    'technician' => ['Service report', 'Photo of work', 'Parts receipt', 'Inspection checklist', 'Other'],
    'admin'      => ['Invoice', 'Quotation', 'Service agreement', 'Company policy', 'Training material', 'Report', 'Other'],
];

/** The accept="" attribute for a file input. */
function acceptAttr(array $types): string
{
    return implode(',', array_map(static fn($ext) => '.' . $ext, array_keys($types)));
}

/** Human-readable file size. */
function fmtBytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 1) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 0) . ' KB';
    }
    return $bytes . ' B';
}

/** Bootstrap icon name for a stored MIME type. */
function fileIcon(string $mime): string
{
    return match (true) {
        str_starts_with($mime, 'image/')                     => 'file-earmark-image',
        str_starts_with($mime, 'video/')                     => 'file-earmark-play',
        $mime === 'application/pdf'                          => 'file-earmark-pdf',
        str_contains($mime, 'word') || $mime === 'application/msword' => 'file-earmark-word',
        str_contains($mime, 'sheet') || str_contains($mime, 'excel') || $mime === 'text/csv' => 'file-earmark-spreadsheet',
        default                                              => 'file-earmark-text',
    };
}

/** Message for a PHP upload error code. */
function uploadErrorMessage(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file is larger than the server allows.',
        UPLOAD_ERR_PARTIAL                        => 'The file was only partly received. Please try again.',
        UPLOAD_ERR_NO_FILE                        => 'Please choose a file to upload.',
        default                                   => 'The file could not be received by the server.',
    };
}

/**
 * Validate one entry of $_FILES and move it into $dir under a random name.
 *
 * @return array{stored:string, original:string, mime:string, size:int}|string
 *         the stored file's details, or an error message
 */
function storeUpload(?array $file, string $dir, array $types, int $maxBytes): array|string
{
    if ($file === null || !isset($file['error']) || is_array($file['error'])) {
        return 'Please choose a file to upload.';
    }
    if ((int) $file['error'] !== UPLOAD_ERR_OK) {
        return uploadErrorMessage((int) $file['error']);
    }
    if (!is_uploaded_file((string) $file['tmp_name'])) {
        return 'The upload could not be verified.';
    }

    $size = (int) $file['size'];
    if ($size <= 0) {
        return 'The file is empty.';
    }
    if ($size > $maxBytes) {
        return 'The file is too large. The limit is ' . fmtBytes($maxBytes) . '.';
    }

    $original = basename(str_replace('\\', '/', (string) $file['name']));
    $ext      = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!array_key_exists($ext, $types)) {
        return 'That type of file is not accepted. Allowed: ' . strtoupper(implode(', ', array_keys($types))) . '.';
    }

    $mime = (string) (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
    if (!in_array($mime, $types[$ext], true)) {
        return 'The file\'s content does not match its .' . $ext . ' extension.';
    }

    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        return 'The upload folder is not available. Please contact the administrator.';
    }

    $stored = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file((string) $file['tmp_name'], $dir . DIRECTORY_SEPARATOR . $stored)) {
        return 'The file could not be saved. Please contact the administrator.';
    }

    // Record the generic type for Office files that finfo reports as zip/octet-stream.
    $mime = match ($ext) {
        'docx'  => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xlsx'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'doc'   => 'application/msword',
        'xls'   => 'application/vnd.ms-excel',
        'csv'   => 'text/csv',
        'webm'  => 'video/webm',
        default => $mime,
    };

    return ['stored' => $stored, 'original' => mb_substr($original, 0, 255), 'mime' => $mime, 'size' => $size];
}

/** Remove a stored file, ignoring names that do not look like ours. */
function deleteStoredFile(string $dir, ?string $stored): void
{
    if ($stored !== null && preg_match('/^[a-f0-9]{32}\.[a-z0-9]{2,5}$/', $stored) === 1) {
        $path = $dir . DIRECTORY_SEPARATOR . $stored;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

/* ================================================================== *
 * DOCUMENTS
 * ================================================================== */

/** One document joined with its request, or null. */
function findDocument(int $id): ?array
{
    return fetchOne(
        'SELECT d.*, r.servicenumber, r.userid AS requestowner, a.technicianid AS requesttech
           FROM tbldocuments d
           LEFT JOIN tblrequest r    ON r.id = d.requestid
           LEFT JOIN tblassignment a ON a.requestid = d.requestid
          WHERE d.id = ?',
        [$id]
    );
}

/**
 * Who may see a document:
 *  - administrators: every document;
 *  - the uploader: always;
 *  - on a request: its customer (unless the file is internal) and the
 *    technician currently assigned to it;
 *  - a general file shared with one named customer or technician: that account.
 */
function canAccessDocument(array $doc): bool
{
    $role = currentRole();
    $uid  = currentUserId();

    if ($role === 'admin') {
        return true;
    }
    if ($doc['uploaderrole'] === $role && (int) $doc['uploaderid'] === $uid) {
        return true;
    }
    if ($doc['requestid'] !== null) {
        if ($role === 'customer') {
            return (int) $doc['requestowner'] === $uid && (int) $doc['internal'] === 0;
        }
        if ($role === 'technician') {
            return (int) $doc['requesttech'] === $uid;
        }
        return false;
    }
    return $doc['sharedrole'] === $role && (int) $doc['sharedid'] === $uid;
}

/** The uploader and administrators may delete; nobody else. */
function canDeleteDocument(array $doc): bool
{
    return currentRole() === 'admin'
        || ($doc['uploaderrole'] === currentRole() && (int) $doc['uploaderid'] === currentUserId());
}

/**
 * Documents visible to the signed-in user, newest first.
 * $requestId limits the list to one request; $filters may carry
 * 'category', 'term' and 'mine' (only files this user uploaded).
 */
function visibleDocuments(?int $requestId = null, array $filters = [], int $limit = 200): array
{
    $role = currentRole();
    $uid  = currentUserId();

    $where  = [];
    $params = [];

    if ($role === 'customer') {
        $where[] = '((d.uploaderrole = \'customer\' AND d.uploaderid = ?)
                     OR (d.requestid IS NOT NULL AND r.userid = ? AND d.internal = 0)
                     OR (d.requestid IS NULL AND d.sharedrole = \'customer\' AND d.sharedid = ?))';
        array_push($params, $uid, $uid, $uid);
    } elseif ($role === 'technician') {
        $where[] = '((d.uploaderrole = \'technician\' AND d.uploaderid = ?)
                     OR (d.requestid IS NOT NULL AND a.technicianid = ?)
                     OR (d.requestid IS NULL AND d.sharedrole = \'technician\' AND d.sharedid = ?))';
        array_push($params, $uid, $uid, $uid);
    } elseif ($role !== 'admin') {
        return [];
    }

    if ($requestId !== null) {
        $where[]  = 'd.requestid = ?';
        $params[] = $requestId;
    }
    if (!empty($filters['category'])) {
        $where[]  = 'd.category = ?';
        $params[] = $filters['category'];
    }
    if (!empty($filters['term'])) {
        $where[]  = '(d.title LIKE ? OR d.originalname LIKE ? OR r.servicenumber LIKE ?)';
        $like     = '%' . $filters['term'] . '%';
        array_push($params, $like, $like, $like);
    }
    if (!empty($filters['mine'])) {
        $where[]  = 'd.uploaderrole = ? AND d.uploaderid = ?';
        array_push($params, $role, $uid);
    }
    if (!empty($filters['uploaderrole'])) {
        $where[]  = 'd.uploaderrole = ?';
        $params[] = $filters['uploaderrole'];
    }

    $sql = 'SELECT d.*, r.servicenumber,
                   COALESCE(ad.adminname, te.techname, us.fullname) AS uploadername
              FROM tbldocuments d
              LEFT JOIN tblrequest r     ON r.id = d.requestid
              LEFT JOIN tblassignment a  ON a.requestid = d.requestid
              LEFT JOIN tbladmin ad      ON d.uploaderrole = \'admin\'      AND ad.id = d.uploaderid
              LEFT JOIN tbltechnician te ON d.uploaderrole = \'technician\' AND te.id = d.uploaderid
              LEFT JOIN tblusers us      ON d.uploaderrole = \'customer\'   AND us.id = d.uploaderid'
         . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
         . ' ORDER BY d.uploaddate DESC, d.id DESC LIMIT ' . max(1, $limit);

    return fetchAll($sql, $params);
}

/**
 * Handle the shared "upload a document" form. Returns an error message or
 * null on success. $context carries 'requestid' (already authorised by the
 * caller), and for administrators optionally 'sharedrole'/'sharedid'.
 */
function handleDocumentUpload(array $context = []): ?string
{
    $role  = (string) currentRole();
    $title = post('title');
    $cat   = post('category', 'Other');

    if (!in_array($cat, DOC_CATEGORIES[$role] ?? ['Other'], true)) {
        $cat = 'Other';
    }

    $result = storeUpload($_FILES['document'] ?? null, DOC_DIR, DOC_TYPES, DOC_MAX_BYTES);
    if (is_string($result)) {
        return $result;
    }

    if ($title === '') {
        $title = pathinfo($result['original'], PATHINFO_FILENAME);
    }

    q('INSERT INTO tbldocuments
         (title, category, description, originalname, storedname, mimetype, filesize,
          requestid, uploaderrole, uploaderid, sharedrole, sharedid, internal)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
      [
          mb_substr($title, 0, 150), $cat, mb_substr(post('description'), 0, 255) ?: null,
          $result['original'], $result['stored'], $result['mime'], $result['size'],
          $context['requestid'] ?? null, $role, currentUserId(),
          $context['sharedrole'] ?? null, $context['sharedid'] ?? null,
          $role !== 'customer' && post('internal') === '1' ? 1 : 0,
      ]);

    logActivity($role, currentUserId(), 'document_upload',
        $result['original'] . (isset($context['requestid']) ? ' (request #' . $context['requestid'] . ')' : ''));

    return null;
}

/** Delete a document the current user is allowed to delete. Returns an error or null. */
function handleDocumentDelete(int $docId): ?string
{
    $doc = findDocument($docId);
    if ($doc === null || !canAccessDocument($doc) || !canDeleteDocument($doc)) {
        return 'That document could not be deleted.';
    }
    q('DELETE FROM tbldocuments WHERE id = ?', [$docId]);
    deleteStoredFile(DOC_DIR, $doc['storedname']);
    logActivity((string) currentRole(), currentUserId(), 'document_delete', (string) $doc['originalname']);
    return null;
}

/* ================================================================== *
 * HOME-PAGE MEDIA
 * ================================================================== */

/** Active media of one kind, in display order. Empty if the table is absent. */
function activeMedia(string $kind, int $limit = 12): array
{
    try {
        return fetchAll(
            'SELECT * FROM tblmedia WHERE kind = ? AND status = 1
              ORDER BY sortorder, id DESC LIMIT ' . max(1, $limit),
            [$kind]
        );
    } catch (Throwable) {
        return [];
    }
}

/** Public URL of an uploaded media file. */
function mediaUrl(string $stored): string
{
    return url('uploads/media/' . rawurlencode($stored));
}

/* ================================================================== *
 * PAST CONTRACTS
 * ================================================================== */

const CONTRACT_SECTORS = ['Residential', 'Commercial', 'Hospitality', 'Healthcare', 'Education', 'Government', 'Industrial', 'Other'];

/**
 * Contracts with their images attached as ['images' => [...]].
 * $publicOnly limits the result to contracts marked visible.
 */
function contractsWithImages(bool $publicOnly = true, int $limit = 100, string $sector = ''): array
{
    try {
        $where  = [];
        $params = [];
        if ($publicOnly) {
            $where[] = 'c.status = 1';
        }
        if ($sector !== '') {
            $where[]  = 'c.sector = ?';
            $params[] = $sector;
        }
        $contracts = fetchAll(
            'SELECT c.* FROM tblcontracts c' . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
          . ' ORDER BY c.sortorder, c.completiondate DESC, c.id DESC LIMIT ' . max(1, $limit),
            $params
        );
        if (!$contracts) {
            return [];
        }
        $ids    = array_map(static fn($c) => (int) $c['id'], $contracts);
        $images = fetchAll(
            'SELECT * FROM tblcontractimages WHERE contractid IN (' . implode(',', $ids) . ')
              ORDER BY sortorder, id'
        );
        $byContract = [];
        foreach ($images as $img) {
            $byContract[(int) $img['contractid']][] = $img;
        }
        foreach ($contracts as &$c) {
            $c['images'] = $byContract[(int) $c['id']] ?? [];
        }
        unset($c);
        return $contracts;
    } catch (Throwable) {
        return [];   // tables absent on installations predating this feature
    }
}

/**
 * Re-shape $_FILES['images'] (a multiple file input) into a list of
 * single-file arrays that storeUpload() accepts.
 */
function uploadedFileList(string $field): array
{
    $f = $_FILES[$field] ?? null;
    if (!$f || !is_array($f['name'])) {
        return $f ? [$f] : [];
    }
    $list = [];
    foreach (array_keys($f['name']) as $i) {
        if ((int) $f['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $list[] = ['name' => $f['name'][$i], 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i],
                   'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $list;
}

/* ================================================================== *
 * PROFILE PICTURES (administrators)
 * ================================================================== */

const AVATAR_DIR       = APP_ROOT . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
const AVATAR_MAX_BYTES = 3 * 1024 * 1024;   // 3 MB

/** Public URL of a stored profile picture. */
function avatarUrl(string $stored): string
{
    return url('uploads/avatars/' . rawurlencode($stored));
}
