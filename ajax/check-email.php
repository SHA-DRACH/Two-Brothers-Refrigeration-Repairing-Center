<?php
/**
 * AJAX endpoint: report whether an e-mail address is still available
 * for registration. Returns JSON.
 *
 * Only the customer scope is public, and it reveals nothing that the
 * registration form would not reveal on submission.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$email = get('email');
$scope = get('scope', 'customer');

if (!isValidEmail($email)) {
    echo json_encode(['ok' => false, 'available' => false, 'error' => 'invalid']);
    exit;
}

// Technician and administrator look-ups are restricted to the administrator.
if ($scope !== 'customer' && currentRole() !== 'admin') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'available' => false, 'error' => 'forbidden']);
    exit;
}

$table = match ($scope) {
    'technician' => 'tbltechnician',
    'admin'      => 'tbladmin',
    default      => 'tblusers',
};

$exists = countRows("SELECT COUNT(*) FROM `$table` WHERE email = ?", [$email]);

echo json_encode(['ok' => true, 'available' => $exists === 0]);
