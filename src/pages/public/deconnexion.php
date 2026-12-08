<?php
declare(strict_types=1);

if (user()) {
    journal('deconnexion');
}
$_SESSION = [];
session_destroy();
session_start();
flash('Vous êtes déconnecté(e). À bientôt !', 'info');
redirect('index.php');
