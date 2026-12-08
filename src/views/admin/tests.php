<?php $c = $data['courant']; ?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="carte mb-4">
            <h2 class="h5">Types de test</h2>
            <div class="list-group mb-3">
                <?php foreach ($data['types'] as $t): ?>
                    <a class="list-group-item list-group-item-action <?= $c && $c['id_type_test'] == $t['id_type_test'] ? 'active' : '' ?>" href="index.php?page=tests&amp;type=<?= (int) $t['id_type_test'] ?>">
                        <div class="d-flex justify-content-between"><strong><?= e($t['libelle']) ?></strong><span class="badge text-bg-light"><?= (int) $t['nb_questions'] ?> q.</span></div>
                        <small><?= (int) $t['nb_passages'] ?> passage(s)<?= $t['moyenne'] !== null ? ' · moyenne ' . (int) $t['moyenne'] . ' %' : '' ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
            <form method="post" action="index.php?page=tests">
                <?= csrf_field() ?><input type="hidden" name="action" value="ajout_type">
                <input class="form-control mb-2" name="libelle" placeholder="Nouveau test (ex. : Attention)" required>
                <input class="form-control mb-2" name="description" placeholder="Description courte">
                <button class="btn btn-outline-primary w-100"><i class="fa-solid fa-plus"></i> Créer le test</button>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <?php if ($c): ?>
            <div class="carte mb-4">
                <form method="post" action="index.php?page=tests&amp;type=<?= (int) $c['id_type_test'] ?>" class="row g-2 align-items-end">
                    <?= csrf_field() ?>
                    <div class="col-md-4"><label class="form-label small">Nom du test</label><input class="form-control" name="libelle" value="<?= e($c['libelle']) ?>" required></div>
                    <div class="col-md-5"><label class="form-label small">Description</label><input class="form-control" name="description" value="<?= e($c['description']) ?>"></div>
                    <div class="col-md-3 d-flex gap-1">
                        <button class="btn btn-primary flex-grow-1" name="action" value="modif_type">Enregistrer</button>
                        <button class="btn btn-outline-danger" name="action" value="suppr_type" data-confirm-bouton="Supprimer ce test et toutes ses questions ?" title="Supprimer"><i class="fa-regular fa-trash-can"></i></button>
                    </div>
                </form>
            </div>

            <div class="carte mb-4">
                <h2 class="h5">Questions (<?= count($data['questions']) ?>)</h2>
                <?php foreach ($data['questions'] as $i => $q): ?>
                    <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between">
                            <strong><?= $i + 1 ?>. <?= e($q['libelle']) ?></strong>
                            <form method="post" action="index.php?page=tests&amp;type=<?= (int) $c['id_type_test'] ?>" data-confirm="Supprimer cette question ?">
                                <?= csrf_field() ?><input type="hidden" name="action" value="suppr_question"><input type="hidden" name="id" value="<?= (int) $q['id_question'] ?>">
                                <button class="btn btn-sm btn-link text-danger"><i class="fa-regular fa-trash-can"></i></button>
                            </form>
                        </div>
                        <ul class="list-unstyled small mb-0 mt-1">
                            <?php foreach ($q['reponses'] as $r): ?>
                                <li class="<?= $r['correcte'] ? 'text-success fw-semibold' : 'text-muted' ?>"><i class="fa-<?= $r['correcte'] ? 'solid fa-circle-check' : 'regular fa-circle' ?>"></i> <?= e($r['libelle']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>

                <form method="post" action="index.php?page=tests&amp;type=<?= (int) $c['id_type_test'] ?>" class="border-top pt-3 mt-3">
                    <?= csrf_field() ?><input type="hidden" name="action" value="ajout_question">
                    <label class="form-label fw-semibold">Nouvelle question</label>
                    <input class="form-control mb-2" name="libelle" placeholder="Énoncé" maxlength="300" required>
                    <?php for ($i = 0; $i < 4; $i++): ?>
                        <div class="input-group input-group-sm mb-1">
                            <span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="bonne" value="<?= $i ?>" <?= $i === 0 ? 'checked' : '' ?> title="Bonne réponse"></span>
                            <input class="form-control" name="reponses[]" placeholder="Réponse <?= $i + 1 ?><?= $i < 2 ? ' *' : '' ?>">
                        </div>
                    <?php endfor; ?>
                    <div class="form-text mb-2">Cochez la bonne réponse. L'ordre des réponses est mélangé pour chaque candidat.</div>
                    <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ajouter la question</button>
                </form>
            </div>
        <?php else: ?>
            <div class="carte mb-4 text-muted">Choisissez un test à gauche pour gérer ses questions.</div>
        <?php endif; ?>

        <form class="carte" method="post" action="index.php?page=tests<?= $c ? '&amp;type=' . (int) $c['id_type_test'] : '' ?>">
            <?= csrf_field() ?><input type="hidden" name="action" value="secteurs">
            <h2 class="h5">Tests exigés par secteur</h2>
            <p class="small text-muted">Durée en minutes ; laisser vide si le test n'est pas exigé pour les offres de ce secteur.</p>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Secteur</th><?php foreach ($data['types'] as $t): ?><th class="text-center small"><?= e($t['libelle']) ?></th><?php endforeach; ?></tr></thead>
                    <tbody>
                    <?php foreach (ref('secteur') as $ids => $libs): ?>
                        <tr><td class="small"><?= e($libs) ?></td>
                            <?php foreach ($data['types'] as $t): ?>
                                <td><input type="number" min="0" max="120" class="form-control form-control-sm text-center" style="width:80px;margin:auto"
                                           name="duree[<?= (int) $ids ?>][<?= (int) $t['id_type_test'] ?>]" value="<?= e($data['matrice'][$ids][$t['id_type_test']] ?? '') ?>"></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer la matrice</button>
        </form>
    </div>
</div>
