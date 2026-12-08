<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> · Back-office GDC</title>
    <link rel="icon" href="../assets/img/gdc-icone.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link href="../assets/css/gdc.css" rel="stylesheet">
</head>
<body class="admin">
<div class="admin-cadre">
    <aside class="admin-menu offcanvas-lg offcanvas-start" id="menu-admin">
        <a class="admin-logo" href="index.php"><img src="../assets/img/gdc-logo-blanc.svg" alt="GDC" height="38"><span>Back-office</span></a>
        <nav class="nav flex-column">
            <?php foreach (PAGES_ADMIN as $p => [$ico, $lib]):
                if (in_array($p, PAGES_ADMIN_SEULEMENT, true) && role() !== 'admin') continue; ?>
                <a class="nav-link <?= $page === $p ? 'active' : '' ?>" href="index.php?page=<?= $p ?>"><i class="fa-solid <?= $ico ?> fa-fw"></i> <?= $lib ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="mt-auto p-3 small">
            <a class="nav-link" href="../index.php?page=messages"><i class="fa-regular fa-envelope fa-fw"></i> Messagerie <?php if ($n = nb_messages_non_lus()): ?><span class="badge bg-danger"><?= $n ?></span><?php endif; ?></a>
            <a class="nav-link" href="../index.php" target="_blank"><i class="fa-solid fa-globe fa-fw"></i> Site public</a>
            <a class="nav-link" href="../index.php?page=deconnexion"><i class="fa-solid fa-power-off fa-fw"></i> Déconnexion</a>
        </div>
    </aside>
    <div class="admin-contenu">
        <header class="admin-entete">
            <button class="btn btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menu-admin" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            <h1 class="h4 mb-0"><?= e($titre) ?></h1>
            <span class="ms-auto small text-muted"><i class="fa-regular fa-circle-user"></i> <?= e(user()['nom']) ?> · <?= role() === 'admin' ? 'Administrateur' : 'Chargé(e) de recrutement' ?></span>
        </header>
        <main class="p-4">
            <?php if ($f = flash()): ?>
                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show">
                    <?= e($f['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            <?php endif; ?>
