<?php
/**
 * Fiche CV complète. Variables : $cv (charger_cv), $base (préfixe vers public/),
 * $coordonnees (bool : afficher e-mail et téléphone).
 */
$base ??= '';
$coordonnees ??= true;
?>
<div class="cv-fiche">
    <header class="cv-entete">
        <?php if ($cv['photo']): ?>
            <img class="cv-photo" src="<?= e($base . $cv['photo']) ?>" alt="Photo de <?= e($cv['prenom']) ?>">
        <?php else: ?>
            <div class="cv-photo cv-initiales"><?= e(initiales($cv['prenom'] . ' ' . $cv['nom'])) ?></div>
        <?php endif; ?>
        <div>
            <h2 class="mb-0"><?= e($cv['prenom'] . ' ' . mb_strtoupper($cv['nom'])) ?></h2>
            <div class="cv-titre"><?= e($cv['titre_profil'] ?: 'Titre du profil à compléter') ?></div>
            <div class="small d-flex flex-wrap gap-3 mt-2">
                <?php if ($cv['date_naissance']): ?><span><i class="fa-solid fa-cake-candles"></i> <?= age($cv['date_naissance']) ?> ans</span><?php endif; ?>
                <?php if ($cv['ville'] || $cv['pays']): ?><span><i class="fa-solid fa-location-dot"></i> <?= e(trim(($cv['ville'] ?? '') . ', ' . ($cv['pays'] ?? ''), ', ')) ?></span><?php endif; ?>
                <?php if ($cv['situation']): ?><span><i class="fa-solid fa-ring"></i> <?= e($cv['situation']) ?></span><?php endif; ?>
                <span><i class="fa-solid fa-briefcase"></i> <?= $cv['annees'] ?> an(s) d'expérience</span>
            </div>
            <?php if ($coordonnees): ?>
                <div class="small d-flex flex-wrap gap-3 mt-1">
                    <span><i class="fa-regular fa-envelope"></i> <?= e($cv['email']) ?></span>
                    <?php if ($cv['telephone']): ?><span><i class="fa-solid fa-phone"></i> <?= e($cv['telephone']) ?></span><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($cv['presentation']): ?>
        <section><h3>Présentation</h3><p><?= nl2br(e($cv['presentation'])) ?></p></section>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-7">
            <section>
                <h3>Expériences professionnelles</h3>
                <?php foreach ($cv['experiences'] as $x): ?>
                    <div class="cv-item">
                        <div class="fw-semibold"><?= e($x['poste']) ?> <span class="badge text-bg-light border"><?= e($x['id_type_contrat']) ?></span></div>
                        <div class="text-muted small"><?= e($x['entreprise']) ?> · <?= date_fr($x['date_debut']) ?> → <?= $x['date_fin'] ? date_fr($x['date_fin']) : "aujourd'hui" ?></div>
                        <?php if ($x['description']): ?><p class="small mb-0"><?= nl2br(e($x['description'])) ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if (!$cv['experiences']): ?><p class="text-muted small">Aucune expérience renseignée.</p><?php endif; ?>
            </section>
            <section>
                <h3>Formation</h3>
                <?php foreach ($cv['cursus'] as $f): ?>
                    <div class="cv-item">
                        <div class="fw-semibold"><?= e($f['diplome']) ?> — <?= e($f['intitule']) ?></div>
                        <div class="text-muted small"><?= e($f['etablissement']) ?> · <?= (int) $f['annee'] ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$cv['cursus']): ?><p class="text-muted small">Aucune formation renseignée.</p><?php endif; ?>
            </section>
        </div>
        <div class="col-md-5">
            <section>
                <h3>Compétences</h3>
                <?php foreach (['technique' => 'Techniques', 'comportementale' => 'Savoir-être'] as $cat => $lib):
                    $liste = array_filter($cv['competences'], fn($c) => $c['categorie'] === $cat);
                    if (!$liste) continue; ?>
                    <div class="small text-uppercase text-muted fw-semibold mt-2 mb-1"><?= $lib ?></div>
                    <?php foreach ($liste as $c): ?>
                        <div class="cv-competence">
                            <span><?= e($c['libelle']) ?></span>
                            <span class="niveau" title="<?= e($c['niveau']) ?>"><?php for ($i = 1; $i <= 4; $i++): ?><i class="<?= $i <= $c['id_niveau'] ? 'plein' : '' ?>"></i><?php endfor; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php if (!$cv['competences']): ?><p class="text-muted small">Aucune compétence renseignée.</p><?php endif; ?>
            </section>
            <?php if ($cv['loisirs']): ?>
                <section>
                    <h3>Centres d'intérêt</h3>
                    <div class="d-flex flex-wrap gap-1"><?php foreach ($cv['loisirs'] as $l): ?><span class="badge text-bg-light border"><?= e($l['libelle']) ?></span><?php endforeach; ?></div>
                </section>
            <?php endif; ?>
        </div>
    </div>
</div>
