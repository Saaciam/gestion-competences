<?php
declare(strict_types=1);

if (user()) {
    redirect(accueil_role());
}

$email  = '';
$erreur = null;

if (is_post()) {
    csrf_check();
    $email = mb_strtolower(post('email'));
    $u = q('SELECT * FROM utilisateur WHERE email = ?', [$email])->fetch();

    if (!$u || !password_verify(post('mot_de_passe'), $u['mot_de_passe'])) {
        $erreur = 'Adresse e-mail ou mot de passe incorrect.';
    } elseif (!$u['actif']) {
        $erreur = 'Ce compte a été désactivé. Contactez le cabinet.';
    } else {
        connecter($u);
        $suite = $_SESSION['apres_connexion'] ?? null;
        unset($_SESSION['apres_connexion']);
        // On ne suit qu'un chemin interne (pas d'URL externe)
        redirect(($suite && str_starts_with($suite, '/') && !str_starts_with($suite, '//')) ? $suite : accueil_role());
    }
}

return ['titre' => 'Connexion', 'email' => $email, 'erreur' => $erreur];
