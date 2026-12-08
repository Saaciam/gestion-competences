<?php $s = $data['stats']; ?>
<div class="row g-3 mb-4">
    <?php foreach ([['candidats', 'Candidats', 'fa-user-graduate', 'primary', 'candidats'], ['entreprises', 'Entreprises clientes', 'fa-building', 'dark', 'entreprises'],
                    ['offres', 'Offres ouvertes', 'fa-bullhorn', 'info', 'offres'], ['candidatures', 'Candidatures', 'fa-folder-open', 'warning', 'candidatures'],
                    ['tests', 'Tests passés', 'fa-brain', 'secondary', 'tests'], ['retenues', 'Recrutements', 'fa-circle-check', 'success', 'candidatures&amp;statut=retenue']] as [$k, $l, $i, $c, $lien]): ?>
        <div class="col-6 col-xl-2"><a class="tuile border-<?= $c ?>" href="index.php?page=<?= $lien ?>"><i class="fa-solid <?= $i ?> text-<?= $c ?>"></i><div><div class="valeur"><?= $s[$k] ?></div><div class="libelle"><?= $l ?></div></div></a></div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="carte mb-4">
            <h2 class="h5"><i class="fa-solid fa-hourglass-half text-warning"></i> Entreprises à valider (RG1) <span class="badge text-bg-warning"><?= count($data['a_valider']) ?></span></h2>
            <?php foreach ($data['a_valider'] as $e): ?>
                <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                    <div class="avatar-ent"><?= e(initiales($e['raison_sociale'])) ?></div>
                    <div class="flex-grow-1"><div class="fw-semibold"><?= e($e['raison_sociale']) ?> <span class="small text-muted">(<?= e($e['id_statut_juridique']) ?>)</span></div>
                        <div class="small text-muted"><?= e($e['secteur']) ?> · <?= e($e['ville']) ?> · inscrite <?= il_y_a($e['date_creation']) ?></div></div>
                    <form method="post" action="index.php?page=entreprises" class="d-flex gap-1">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $e['id_entreprise'] ?>">
                        <button class="btn btn-sm btn-success" name="action" value="valider"><i class="fa-solid fa-check"></i> Valider</button>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?page=entreprises&amp;statut=en_attente">Détails</a>
                    </form>
                </div>
            <?php endforeach; ?>
            <?php if (!$data['a_valider']): ?><p class="text-muted mb-0">Aucune inscription en attente.</p><?php endif; ?>
        </div>

        <div class="carte">
            <h2 class="h5">Activité récente</h2>
            <ul class="list-unstyled mb-0 small">
                <?php foreach ($data['activite'] as $h): ?>
                    <li class="py-1 border-bottom"><span class="text-muted"><?= date_fr($h['date_action'], true) ?></span> · <strong><?= e($h['nom_affiche'] ?? 'Système') ?></strong> · <?= e(str_replace('_', ' ', $h['action'])) ?> <span class="text-muted"><?= e($h['details']) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <a class="small d-block mt-2" href="index.php?page=historique">Tout l'historique</a>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="carte mb-4">
            <h2 class="h5">Candidatures par statut</h2>
            <?php $total = max(1, array_sum($data['par_statut'])); foreach (STATUTS as $k => [$lib, $coul]): $n = (int) ($data['par_statut'][$k] ?? 0); ?>
                <div class="d-flex align-items-center gap-2 mb-2 small">
                    <span style="width:130px"><?= e($lib) ?></span>
                    <div class="progress flex-grow-1" style="height:10px"><div class="progress-bar bg-<?= $coul ?>" style="width:<?= round(100 * $n / $total) ?>%"></div></div>
                    <strong style="width:28px" class="text-end"><?= $n ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="carte mb-4">
            <h2 class="h5">Compétences les plus demandées</h2>
            <?php $max = max(1, ...array_map(fn($c) => (int) $c['nb'], $data['top_competences'] ?: [['nb' => 1]])); foreach ($data['top_competences'] as $c): ?>
                <div class="d-flex align-items-center gap-2 mb-2 small">
                    <span style="width:170px" class="text-truncate"><?= e($c['libelle']) ?></span>
                    <div class="progress flex-grow-1" style="height:10px"><div class="progress-bar" style="width:<?= round(100 * $c['nb'] / $max) ?>%"></div></div>
                    <strong style="width:28px" class="text-end"><?= (int) $c['nb'] ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="carte">
            <h2 class="h5">Résultats moyens aux tests</h2>
            <table class="table table-sm mb-0">
                <?php foreach ($data['moyennes_tests'] as $t): ?>
                    <tr><td><?= e($t['libelle']) ?></td><td class="text-muted small"><?= (int) $t['nb'] ?> passage(s)</td><td class="text-end"><span class="badge text-bg-<?= couleur_score((int) $t['moyenne']) ?>"><?= (int) $t['moyenne'] ?> %</span></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>
