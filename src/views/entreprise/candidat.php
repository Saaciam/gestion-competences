<?php $cv = $data['cv']; ?>
<section class="container py-4">
    <nav class="mb-3 no-print"><a href="javascript:history.back()"><i class="fa-solid fa-arrow-left"></i> Retour</a></nav>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="carte"><?php require ROOT . '/src/views/partials/cv_fiche.php'; ?></div>
        </div>
        <div class="col-lg-4 no-print">
            <?php foreach ($data['candidatures'] as $ca): $retour = 'index.php?page=ent_candidat&id=' . (int) $cv['id_candidat']; ?>
                <div class="carte mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h2 class="h6 mb-0"><?= e($ca['intitule']) ?></h2>
                        <?= badge_statut($ca['statut']) ?>
                    </div>
                    <div class="small text-muted mb-3">Candidature du <?= date_fr($ca['date_candidature']) ?></div>
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <div class="jauge jauge-<?= couleur_score($ca['adequation']['score']) ?>" style="--p:<?= $ca['adequation']['score'] ?>"><span><?= $ca['adequation']['score'] ?>%</span></div>
                        <div class="small">Adéquation actuelle<br><span class="text-muted">(<?= (int) $ca['score_adequation'] ?> % au dépôt)</span></div>
                    </div>
                    <ul class="list-unstyled small mb-3">
                        <?php foreach ($ca['adequation']['detail'] as $d): ?>
                            <li><i class="fa-solid <?= $d['taux'] >= 1 ? 'fa-check text-success' : ($d['taux'] > 0 ? 'fa-minus text-warning' : 'fa-xmark text-danger') ?>"></i> <?= e($d['libelle']) ?></li>
                        <?php endforeach; ?>
                        <li><i class="fa-solid <?= $ca['adequation']['diplome_ok'] ? 'fa-check text-success' : 'fa-xmark text-danger' ?>"></i> Diplôme requis</li>
                        <li><i class="fa-solid <?= $ca['adequation']['exp_ok'] ? 'fa-check text-success' : 'fa-xmark text-danger' ?>"></i> Expérience requise</li>
                    </ul>
                    <?php if ($ca['tests']): ?>
                        <div class="small fw-semibold mb-1">Tests psychotechniques</div>
                        <?php foreach ($ca['tests'] as $t): ?>
                            <div class="d-flex justify-content-between small mb-1"><span><?= e($t['libelle']) ?></span>
                                <?= $t['date_fin'] ? '<span class="badge text-bg-' . couleur_score((int) $t['score']) . '">' . (int) $t['score'] . ' %</span>' : '<span class="text-muted">non passé</span>' ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if ($ca['lettre']): ?><div class="small bg-light rounded p-2 my-2">« <?= nl2br(e($ca['lettre'])) ?> »</div><?php endif; ?>
                    <div class="mt-3"><?php require __DIR__ . '/_actions_candidature.php'; ?></div>
                </div>
            <?php endforeach; ?>

            <form class="carte" method="post" action="index.php?page=ent_candidat&amp;id=<?= (int) $cv['id_candidat'] ?>">
                <?= csrf_field() ?><input type="hidden" name="action" value="contacter">
                <h2 class="h6"><i class="fa-regular fa-envelope"></i> Contacter <?= e($cv['prenom']) ?></h2>
                <input class="form-control mb-2" name="objet" placeholder="Objet" required>
                <textarea class="form-control mb-2" name="contenu" rows="4" placeholder="Votre message" required></textarea>
                <button class="btn btn-primary w-100">Envoyer</button>
            </form>
            <button class="btn btn-outline-secondary w-100 mt-3" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimer le CV</button>
        </div>
    </div>
</section>
