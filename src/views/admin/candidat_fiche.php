<?php $cv = $data['cv']; $base = '../'; ?>
<nav class="mb-3"><a href="index.php?page=candidats"><i class="fa-solid fa-arrow-left"></i> Candidats</a></nav>
<div class="row g-4">
    <div class="col-xl-8"><div class="carte"><?php require ROOT . '/src/views/partials/cv_fiche.php'; ?></div></div>
    <div class="col-xl-4">
        <div class="carte mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <span>CV complet à <strong><?= $data['completude']['pourcent'] ?> %</strong></span>
                <form method="post" action="index.php?page=candidats&amp;id=<?= (int) $cv['id_candidat'] ?>" data-confirm="<?= $data['actif'] ? 'Désactiver' : 'Réactiver' ?> ce compte ?">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $cv['id_candidat'] ?>">
                    <button class="btn btn-sm <?= $data['actif'] ? 'btn-outline-danger' : 'btn-outline-success' ?>" name="action" value="activation"><?= $data['actif'] ? 'Désactiver le compte' : 'Réactiver le compte' ?></button>
                </form>
            </div>
            <a class="btn btn-sm btn-outline-primary mt-2" href="../index.php?page=messages&amp;nouveau=1"><i class="fa-regular fa-envelope"></i> Écrire (<?= e($cv['email']) ?>)</a>
        </div>
        <?php foreach ($data['candidatures'] as $ca): ?>
            <div class="carte mb-3">
                <div class="d-flex justify-content-between"><strong class="small"><?= e($ca['intitule']) ?></strong><?= badge_statut($ca['statut']) ?></div>
                <div class="small text-muted mb-2"><?= e($ca['raison_sociale']) ?> · <?= date_fr($ca['date_candidature']) ?> · adéquation <?= (int) $ca['score_adequation'] ?> %</div>
                <?php foreach ($ca['tests'] as $t): ?>
                    <div class="d-flex justify-content-between small"><span><?= e($t['libelle']) ?></span><?= $t['date_fin'] ? '<span class="badge text-bg-' . couleur_score((int) $t['score']) . '">' . (int) $t['score'] . ' %</span>' : '<span class="text-muted">non passé</span>' ?></div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
