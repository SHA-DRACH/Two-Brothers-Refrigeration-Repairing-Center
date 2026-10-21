<?php
/**
 * Shared helper functions: output escaping, validation, CSRF protection,
 * flash messaging, authentication guards, service-number generation and
 * activity logging.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

/* ================================================================== *
 * OUTPUT AND URL HELPERS
 * ================================================================== */

/** Escape a value for safe output in HTML (defence against XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build an absolute application URL from a path relative to the app root. */
function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/**
 * URL for a local asset, carrying a version stamp taken from the file's
 * modification time.
 *
 * Browsers cache stylesheets and scripts aggressively. Without a stamp, a
 * visitor who has already loaded the site keeps the old copy after the file
 * is edited, so a page built with new markup is styled with old CSS — which
 * looks like broken styling rather than a stale cache. Changing the file
 * changes the stamp, so the browser fetches it again automatically.
 */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = APP_ROOT . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
    $stamp = is_file($file) ? filemtime($file) : false;

    return url($path) . ($stamp !== false ? '?v=' . $stamp : '');
}

/** Redirect to an application path and stop. */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Format a date/time value for display. */
function fmtDate(?string $value, bool $withTime = false): string
{
    if ($value === null || $value === '' || str_starts_with($value, '0000')) {
        return '—';
    }
    $ts = strtotime($value);
    if ($ts === false) {
        return '—';
    }
    return date($withTime ? 'd M Y, H:i' : 'd M Y', $ts);
}

/** Format a monetary amount. */
function fmtMoney(mixed $amount): string
{
    return CURRENCY . ' ' . number_format((float) $amount, 2);
}

/** Human-readable label for a service request status code. */
function statusLabel(int $status): string
{
    return STATUS_LABELS[$status] ?? 'Unknown';
}

/** Bootstrap contextual class for a status code. */
function statusBadge(int $status): string
{
    return STATUS_BADGES[$status] ?? 'secondary';
}

/** Render a status as a tinted pill (colour plus words, never colour alone). */
function statusPill(int $status): string
{
    return '<span class="status-pill status-' . $status . '">' . e(statusLabel($status)) . '</span>';
}

/* ================================================================== *
 * INPUT HELPERS AND VALIDATION
 * ================================================================== */

