<?php
/**
 * Database layer.
 *
 * Provides a single shared PDO connection. PDO is used throughout the
 * application together with prepared statements, so that every value
 * supplied by a user is transmitted to MySQL as a bound parameter and
 * never as part of the SQL text. This is the primary defence against
 * SQL injection (Section 4.10 of the project report).
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Return the shared PDO connection, creating it on first use.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_STRINGIFY_FETCHES  => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        if (APP_DEBUG) {
            die('<h3>Database connection failed</h3><p>' . htmlspecialchars($e->getMessage()) . '</p>'
              . '<p>Confirm that MySQL is running in XAMPP and that the <code>acrms</code> database has been '
              . 'created by running <code>install.php</code> or by importing <code>database/acrms.sql</code>.</p>');
        }
        die('The system is temporarily unavailable. Please contact the administrator.');
    }

    return $pdo;
}

/* ---------------------------------------------------------------- *
 * Thin query helpers. Every one of them takes bound parameters.
 * ---------------------------------------------------------------- */

/** Execute a statement and return the PDOStatement. */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/** Fetch a single row, or null. */
function fetchOne(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/** Fetch all rows. */
function fetchAll(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

/** Fetch a single scalar value from the first column of the first row. */
function fetchValue(string $sql, array $params = [], mixed $default = null): mixed
{
    $value = q($sql, $params)->fetchColumn();
    return $value === false ? $default : $value;
}

/** Convenience: COUNT(*) style queries. */
function countRows(string $sql, array $params = []): int
{
    return (int) fetchValue($sql, $params, 0);
}
