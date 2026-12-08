<?php $f = $data['f']; ?>
<section class="container py-4">
    <h1 class="titre-page">Appels d'offres <span class="text-muted fs-5">(<?= count($data['offres']) ?>)</span></h1>
    <div class="row g-4">
        <aside class="col-lg-3">
            <form class="carte filtres" method="get" action="index.php">
                <input type="hidden" name="page" value="offres">
                <label class="form-label">Mot-clé</label>
                <input class="form-control mb-3" name="q" value="<?= e($f['q']) ?>" placeholder="Intitulé, entreprise…">
                <label class="form-label">Secteur</label>
                <select class="form-select mb-3" name="secteur"><?= options(ref('secteur'), $f['secteur'], 'Tous') ?></select>
                <label class="form-label">Contrat</label>
                <select class="form-select mb-3" name="contrat"><?= options(ref('type_contrat'), $f['contrat'], 'Tous') ?></select>
                <label class="form-label">Ville</label>
                <select class="form-select mb-3" name="ville"><?= options(array_combine($data['villes'], $data['villes']) ?: [], $f['ville'], 'Toutes') ?></select>
                <label class="form-label">Compétence</label>
                <select class="form-select mb-3" name="competence"><?= options(ref('competence'), $f['competence'], 'Toutes') ?></select>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrer</button>
                    <a class="btn btn-link" href="index.php?page=offres">Réinitialiser</a>
                </div>
            </form>
        </aside>
        <div class="col-lg-9">
            <?php if (!$data['offres']): ?>
                <div class="carte text-center text-muted py-5"><i class="fa-regular fa-face-frown fa-2x mb-2"></i><p>Aucune offre ne correspond à votre recherche.</p></div>
            <?php endif; ?>
            <?php foreach ($data['offres'] as $o): $n = (int) $o['num_appel_offre']; ?>
                <article class="carte ligne-offre mb-3">
                    <div class="d-flex flex-wrap gap-3">
                        <div class="avatar-ent"><?= e(initiales($o['raison_sociale'])) ?></div>
                        <div class="flex-grow-1">
                            <h2 class="h5 mb-1"><a href="index.php?page=offre&amp;id=<?= $n ?>"><?= e($o['intitule']) ?></a></h2>
                            <div class="text-muted small mb-2"><?= e($o['raison_sociale']) ?> · <?= e($o['secteur']) ?></div>
                            <div class="d-flex flex-wrap gap-2 small mb-2">
                                <span class="pastille"><i class="fa-solid fa-location-dot"></i> <?= e($o['ville']) ?></span>
                                <span class="pastille"><i class="fa-solid fa-file-contract"></i> <?= e($o['contrat']) ?></span>
                                <span class="pastille"><i class="fa-solid fa-users"></i> <?= (int) $o['nombre_postes'] ?> poste(s)</span>
                                <?php if ($o['salaire_min']): ?><span class="pastille"><i class="fa-solid fa-money-bill-wave"></i> <?= fcfa((int) $o['salaire_min']) ?> – <?= fcfa((int) $o['salaire_max']) ?></span><?php endif; ?>
                                <span class="pastille"><i class="fa-regular fa-calendar"></i> jusqu'au <?= date_fr($o['date_limite']) ?></span>
                            </div>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach (array_filter(explode('|', (string) $o['competences'])) as $c): ?><span class="badge text-bg-light border"><?= e($c) ?></span><?php endforeach; ?>
                            </div>
                        </div>
                        <div class="text-end">
                            <?php if (isset($data['scores'][$n])): $s = $data['scores'][$n]; ?>
                                <div class="jauge jauge-<?= couleur_score($s) ?>" style="--p:<?= $s ?>" title="Votre adéquation avec l'offre"><span><?= $s ?>%</span></div>
                                <div class="small text-muted">adéquation</div>
                            <?php endif; ?>
                            <?php if (in_array($n, $data['deja'])): ?><span class="badge text-bg-success mt-2"><i class="fa-solid fa-check"></i> Déjà postulé</span><?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
