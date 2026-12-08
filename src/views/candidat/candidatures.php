<section class="container py-4">
    <h1 class="titre-page">Mes candidatures</h1>
    <?php if (!$data['liste']): ?>
        <div class="carte text-center py-5">
            <p class="text-muted">Vous n'avez encore postulé à aucune offre.</p>
            <a href="index.php?page=offres" class="btn btn-primary">Voir les offres</a>
        </div>
    <?php endif; ?>

    <?php foreach ($data['liste'] as $ca): ?>
        <div class="carte mb-3">
            <div class="d-flex flex-wrap gap-3 align-items-start">
                <div class="jauge jauge-<?= couleur_score((int) $ca['score_adequation']) ?>" style="--p:<?= (int) $ca['score_adequation'] ?>" title="Adéquation"><span><?= (int) $ca['score_adequation'] ?>%</span></div>
                <div class="flex-grow-1">
                    <h2 class="h5 mb-1"><a href="index.php?page=offre&amp;id=<?= (int) $ca['num_appel_offre'] ?>"><?= e($ca['intitule']) ?></a></h2>
                    <div class="small text-muted"><?= e($ca['raison_sociale']) ?> · <?= e($ca['ville']) ?> · postulé le <?= date_fr($ca['date_candidature']) ?></div>
                </div>
                <div class="text-end"><?= badge_statut($ca['statut']) ?><div class="small text-muted mt-1">mis à jour <?= il_y_a($ca['date_maj']) ?></div></div>
            </div>

            <!-- Frise de suivi (RG7) -->
            <?php
            $etapes = ['Tests', 'Envoyée', 'Présélection', 'Entretien', $ca['statut'] === 'refusee' ? 'Non retenue' : ($ca['statut'] === 'retenue' ? 'Retenue' : 'Décision')];
            $pos    = ['en_test' => 0, 'envoyee' => 1, 'preselectionnee' => 2, 'entretien' => 3, 'retenue' => 5, 'refusee' => 5][$ca['statut']];
            ?>
            <ol class="frise <?= $ca['statut'] === 'refusee' ? 'frise-refus' : '' ?>">
                <?php foreach ($etapes as $i => $lib): ?>
                    <li class="<?= $i < $pos ? 'fait' : ($i === $pos ? 'actuel' : '') ?>"><?= e($lib) ?></li>
                <?php endforeach; ?>
            </ol>

            <?php if ($ca['tests']): ?>
                <div class="d-flex flex-wrap gap-2 align-items-center small">
                    <span class="text-muted">Tests :</span>
                    <?php foreach ($ca['tests'] as $t): ?>
                        <?php if ($t['date_fin']): ?>
                            <span class="badge text-bg-<?= couleur_score((int) $t['score']) ?>"><?= e($t['libelle']) ?> : <?= (int) $t['score'] ?> %</span>
                        <?php else: ?>
                            <span class="badge text-bg-light border"><?= e($t['libelle']) ?> : à passer</span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($ca['date_entretien']): ?>
                <div class="alert alert-info small mt-2 mb-0"><i class="fa-solid fa-calendar-check"></i> Entretien prévu le <?= date_fr($ca['date_entretien'], true) ?>.</div>
            <?php endif; ?>

            <div class="d-flex gap-2 mt-3">
                <?php if ($ca['statut'] === 'en_test'): ?>
                    <a class="btn btn-warning btn-sm" href="index.php?page=test&amp;candidature=<?= (int) $ca['id_candidature'] ?>"><i class="fa-solid fa-brain"></i> Passer mes tests</a>
                <?php endif; ?>
                <?php if (in_array($ca['statut'], ['en_test', 'envoyee'], true)): ?>
                    <form method="post" action="index.php?page=candidatures" data-confirm="Retirer votre candidature à « <?= e($ca['intitule']) ?> » ?">
                        <?= csrf_field() ?><input type="hidden" name="action" value="retirer"><input type="hidden" name="id" value="<?= (int) $ca['id_candidature'] ?>">
                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-rotate-left"></i> Retirer</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
