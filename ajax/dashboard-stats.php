<?php
/**
 * AJAX endpoint: dashboard counters for the signed-in user.
 * Returns JSON. The figures returned depend on the role held in the
 * session, so no user can obtain another role's figures.
 */
require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Not authenticated']);
    exit;
}

$role = (string) currentRole();
$id   = currentUserId();
$out  = [];

switch ($role) {

    case 'admin':
        $out = [
            'technicians' => countRows('SELECT COUNT(*) FROM tbltechnician'),
            'customers'   => countRows('SELECT COUNT(*) FROM tblusers'),
            'requests'    => countRows('SELECT COUNT(*) FROM tblrequest'),
            'new'         => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_NEW]),
            'assigned'    => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_ASSIGNED]),
            'inprogress'  => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_IN_PROGRESS]),
            'completed'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_COMPLETED]),
            'cancelled'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_CANCELLED]),
        ];
        break;

    case 'technician':
        $out = [
            'assigned'   => countRows(
                'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
                  WHERE a.technicianid = ? AND r.status = ?', [$id, STATUS_ASSIGNED]),
            'inprogress' => countRows(
                'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
                  WHERE a.technicianid = ? AND r.status = ?', [$id, STATUS_IN_PROGRESS]),
            'completed'  => countRows(
                'SELECT COUNT(*) FROM tblassignment a JOIN tblrequest r ON r.id = a.requestid
                  WHERE a.technicianid = ? AND r.status = ?', [$id, STATUS_COMPLETED]),
            'total'      => countRows('SELECT COUNT(*) FROM tblassignment WHERE technicianid = ?', [$id]),
        ];
        break;

    case 'customer':
        $out = [
            'total'      => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ?', [$id]),
            'pending'    => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$id, STATUS_NEW]),
            'assigned'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$id, STATUS_ASSIGNED]),
            'inprogress' => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$id, STATUS_IN_PROGRESS]),
            'completed'  => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$id, STATUS_COMPLETED]),
            'cancelled'  => countRows('SELECT COUNT(*) FROM tblrequest WHERE userid = ? AND status = ?', [$id, STATUS_CANCELLED]),
        ];
        break;
}

echo json_encode(['ok' => true, 'role' => $role, 'stats' => $out]);
