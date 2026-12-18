<?php
declare(strict_types=1);

/**
 * Connexion MySQL :
 * - EthioDeploy : utilise DATABASE_URL
 * - XAMPP : utilise les paramètres locaux
 */

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $databaseUrl = getenv('DATABASE_URL');

    if ($databaseUrl !== false && $databaseUrl !== '') {
        $db = parse_url($databaseUrl);

        if (
            $db === false ||
            empty($db['host']) ||
            empty($db['user']) ||
            !isset($db['path']) ||
            $db['path'] === '/'
        ) {
            throw new RuntimeException('DATABASE_URL est invalide.');
        }

        $host = $db['host'];
        $port = $db['port'] ?? 3306;
        $name = rawurldecode(ltrim($db['path'], '/'));
        $user = rawurldecode($db['user']);
        $pass = rawurldecode($db['pass'] ?? '');

    } else {
        // Configuration locale XAMPP
        $host = '127.0.0.1';
        $port = '3306';
        $name = 'darija_learning_simple';
        $user = 'root';
        $pass = '';
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $name
    );

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}