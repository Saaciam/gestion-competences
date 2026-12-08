<?php
/**
 * Configuration. Surcharge possible par variables d'environnement
 * ou par config/config.local.php (non versionné).
 */
$config = [
    'db' => [
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => getenv('DB_PORT') ?: '3306',
        'name'     => getenv('DB_NAME') ?: 'gdc',
        'user'     => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],
    'app' => [
        'nom'        => 'GDC — Gestion des Compétences',
        'upload_max' => 2 * 1024 * 1024, // 2 Mo
    ],
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}

return $config;
