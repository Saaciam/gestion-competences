<?php $c = $data['c']; $cv = $data['cv']; $s = $data['stats']; ?>
<section class="container py-4">
    <h1 class="titre-page">Bonjour <?= e($c['prenom']) ?> 👋</h1>

    <?php if ($data['en_test']): ?>
        <div class="alert alert-warning d-flex align-items-center gap-3">
            <i class="fa-solid fa-brain fa-2x"></i>
            <div class="flex-grow-1"><strong><?= $data['en_test'] ?> candidature(s)</strong> attendent vos tests psychotechniques. Elles ne seront transmises à l'entreprise qu'une fois les tests passés.</div>
            <a href="index.php?page=candidatures" class="btn btn-warning">Voir</a>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="carte text-center">
                <div class="jauge jauge-xl jauge-<?= couleur_score($cv['pourcent']) ?> mx-auto" style="--p:<?= $cv['pourcent'] ?>"><span><?= $cv['pourcent'] ?>%</span></div>
                <h2 class="h5 mt-3">Complétude de votre CV</h2>
                <?php if ($cv['manque']): ?>
                    <ul class="text-start small text-muted">
                        <?php foreach ($cv['manque'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
                    </ul>
                    <a href="index.php?page=cv" class="btn btn-primary w-100">Compléter mon CV</a>
                <?php else: ?>
                    <p class="text-success small"><i class="fa-solid fa-circle-check"></i> Votre CV est complet : vous pouvez postuler.</p>
                    <a href="index.php?page=cv&amp;apercu=1" class="btn btn-outline-primary w-100">Voir mon CV</a>
                <?php endif; ?>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-4"><div class="mini-stat"><strong><?= (int) $s['total'] ?></strong><span>envoyées</span></div></div>
                <div class="col-4"><div class="mini-stat"><strong><?= (int) $s['avancees'] ?></strong><span>en cours</span></div></div>
                <div class="col-4"><div class="mini-stat"><strong><?= (int) $s['retenues'] ?></strong><span>retenues</span></div></div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="carte mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Offres faites pour vous</h2>
                    <a href="index.php?page=offres" class="small">Toutes les offres</a>
                </div>
                <?php foreach ($data['suggestions'] as $o): ?>
                    <a class="ligne-lien" href="index.php?page=offre&amp;id=<?= (int) $o['num_appel_offre'] ?>">
                        <div class="jauge jauge-<?= couleur_score($o['score']) ?>" style="--p:<?= $o['score'] ?>"><span><?= $o['score'] ?>%</span></div>
                        <div class="flex-grow-1"><div class="fw-semibold"><?= e($o['intitule']) ?></div><div class="small text-muted"><?= e($o['raison_sociale']) ?> · <?= e($o['ville']) ?></div></div>
                        <i class="fa-solid fa-chevron-right text-muted"></i>
                    </a>
                <?php endforeach; ?>
                <?php if (!$data['suggestions']): ?><p class="text-muted mb-0">Aucune nouvelle offre pour le moment.</p><?php endif; ?>
            </div>

            <div class="carte">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Suivi de mes candidatures</h2>
                    <a href="index.php?page=candidatures" class="small">Tout voir</a>
                </div>
                <?php foreach ($data['candidatures'] as $ca): ?>
                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <div class="flex-grow-1"><div class="fw-semibold"><?= e($ca['intitule']) ?></div><div class="small text-muted"><?= e($ca['raison_sociale']) ?> · mis à jour <?= il_y_a($ca['date_maj']) ?></div></div>
                        <?= badge_statut($ca['statut']) ?>
                    </div>
                <?php endforeach; ?>
                <?php if (!$data['candidatures']): ?><p class="text-muted mb-0">Vous n'avez pas encore postulé.</p><?php endif; ?>
            </div>
        </div>
    </div>
</section>
