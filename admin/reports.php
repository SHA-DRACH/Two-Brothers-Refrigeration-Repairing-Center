<?php
/**
 * Administrator: management reports.
 * Four reports are produced over a selected date range — service requests,
 * completed services, technician activity, and service charges.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Reports';
$activeMenu = 'reports';

$type = get('type', 'requests');
$from = get('from', date('Y-m-01'));
$to   = get('to', date('Y-m-d'));

if (!isValidDate($from)) { $from = date('Y-m-01'); }
if (!isValidDate($to))   { $to   = date('Y-m-d'); }
if ($from > $to)         { [$from, $to] = [$to, $from]; }

$reportTypes = [
    'requests'   => 'Service requests received',
    'completed'  => 'Completed services',
    'technician' => 'Technician activity',
    'charges'    => 'Service charges',
];
if (!array_key_exists($type, $reportTypes)) { $type = 'requests'; }

$rows    = [];
$summary = [];

switch ($type) {

    case 'requests':
        $rows = fetchAll(
            'SELECT r.id, r.servicenumber, r.requestdate, r.status, r.servicelocation,
                    u.fullname, u.mobile, b.brandname, s.servicetype, t.techname
               FROM tblrequest r
               JOIN tblusers u             ON u.id = r.userid
               LEFT JOIN tblbrands b       ON b.id = r.brandid
               LEFT JOIN tblservicetype s  ON s.id = r.servicetypeid
               LEFT JOIN tblassignment a   ON a.requestid = r.id
               LEFT JOIN tbltechnician t   ON t.id = a.technicianid
              WHERE DATE(r.requestdate) BETWEEN ? AND ?
              ORDER BY r.requestdate DESC',
            [$from, $to]
        );
        foreach (STATUS_LABELS as $code => $label) {
            $summary[$label] = countRows(
                'SELECT COUNT(*) FROM tblrequest WHERE status = ? AND DATE(requestdate) BETWEEN ? AND ?',
                [$code, $from, $to]
            );
        }
        break;

    case 'completed':
        $rows = fetchAll(
            'SELECT r.id, r.servicenumber, r.requestdate, u.fullname, b.brandname, s.servicetype,
                    t.techname, sr.workdone, sr.partsused, sr.servicecharge, sr.completiondate,
                    DATEDIFF(sr.completiondate, r.requestdate) AS turnarounddays
               FROM tblservicerecord sr
               JOIN tblrequest r           ON r.id = sr.requestid
               JOIN tblusers u             ON u.id = r.userid
               JOIN tbltechnician t        ON t.id = sr.technicianid
               LEFT JOIN tblbrands b       ON b.id = r.brandid
               LEFT JOIN tblservicetype s  ON s.id = r.servicetypeid
              WHERE r.status = ? AND DATE(sr.completiondate) BETWEEN ? AND ?
              ORDER BY sr.completiondate DESC',
            [STATUS_COMPLETED, $from, $to]
        );
        $summary['Services completed'] = count($rows);
        $summary['Total charges']      = fmtMoney(array_sum(array_map(static fn($r) => (float) $r['servicecharge'], $rows)));
        $summary['Average turnaround'] = $rows
            ? round(array_sum(array_map(static fn($r) => (float) $r['turnarounddays'], $rows)) / count($rows), 1) . ' days'
            : '—';
        break;

    case 'technician':
        // Assignments and repair records are totalled separately before being joined;
        // joining the rows directly would repeat each charge once per assignment.
        $rows = fetchAll(
            'SELECT t.id, t.techname, t.email, t.mobile, t.specialization,
                    COALESCE(a.assigned, 0) AS assigned,
                    COALESCE(c.completed, 0) AS completed,
                    COALESCE(c.totalcharges, 0) AS totalcharges,
                    c.avgturnaround
               FROM tbltechnician t
               LEFT JOIN (SELECT technicianid, COUNT(*) AS assigned
                            FROM tblassignment
                           WHERE DATE(assigndate) BETWEEN ? AND ?
                           GROUP BY technicianid) a ON a.technicianid = t.id
               LEFT JOIN (SELECT sr.technicianid, COUNT(*) AS completed,
                                 SUM(sr.servicecharge) AS totalcharges,
                                 ROUND(AVG(DATEDIFF(sr.completiondate, r.requestdate)), 1) AS avgturnaround
                            FROM tblservicerecord sr
                            JOIN tblrequest r ON r.id = sr.requestid
                           WHERE r.status = ? AND DATE(sr.completiondate) BETWEEN ? AND ?
                           GROUP BY sr.technicianid) c ON c.technicianid = t.id
              ORDER BY completed DESC, t.techname',
            [$from, $to, STATUS_COMPLETED, $from, $to]
        );
        $summary['Technicians']       = count($rows);
        $summary['Jobs assigned']     = array_sum(array_map(static fn($r) => (int) $r['assigned'], $rows));
        $summary['Jobs completed']    = array_sum(array_map(static fn($r) => (int) $r['completed'], $rows));
        break;

    case 'charges':
        $rows = fetchAll(
            'SELECT DATE(sr.completiondate) AS day,
                    COUNT(*) AS jobs,
                    SUM(sr.servicecharge) AS total,
                    MIN(sr.servicecharge) AS minimum,
                    MAX(sr.servicecharge) AS maximum,
                    ROUND(AVG(sr.servicecharge), 2) AS average
               FROM tblservicerecord sr
               JOIN tblrequest r ON r.id = sr.requestid
              WHERE r.status = ? AND DATE(sr.completiondate) BETWEEN ? AND ?
              GROUP BY DATE(sr.completiondate)
              ORDER BY day DESC',
            [STATUS_COMPLETED, $from, $to]
        );
        $summary['Days with activity'] = count($rows);
        $summary['Jobs charged']       = array_sum(array_map(static fn($r) => (int) $r['jobs'], $rows));
        $summary['Total charges']      = fmtMoney(array_sum(array_map(static fn($r) => (float) $r['total'], $rows)));
        break;
}

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="type">Report</label>
                <select class="form-select" id="type" name="type">
                    <?php foreach ($reportTypes as $k => $label): ?>
                        <option value="<?= e($k) ?>"<?= $type === $k ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="from">From</label>
                <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>" required>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="to">To</label>
                <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>" required>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-file-earmark-bar-graph"></i> Generate</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong><?= e($reportTypes[$type]) ?></strong>
            <span class="text-secondary small">
                &middot; <?= e(fmtDate($from)) ?> to <?= e(fmtDate($to)) ?>
                &middot; <?= count($rows) ?> row<?= count($rows) === 1 ? '' : 's' ?>
            </span>
        </div>
        <button class="btn btn-sm btn-outline-primary btn-print no-print"><i class="bi bi-printer"></i> Print / Save as PDF</button>
    </div>

    <?php if ($summary): ?>
        <div class="card-body border-bottom">
            <div class="row g-3">
                <?php foreach ($summary as $label => $value): ?>
                    <div class="col-6 col-md-3">
                        <div class="border rounded p-3 h-100">
                            <div class="stat-label"><?= e($label) ?></div>
                            <div class="fs-4 fw-bold"><?= e((string) $value) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <?php if ($type === 'requests'): ?>
                <thead><tr><th>Service No.</th><th>Customer</th><th>Service / Brand</th><th>Location</th>
                           <th>Technician</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                        <td class="small"><?= e($r['fullname']) ?><br><span class="text-secondary"><?= e($r['mobile']) ?></span></td>
                        <td class="small"><?= e($r['servicetype'] ?? '—') ?><br><span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                        <td class="small" style="max-width:180px"><?= e($r['servicelocation']) ?></td>
                        <td class="small"><?= e($r['techname'] ?? '—') ?></td>
                        <td><?= statusPill((int) $r['status']) ?></td>
                        <td class="small text-secondary"><?= e(fmtDate($r['requestdate'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            <?php elseif ($type === 'completed'): ?>
                <thead><tr><th>Service No.</th><th>Customer</th><th>Service</th><th>Technician</th>
                           <th>Work performed</th><th>Charge</th><th>Turnaround</th><th>Completed</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="text-mono small"><?= e($r['servicenumber']) ?></td>
                        <td class="small"><?= e($r['fullname']) ?></td>
                        <td class="small"><?= e($r['servicetype'] ?? '—') ?><br><span class="text-secondary"><?= e($r['brandname'] ?? '') ?></span></td>
                        <td class="small"><?= e($r['techname']) ?></td>
                        <td class="small" style="max-width:240px"><?= e(mb_strimwidth((string) $r['workdone'], 0, 110, '…')) ?></td>
                        <td class="fw-semibold"><?= e(fmtMoney($r['servicecharge'])) ?></td>
                        <td class="small"><?= (int) $r['turnarounddays'] ?> day<?= (int) $r['turnarounddays'] === 1 ? '' : 's' ?></td>
                        <td class="small text-secondary"><?= e(fmtDate($r['completiondate'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            <?php elseif ($type === 'technician'): ?>
                <thead><tr><th>Technician</th><th>Specialisation</th><th>Contact</th><th>Assigned</th>
                           <th>Completed</th><th>Charges recorded</th><th>Avg. turnaround</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="fw-medium"><?= e($r['techname']) ?></td>
                        <td class="small text-secondary"><?= e($r['specialization'] ?: '—') ?></td>
                        <td class="small"><?= e($r['email']) ?><br><span class="text-secondary"><?= e($r['mobile']) ?></span></td>
                        <td><span class="badge text-bg-info"><?= (int) $r['assigned'] ?></span></td>
                        <td><span class="badge text-bg-success"><?= (int) $r['completed'] ?></span></td>
                        <td class="fw-semibold"><?= e(fmtMoney($r['totalcharges'])) ?></td>
                        <td class="small"><?= $r['avgturnaround'] !== null ? e($r['avgturnaround']) . ' days' : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            <?php else: ?>
                <thead><tr><th>Date</th><th>Jobs charged</th><th>Total</th><th>Lowest</th><th>Highest</th><th>Average</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= e(fmtDate($r['day'])) ?></td>
                        <td><?= (int) $r['jobs'] ?></td>
                        <td class="fw-semibold text-success"><?= e(fmtMoney($r['total'])) ?></td>
                        <td class="small"><?= e(fmtMoney($r['minimum'])) ?></td>
                        <td class="small"><?= e(fmtMoney($r['maximum'])) ?></td>
                        <td class="small"><?= e(fmtMoney($r['average'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            <?php endif; ?>

            <?php if (!$rows): ?>
                <tbody><tr><td colspan="8" class="text-center text-secondary py-5">
                    There is no data for the selected report and date range.
                </td></tr></tbody>
            <?php endif; ?>
        </table>
    </div>

    <div class="card-footer bg-white small text-secondary">
        Report generated on <?= e(date('d M Y, H:i')) ?> by <?= e(currentUserName()) ?>
        &middot; <?= e(ORG_NAME) ?>, <?= e(ORG_COUNTRY) ?>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
