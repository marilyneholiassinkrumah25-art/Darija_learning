<?php
declare(strict_types=1);

/**
 * Connexion à la base de données MySQL / MariaDB.
 * Configuration par défaut de XAMPP : utilisateur "root", sans mot de passe.
 *
 * ⚠️ Adaptez ces constantes si votre MySQL est protégé par un mot de passe
 * ou si vous avez choisi un autre nom de base.
 */

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'darija_learning_simple';
const DB_USER = 'root';
const DB_PASS = '';

/**
 * Retourne une connexion PDO unique (réutilisée pendant la requête).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}