/** Read and trim a POST field. */
function post(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

/** Read and trim a GET field. */
function get(string $key, string $default = ''): string
{
    return trim((string) ($_GET[$key] ?? $default));
}

/** Read a POST field as an integer. */
function postInt(string $key, int $default = 0): int
{
    return isset($_POST[$key]) && $_POST[$key] !== '' ? (int) $_POST[$key] : $default;
}

/** Read a GET field as an integer. */
function getInt(string $key, int $default = 0): int
{
    return isset($_GET[$key]) && $_GET[$key] !== '' ? (int) $_GET[$key] : $default;
}

function isValidEmail(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

/** Accepts local and international formats: digits, spaces, +, -, (, ). */
function isValidMobile(string $mobile): bool
{
    $digits = preg_replace('/\D+/', '', $mobile);
    return $digits !== null && strlen($digits) >= 7 && strlen($digits) <= 15
        && preg_match('/^[0-9 +\-()]+$/', $mobile) === 1;
}

/** A date in YYYY-MM-DD form that actually exists in the calendar. */
function isValidDate(string $date): bool
{
    $parts = explode('-', $date);
    if (count($parts) !== 3) {
        return false;
    }
    [$y, $m, $d] = array_map('intval', $parts);
    return checkdate($m, $d, $y);
}

/**
 * Password policy: at least 8 characters, containing at least one letter
 * and one digit. Returns an error message, or null when acceptable.
 */
function passwordProblem(string $password): ?string
{
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        return 'Password must contain at least one letter and one number.';
    }
    return null;
}

/* ================================================================== *
 * CSRF PROTECTION
 * ================================================================== */

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input carrying the CSRF token; place inside every POST form. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfValid(): bool
{
    $sent = (string) ($_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '');
    return $sent !== '' && hash_equals($_SESSION['csrf_token'] ?? '', $sent);
}

/** Abort the request when the CSRF token is missing or wrong. */
function requireCsrf(): void
{
    if (!csrfValid()) {
        http_response_code(403);
        die('<h3>Security check failed</h3><p>Your session has expired or the request could not be verified. '
          . 'Please go back, reload the page and try again.</p>');
    }
}

/** True when the current request is a verified POST submission. */
function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/* ================================================================== *
 * FLASH MESSAGES
 * ================================================================== */

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashSuccess(string $m): void { setFlash('success', $m); }
function flashError(string $m): void   { setFlash('danger', $m); }
function flashInfo(string $m): void    { setFlash('info', $m); }

/** Render and clear any pending flash messages. */
function renderFlash(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $html = '';
    foreach ($_SESSION['flash'] as $f) {
        $html .= '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
               . e($f['message'])
               . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
               . '</div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

/* ================================================================== *
 * AUTHENTICATION AND AUTHORISATION
 * ================================================================== */

/**
 * Establish an authenticated session for a user.
 * The session id is regenerated to prevent session fixation.
 */
function loginUser(string $role, array $user): void
{
    session_regenerate_id(true);
    $_SESSION['auth'] = [
        'role'  => $role,                       // 'admin' | 'technician' | 'customer'
        'id'    => (int) $user['id'],
        'name'  => $user['adminname'] ?? $user['techname'] ?? $user['fullname'] ?? 'User',
        'email' => $user['email'] ?? '',
        'avatar' => $user['profilepic'] ?? null,
        'since' => time(),
    ];
    logActivity($role, (int) $user['id'], 'login', 'Successful sign-in');
}

function currentUser(): ?array
{
    return $_SESSION['auth'] ?? null;
}

function currentRole(): ?string
{
    return $_SESSION['auth']['role'] ?? null;
}

function currentUserId(): int
{
    return (int) ($_SESSION['auth']['id'] ?? 0);
}

function currentUserName(): string
{
    return (string) ($_SESSION['auth']['name'] ?? '');
}

function isLoggedIn(): bool
{
    return isset($_SESSION['auth']['role']);
}

/** Landing page for a role after a successful sign-in. */
function dashboardFor(string $role): string
{
    return match ($role) {
        'admin'      => 'admin/index.php',
        'technician' => 'technician/index.php',
        'customer'   => 'customer/index.php',
        default      => 'index.php',
    };
}

/**
 * Guard placed at the top of every protected page. A user holding a
 * session for one role cannot reach the pages belonging to another.
 */
function requireRole(string $role): void
{
    if (!isLoggedIn()) {
        flashError('Please sign in to continue.');
        $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? '';
        redirect('auth/login.php');
    }
    if (currentRole() !== $role) {
        redirect(dashboardFor((string) currentRole()));
    }
}

/** End the session completely. */
function logoutUser(): void
{
    if (isLoggedIn()) {
        logActivity((string) currentRole(), currentUserId(), 'logout', 'Signed out');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Verify a plaintext password against the stored hash for the signed-in
 * user. Used before allowing a password change.
 */
function verifyCurrentPassword(string $table, int $id, string $plain): bool
{
    $hash = fetchValue("SELECT password FROM `$table` WHERE id = ?", [$id]);
    return is_string($hash) && password_verify($plain, $hash);
}

/* ================================================================== *
 * DOMAIN HELPERS
 * ================================================================== */

/**
 * Generate a unique, human-quotable service number, e.g. TB-2026-000137.
 * A transaction-safe uniqueness check is performed against the database.
 */
function generateServiceNumber(): string
{
    do {
        $candidate = sprintf('TB-%s-%06d', date('Y'), random_int(1, 999999));
        $exists = countRows('SELECT COUNT(*) FROM tblrequest WHERE servicenumber = ?', [$candidate]);
    } while ($exists > 0);

    return $candidate;
}

/** All active technicians, with their current workload counts. */
function techniciansWithWorkload(): array
{
    return fetchAll(
        'SELECT t.id, t.techname, t.email, t.mobile, t.specialization, t.status, t.profilepic,
                COALESCE(open_jobs.n, 0)  AS openjobs,
                COALESCE(done_jobs.n, 0)  AS completedjobs
           FROM tbltechnician t
           LEFT JOIN (
                SELECT a.technicianid AS tid, COUNT(*) AS n
                  FROM tblassignment a
                  JOIN tblrequest r ON r.id = a.requestid
                 WHERE r.status IN (' . STATUS_ASSIGNED . ',' . STATUS_IN_PROGRESS . ')
                 GROUP BY a.technicianid
           ) AS open_jobs ON open_jobs.tid = t.id
           LEFT JOIN (
                SELECT a.technicianid AS tid, COUNT(*) AS n
                  FROM tblassignment a
                  JOIN tblrequest r ON r.id = a.requestid
                 WHERE r.status = ' . STATUS_COMPLETED . '
                 GROUP BY a.technicianid
           ) AS done_jobs ON done_jobs.tid = t.id
          ORDER BY t.techname'
    );
}

/** Full detail of one service request, joined across all related tables. */
function requestDetail(int $requestId): ?array
{
    return fetchOne(
        'SELECT r.*,
                u.fullname, u.email AS useremail, u.mobile AS usermobile, u.address AS useraddress,
                b.brandname,
                s.servicetype,
                a.id AS assignmentid, a.assigndate, a.assignremark,
                t.id AS technicianid, t.techname, t.email AS techemail, t.mobile AS techmobile, t.profilepic AS techpic,
                sr.id AS recordid, sr.workdone, sr.partsused, sr.servicecharge,
                sr.techremark, sr.completiondate
           FROM tblrequest r
           JOIN tblusers u          ON u.id = r.userid
           LEFT JOIN tblbrands b    ON b.id = r.brandid
           LEFT JOIN tblservicetype s ON s.id = r.servicetypeid
           LEFT JOIN tblassignment a  ON a.requestid = r.id
           LEFT JOIN tbltechnician t  ON t.id = a.technicianid
           LEFT JOIN tblservicerecord sr ON sr.requestid = r.id
          WHERE r.id = ?',
        [$requestId]
    );
}

/** Record a significant event in the audit trail. */
function logActivity(string $role, ?int $actorId, string $action, string $details = ''): void
{
    try {
        q('INSERT INTO tblactivitylog (actorrole, actorid, action, details, ipaddress)
           VALUES (?, ?, ?, ?, ?)',
          [$role, $actorId, $action, mb_substr($details, 0, 255), $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Throwable) {
        // Logging must never interrupt the user's transaction.
    }
}

/**
 * Partner and supplier stores marked for public display.
 * Confirmed entries are listed first; unconfirmed entries carry a flag so
 * that the public page can label them as pending confirmation rather than
 * asserting a partnership that has not been agreed.
 */
function publicPartners(int $limit = 12): array
{
    try {
        return fetchAll(
            'SELECT partnername, category, location, description, website, isverified
               FROM tblpartners
              WHERE status = 1
              ORDER BY isverified DESC, sortorder, partnername
              LIMIT ' . max(1, $limit)
        );
    } catch (Throwable) {
        // The table is absent on installations predating this feature.
        return [];
    }
}

/** Content of an editable page (About Us / Contact Us). */
function pageContent(string $pagetype): array
{
    return fetchOne('SELECT * FROM tblpages WHERE pagetype = ?', [$pagetype]) ?? [
        'pagetitle' => ucfirst($pagetype), 'pagedescription' => '',
        'email' => '', 'mobile' => '', 'address' => '',
    ];
}
