<?php
declare(strict_types=1);

/**
 * Retourne l'unique connexion PDO de l'application.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $c   = $GLOBALS['config']['db'];
    $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $c['user'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        // MySQL et PHP doivent partager le même fuseau horaire (chronomètre des tests, dates).
        $pdo->exec("SET time_zone = '" . date('P') . "'");
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<!DOCTYPE html><meta charset="utf-8"><title>Erreur</title>'
           . '<div style="font-family:sans-serif;max-width:640px;margin:60px auto">'
           . '<h1>Base de données injoignable</h1>'
           . '<p>Vérifiez que MySQL est démarré et que la base <code>gdc</code> a été importée '
           . '(voir le README).</p><pre style="white-space:pre-wrap;color:#a00">'
           . htmlspecialchars($e->getMessage()) . '</pre></div>';
        exit;
    }

    return $pdo;
}

/** Exécute une requête préparée et renvoie le statement. */
function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
