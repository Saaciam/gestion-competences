<?php $ca = $data['cand']; ?>
<section class="container py-4" style="max-width:860px">
    <nav class="mb-3"><a href="index.php?page=candidatures"><i class="fa-solid fa-arrow-left"></i> Mes candidatures</a></nav>
    <h1 class="titre-page">Tests psychotechniques</h1>
    <p class="text-muted">Candidature : <strong><?= e($ca['intitule']) ?></strong> chez <?= e($ca['raison_sociale']) ?>.</p>

    <div class="alert alert-info small">
        <i class="fa-solid fa-circle-info"></i> Chaque test est chronométré et ne peut être passé qu'une seule fois.
        Le chronomètre démarre dès que vous cliquez sur « Commencer » et continue même si vous quittez la page.
        Vos résultats ne sont communiqués qu'à l'entreprise concernée.
    </div>

    <?php if (!$data['tests']): ?><div class="carte text-muted">Aucun test n'est exigé pour cette offre.</div><?php endif; ?>
    <?php foreach ($data['tests'] as $t): ?>
        <div class="carte mb-3 d-flex flex-wrap align-items-center gap-3">
            <i class="fa-solid fa-brain fa-2x text-primary"></i>
            <div class="flex-grow-1">
                <h2 class="h5 mb-1"><?= e($t['libelle']) ?></h2>
                <div class="small text-muted"><?= e($t['description']) ?> · <?= (int) $t['nb_questions'] ?> questions · <?= (int) $t['duree_minutes'] ?> minutes</div>
            </div>
            <?php if ($t['date_fin']): ?>
                <div class="text-center"><div class="jauge jauge-<?= couleur_score((int) $t['score']) ?>" style="--p:<?= (int) $t['score'] ?>"><span><?= (int) $t['score'] ?>%</span></div><div class="small text-muted">terminé</div></div>
            <?php elseif ($t['id_passage']): ?>
                <a class="btn btn-warning" href="index.php?page=test&amp;candidature=<?= (int) $ca['id_candidature'] ?>&amp;type=<?= (int) $t['id_type_test'] ?>"><i class="fa-solid fa-play"></i> Reprendre</a>
            <?php else: ?>
                <form method="post" action="index.php?page=test&amp;candidature=<?= (int) $ca['id_candidature'] ?>" data-confirm="Le chronomètre de <?= (int) $t['duree_minutes'] ?> minutes va démarrer. Prêt(e) ?">
                    <?= csrf_field() ?><input type="hidden" name="action" value="demarrer"><input type="hidden" name="type" value="<?= (int) $t['id_type_test'] ?>">
                    <button class="btn btn-primary"><i class="fa-solid fa-play"></i> Commencer</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php if ($data['tests'] && !array_filter($data['tests'], fn($t) => !$t['date_fin'])): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Tous les tests sont terminés : votre candidature a été transmise à l'entreprise.</div>
    <?php endif; ?>
</section>
