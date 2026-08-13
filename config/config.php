<?php
/**
 * Air Conditioner Repair and Maintenance Management System (ACRMS)
 * Case Study: Two Brothers Refrigeration Repairing Center, Liberia
 *
 * Global application configuration.
 * This file is included (directly or indirectly) by every page.
 */

declare(strict_types=1);

/* ------------------------------------------------------------------ *
 * Error reporting
 * Set APP_DEBUG to false before deploying to a production server.
 * ------------------------------------------------------------------ */
const APP_DEBUG = true;

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

/* ------------------------------------------------------------------ *
 * Organisation / application identity
 * ------------------------------------------------------------------ */
const APP_NAME      = 'AC Repair & Maintenance Management System';
const APP_SHORTNAME = 'ACRMS';
const ORG_NAME      = 'Two Brothers Refrigeration Repairing Center';
const ORG_COUNTRY   = 'Liberia';
const CURRENCY      = 'LRD';   // Liberian Dollar; change to 'USD' if charges are recorded in US dollars

/* ------------------------------------------------------------------ *
 * Database connection parameters (XAMPP defaults)
 * ------------------------------------------------------------------ */
const DB_HOST = 'localhost';
const DB_NAME = 'acrms';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

/* ------------------------------------------------------------------ *
 * Filesystem and URL roots
 * BASE_URL is derived at runtime so the application works regardless of
 * the folder name it is installed under (including names with spaces).
 * ------------------------------------------------------------------ */
define('APP_ROOT', dirname(__DIR__));

if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $appRoot = str_replace('\\', '/', realpath(APP_ROOT) ?: APP_ROOT);

    $path = '';
    if ($docRoot !== '' && str_starts_with($appRoot, $docRoot)) {
        $path = substr($appRoot, strlen($docRoot));
    }

    // Percent-encode each path segment so spaces in the folder name are valid in a URL.
    $segments = array_filter(explode('/', trim($path, '/')), static fn($s) => $s !== '');
    $encoded  = implode('/', array_map('rawurlencode', $segments));

    define('BASE_URL', '/' . ($encoded !== '' ? $encoded . '/' : ''));
}

/* ------------------------------------------------------------------ *
 * Service request status codes
 * ------------------------------------------------------------------ */
const STATUS_NEW         = 0;
const STATUS_ASSIGNED    = 1;
const STATUS_IN_PROGRESS = 2;
const STATUS_COMPLETED   = 3;
const STATUS_CANCELLED   = 4;

const STATUS_LABELS = [
    STATUS_NEW         => 'New / Pending',
    STATUS_ASSIGNED    => 'Assigned',
    STATUS_IN_PROGRESS => 'In Progress',
    STATUS_COMPLETED   => 'Completed',
    STATUS_CANCELLED   => 'Cancelled',
];

const STATUS_BADGES = [
    STATUS_NEW         => 'warning',
    STATUS_ASSIGNED    => 'info',
    STATUS_IN_PROGRESS => 'primary',
    STATUS_COMPLETED   => 'success',
    STATUS_CANCELLED   => 'danger',
];

/* ------------------------------------------------------------------ *
 * Session configuration -- must be set before session_start()
 * ------------------------------------------------------------------ */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL,
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_name('ACRMSSESSID');
    session_start();
}

/* Default timezone */
date_default_timezone_set('Africa/Monrovia');
