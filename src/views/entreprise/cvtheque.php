<?php $f = $data['f']; ?>
<section class="container py-4">
    <h1 class="titre-page">CVthèque</h1>
    <?php if (!$data['actif']): ?>
        <div class="carte text-center py-5">
            <i class="fa-solid fa-lock fa-3x text-muted mb-3"></i>
            <h2 class="h4">Accès réservé aux abonnés</h2>
            <p class="text-muted">La recherche dans l'ensemble des CV du cabinet nécessite un abonnement actif (règle RG2).<br>
                Vous pouvez toujours consulter les profils des candidats qui postulent à vos offres.</p>
            <a class="btn btn-primary" href="index.php?page=messages&amp;nouveau=cabinet">Demander un abonnement au cabinet</a>
        </div>
    <?php else: ?>
        <form class="carte mb-4" method="get" action="index.php">
            <input type="hidden" name="page" value="cvtheque">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5"><label class="form-label">Compétences</label>
                    <select class="form-select" name="competences[]" multiple data-recherche data-placeholder="Une ou plusieurs compétences…">
                        <?php foreach (competences_par_categorie() as $cat => $liste): ?><optgroup label="<?= $cat === 'technique' ? 'Techniques' : 'Savoir-être' ?>"><?= options($liste, $f['competences']) ?></optgroup><?php endforeach; ?>
                    </select></div>
                <div class="col-lg-2"><label class="form-label">Niveau min.</label><select class="form-select" name="niveau"><?= options(ref('niveau'), $f['niveau']) ?></select></div>
                <div class="col-lg-2"><label class="form-label">Diplôme min.</label><select class="form-select" name="diplome"><?= options(ref('diplome'), $f['diplome'], 'Tous') ?></select></div>
                <div class="col-lg-3"><label class="form-label">Pays</label><select class="form-select" name="pays"><?= options(ref('pays'), $f['pays'], 'Tous') ?></select></div>
                <div class="col-lg-9"><input class="form-control" name="q" value="<?= e($f['q']) ?>" placeholder="Mot-clé dans le titre ou la présentation"></div>
                <div class="col-lg-3 d-grid"><button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Rechercher</button></div>
            </div>
        </form>
        <p class="text-muted"><?= count($data['resultats']) ?> profil(s)<?= $f['competences'] ? ', classés par nombre de compétences correspondantes' : '' ?>.</p>
        <div class="row g-3">
            <?php foreach ($data['resultats'] as $r): ?>
                <div class="col-md-6 col-xl-4">
                    <a class="carte carte-profil" href="index.php?page=ent_candidat&amp;id=<?= (int) $r['id_candidat'] ?>">
                        <div class="d-flex gap-3 align-items-center mb-2">
                            <?php if ($r['photo']): ?><img class="avatar avatar-lg" src="<?= e($r['photo']) ?>" alt=""><?php else: ?><span class="avatar avatar-lg avatar-init"><?= e(initiales($r['prenom'] . ' ' . $r['nom'])) ?></span><?php endif; ?>
                            <div><div class="fw-semibold"><?= e($r['prenom'] . ' ' . $r['nom']) ?></div><div class="small text-muted"><?= e($r['titre_profil'] ?: '—') ?></div>
                                <div class="small text-muted"><i class="fa-solid fa-location-dot"></i> <?= e(trim(($r['ville'] ?? '') . ', ' . ($r['pays'] ?? ''), ', ') ?: '—') ?></div></div>
                        </div>
                        <?php if ($f['competences']): ?><div class="small mb-2"><span class="badge text-bg-primary"><?= (int) $r['correspondances'] ?> / <?= count($f['competences']) ?> compétence(s)</span></div><?php endif; ?>
                        <div class="d-flex flex-wrap gap-1"><?php foreach (array_slice(array_filter(explode('|', (string) $r['competences'])), 0, 6) as $c): ?><span class="badge text-bg-light border"><?= e($c) ?></span><?php endforeach; ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
