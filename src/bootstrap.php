<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('PUBLIC_DIR', ROOT . '/public');
define('UPLOAD_DIR', PUBLIC_DIR . '/uploads');

$GLOBALS['config'] = require ROOT . '/config/config.php';

date_default_timezone_set('Africa/Abidjan');

set_exception_handler(function (Throwable $e): void {
    error_log('[GDC] ' . $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Erreur</title>'
       . '<div style="font-family:sans-serif;max-width:640px;margin:60px auto">'
       . '<h1>Une erreur est survenue</h1><p>Votre demande n\'a pas pu être traitée. '
       . 'Réessayez ou revenez à <a href="javascript:history.back()">la page précédente</a>.</p></div>';
});

if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/metier.php';
