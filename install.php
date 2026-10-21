<?php
/**
 * One-step installer.
 *
 * Creates the `acrms` database, builds every table from database/acrms.sql
 * and loads the seed data. Delete or rename this file after installation.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$sqlFile = __DIR__ . '/database/acrms.sql';
$log     = [];
$failed  = false;
$ran     = false;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $ran = true;

    try {
        if (!is_readable($sqlFile)) {
            throw new RuntimeException('database/acrms.sql could not be read.');
        }

        // Connect to the server without selecting a database.
        $pdo = new PDO(
            sprintf('mysql:host=%s;charset=%s', DB_HOST, DB_CHARSET),
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $log[] = 'Connected to the MySQL server at ' . DB_HOST . '.';

        $sql = file_get_contents($sqlFile);
        if ($sql === false) {
            throw new RuntimeException('The schema file is empty or unreadable.');
        }

        // Strip full-line comments, then execute the script.
        $sql = preg_replace('/^--.*$/m', '', $sql) ?? $sql;
        $pdo->exec($sql);

        $log[] = 'Database "' . DB_NAME . '" created and all tables built.';

        // Verify the result.
        $pdo->exec('USE `' . DB_NAME . '`');
        foreach (['tbladmin', 'tbltechnician', 'tblusers', 'tblbrands', 'tblservicetype',
                  'tblrequest', 'tblassignment', 'tblservicerecord', 'tblpages',
                  'tblenquiry', 'tblactivitylog', 'tblpartners', 'tbldocuments', 'tblmedia', 'tblcontracts', 'tblcontractimages', 'tblsettings'] as $table) {
            $n = (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
            $log[] = sprintf('Table %-18s created (%d row%s).', $table, $n, $n === 1 ? '' : 's');
        }

    } catch (Throwable $ex) {
        $failed = true;
        $log[]  = 'ERROR: ' . $ex->getMessage();
    }
}

$alreadyInstalled = false;
try {
    $probe = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
        DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $alreadyInstalled = (int) $probe->query('SELECT COUNT(*) FROM tbladmin')->fetchColumn() > 0;
} catch (Throwable) {
    $alreadyInstalled = false;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Install &middot; ACRMS</title>
    <?php /* Plain relative paths: the installer runs standalone and does not load includes/functions.php. */ ?>
    <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="text-center mb-4">
                <i class="bi bi-snow2 display-5 text-primary"></i>
                <h1 class="h3 mt-2">Air Conditioner Repair and Maintenance Management System</h1>
                <p class="text-secondary mb-0">Two Brothers Refrigeration Repairing Center, Liberia — Installer</p>
            </div>

            <?php if ($ran): ?>
                <div class="card mb-4">
                    <div class="card-header <?= $failed ? 'text-bg-danger' : 'text-bg-success' ?>">
                        <?= $failed ? 'Installation failed' : 'Installation completed' ?>
                    </div>
                    <div class="card-body">
                        <pre class="mb-0 small" style="white-space:pre-wrap"><?= htmlspecialchars(implode("\n", $log)) ?></pre>
                    </div>
                </div>

                <?php if (!$failed): ?>
                    <div class="alert alert-success">
                        <h2 class="h6">Default credentials</h2>
                        <ul class="mb-2 small">
                            <li>Administrator — <code>admin@acrms.lr</code> / <code>Admin@123</code></li>
                            <li>Technician — <code>j.kollie@acrms.lr</code> / <code>Tech@123</code></li>
                            <li>Customer — <code>customer@example.com</code> / <code>User@123</code></li>
                        </ul>
                        <p class="small mb-0">
                            The security answer for each seeded account is the word <code>monrovia</code>.
                            Change every password after the first sign-in.
                        </p>
                    </div>
                    <div class="alert alert-warning small">
                        <i class="bi bi-shield-exclamation"></i>
                        <strong>Delete <code>install.php</code> now.</strong>
                        Leaving it in place would allow anyone to rebuild the database and destroy all data.
                    </div>
                    <div class="d-grid gap-2">
                        <a class="btn btn-primary btn-lg" href="index.php">Open the system</a>
                        <a class="btn btn-outline-secondary" href="auth/login.php">Go straight to sign-in</a>
                    </div>
                <?php endif; ?>

            <?php else: ?>

                <?php if ($alreadyInstalled): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>The system appears to be installed already.</strong>
                        Running the installer again will <strong>drop every table and destroy all existing
                        data</strong>, including customer records and service history.
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">Before you begin</div>
                    <div class="card-body">
                        <ol class="small">
                            <li>Start <strong>Apache</strong> and <strong>MySQL</strong> in the XAMPP control panel.</li>
                            <li>Confirm the connection details in <code>config/config.php</code>
                                (host <code><?= htmlspecialchars(DB_HOST) ?></code>,
                                user <code><?= htmlspecialchars(DB_USER) ?></code>,
                                database <code><?= htmlspecialchars(DB_NAME) ?></code>).</li>
                            <li>Press the button below. The database and all tables will be created and
                                seeded with brands, service types, page content and demonstration accounts.</li>
                            <li>Delete this file when installation is complete.</li>
                        </ol>
                        <p class="small text-secondary mb-0">
                            As an alternative you may import <code>database/acrms.sql</code> through phpMyAdmin;
                            the result is identical.
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <form method="post">
                            <button class="btn btn-primary btn-lg w-100" type="submit"
                                    onclick="return confirm('<?= $alreadyInstalled
                                        ? 'This will DELETE all existing data and rebuild the database. Continue?'
                                        : 'Create the acrms database and all tables?' ?>');">
                                <i class="bi bi-database-add"></i>
                                <?= $alreadyInstalled ? 'Reinstall (destroys all data)' : 'Install the database' ?>
                            </button>
                        </form>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>
