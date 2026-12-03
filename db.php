<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . BASE_DATOS, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pdo->exec('PRAGMA foreign_keys=ON');
    $pdo->exec('PRAGMA busy_timeout=5000');
    $pdo->exec(file_get_contents(__DIR__ . '/datos/esquema.sql'));
    return $pdo;
}
function ejecutar(string $sql, ...$args): PDOStatement { $s = db()->prepare($sql); $s->execute($args); return $s; }
function consulta(string $sql, ...$args): array { return ejecutar($sql, ...$args)->fetchAll(); }
function uno(string $sql, ...$args): ?array { return ejecutar($sql, ...$args)->fetch() ?: null; }
function valor(string $sql, ...$args) { return ejecutar($sql, ...$args)->fetchColumn(); }
