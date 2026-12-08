<?php $t = $data['test']; $ca = $data['cand']; ?>
<section class="container py-4" style="max-width:860px">
    <div class="chrono-barre">
        <div><strong><?= e($t['libelle']) ?></strong> <span class="text-muted small">· <?= count($data['questions']) ?> questions</span></div>
        <div class="chrono" id="chrono" data-secondes="<?= (int) $data['secondes'] ?>"><i class="fa-regular fa-clock"></i> <span>--:--</span></div>
    </div>

    <form method="post" id="form-test" action="index.php?page=test&amp;candidature=<?= (int) $ca['id_candidature'] ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="terminer">
        <input type="hidden" name="type" value="<?= (int) $t['id_type_test'] ?>">
        <?php foreach ($data['questions'] as $i => $q): ?>
            <fieldset class="carte mb-3 question">
                <legend class="h6"><span class="badge text-bg-primary me-2"><?= $i + 1 ?></span><?= e($q['libelle']) ?></legend>
                <?php foreach ($q['reponses'] as $r): ?>
                    <label class="choix">
                        <input type="radio" name="q[<?= (int) $q['id_question'] ?>]" value="<?= (int) $r['id_reponse'] ?>">
                        <span><?= e($r['libelle']) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
        <div class="d-flex justify-content-between align-items-center">
            <span class="small text-muted" id="compteur-reponses">0 / <?= count($data['questions']) ?> réponses</span>
            <button class="btn btn-primary btn-lg" data-confirmer-envoi><i class="fa-solid fa-flag-checkered"></i> Terminer le test</button>
        </div>
    </form>
</section>
