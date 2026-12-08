<?php
$nb_non_lus = nb_messages_non_lus();
$menus = match (role()) {
    'candidat' => [
        'espace'       => ['fa-gauge', 'Mon espace'],
        'cv'           => ['fa-id-card', 'Mon CV'],
        'offres'       => ['fa-briefcase', 'Offres'],
        'candidatures' => ['fa-folder-open', 'Mes candidatures'],
    ],
    'entreprise' => [
        'ent_tableau'      => ['fa-gauge', 'Tableau de bord'],
        'ent_offres'       => ['fa-bullhorn', 'Mes offres'],
        'ent_candidatures' => ['fa-users', 'Candidatures'],
        'cvtheque'         => ['fa-magnifying-glass', 'CVthèque'],
        'ent_profil'       => ['fa-building', 'Mon entreprise'],
    ],
    default => [
        'accueil' => ['fa-house', 'Accueil'],
        'offres'  => ['fa-briefcase', "Appels d'offres"],
    ],
};
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> · GDC</title>
    <link rel="icon" href="assets/img/gdc-icone.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/gdc.css" rel="stylesheet">
</head>
<body class="<?= role() ? 'connecte role-' . e(role()) : 'visiteur' ?>">
<nav class="navbar navbar-expand-xl bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= e(role() ? accueil_role() : 'index.php') ?>"><img src="assets/img/gdc-logo.svg" alt="GDC — Gestion des Compétences" height="40"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto ms-lg-4">
                <?php foreach ($menus as $p => [$ico, $lib]): ?>
                    <li class="nav-item"><a class="nav-link <?= $page === $p ? 'active' : '' ?>" href="index.php?page=<?= $p ?>"><i class="fa-solid <?= $ico ?>"></i> <?= $lib ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php if (user()): ?>
                <a href="index.php?page=messages" class="btn btn-link position-relative me-2" title="Messagerie">
                    <i class="fa-regular fa-envelope fa-lg"></i>
                    <?php if ($nb_non_lus): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $nb_non_lus ?></span><?php endif; ?>
                </a>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown"><i class="fa-regular fa-circle-user"></i> <?= e(user()['nom']) ?></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (in_array(role(), ['admin', 'employe'], true)): ?>
                            <li><a class="dropdown-item" href="admin/index.php"><i class="fa-solid fa-gears"></i> Back-office du cabinet</a></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="index.php?page=messages"><i class="fa-regular fa-envelope"></i> Messagerie</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?page=deconnexion"><i class="fa-solid fa-power-off"></i> Déconnexion</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="index.php?page=connexion" class="btn btn-outline-primary me-2">Connexion</a>
                <a href="index.php?page=inscription" class="btn btn-primary">Créer un compte</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main>
<?php if ($f = flash()): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show mb-0">
            <?= e($f['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    </div>
<?php endif; ?>
