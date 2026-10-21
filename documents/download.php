<?php
/**
 * Deliver an uploaded document to a signed-in user who is allowed to see it.
 * ?id=<document id>[&inline=1] — inline=1 opens images and PDFs in the browser.
 */
require_once dirname(__DIR__) . '/includes/uploads.php';

if (!isLoggedIn()) {
    flashError('Please sign in to open that document.');
    redirect('auth/login.php');
}

$doc = findDocument(getInt('id'));

if ($doc === null || !canAccessDocument($doc)) {
    if ($doc !== null) {
        logActivity((string) currentRole(), currentUserId(), 'document_denied', 'Document #' . (int) $doc['id']);
    }
    http_response_code(404);
    flashError('That document could not be found, or you do not have access to it.');
    redirect(currentRole() . '/documents.php');
}

$path = DOC_DIR . DIRECTORY_SEPARATOR . $doc['storedname'];
if (!is_file($path)) {
    http_response_code(404);
    flashError('The file for "' . $doc['title'] . '" is missing from the server.');
    redirect(currentRole() . '/documents.php');
}

$viewable = str_starts_with($doc['mimetype'], 'image/') || $doc['mimetype'] === 'application/pdf';
$inline   = $viewable && getInt('inline') === 1;

// The original name is sent in both the plain and RFC 5987 forms so that
// names with spaces or non-ASCII characters survive the download.
$fallback = preg_replace('/[^A-Za-z0-9._-]+/', '_', $doc['originalname']) ?: 'document';

header('Content-Type: ' . $doc['mimetype']);
header('Content-Length: ' . (string) filesize($path));
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment')
     . '; filename="' . $fallback . '"; filename*=UTF-8\'\'' . rawurlencode($doc['originalname']));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=0, must-revalidate');

readfile($path);
exit;
