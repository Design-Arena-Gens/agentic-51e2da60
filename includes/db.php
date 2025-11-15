<?php
// Database connectivity helpers using mysqli with graceful fallbacks.

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Create or reuse a mysqli connection.
 */
function db(): ?mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $host = getenv('DB_HOST') ?: DB_HOST;
    $port = (int) (getenv('DB_PORT') ?: DB_PORT);
    $database = getenv('DB_DATABASE') ?: DB_DATABASE;
    $user = getenv('DB_USERNAME') ?: DB_USERNAME;
    $password = getenv('DB_PASSWORD') ?: DB_PASSWORD;

    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = @new mysqli($host, $user, $password, $database, $port);

    if ($connection->connect_error) {
        $connection = null;
    } else {
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}

/**
 * Whether the application can talk to the database.
 */
function db_available(): bool
{
    return db() instanceof mysqli;
}

/**
 * Execute a parameterised query safely.
 *
 * @param string $sql
 * @param array<int, array{0:string,1:mixed}> $parameters
 * @return array<int, array<string, mixed>>
 */
function db_select(string $sql, array $parameters = []): array
{
    $connection = db();
    if (!$connection) {
        return [];
    }

    $statement = $connection->prepare($sql);
    if (!$statement) {
        return [];
    }

    if ($parameters) {
        $types = '';
        $values = [];
        foreach ($parameters as [$type, $value]) {
            $types .= $type;
            $values[] = $value;
        }

        /** @var list<mixed> $bindParams */
        $bindParams = [$types, ...$values];
        $statement->bind_param(...$bindParams);
    }

    $statement->execute();
    $result = $statement->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $statement->close();

    return $rows ?: [];
}

/**
 * Execute an insert/update/delete statement.
 */
function db_execute(string $sql, array $parameters = []): bool
{
    $connection = db();
    if (!$connection) {
        return false;
    }

    $statement = $connection->prepare($sql);
    if (!$statement) {
        return false;
    }

    if ($parameters) {
        $types = '';
        $values = [];
        foreach ($parameters as [$type, $value]) {
            $types .= $type;
            $values[] = $value;
        }
        /** @var list<mixed> $bindParams */
        $bindParams = [$types, ...$values];
        $statement->bind_param(...$bindParams);
    }

    $ok = $statement->execute();
    $statement->close();

    return $ok;
}
