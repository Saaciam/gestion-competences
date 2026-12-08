<ul class="nav nav-pills mb-3">
    <?php foreach (['' => 'Toutes', 'en_attente' => 'En attente', 'validee' => 'Validées', 'refusee' => 'Refusées'] as $k => $l): ?>
        <li class="nav-item"><a class="nav-link <?= $data['statut'] === $k ? 'active' : '' ?>" href="index.php?page=entreprises<?= $k ? '&amp;statut=' . $k : '' ?>"><?= $l ?></a></li>
    <?php endforeach; ?>
</ul>

<div class="row g-3">
    <?php foreach ($data['entreprises'] as $e): $id = (int) $e['id_entreprise'];
        $abo = $e['abonnement_fin'] && $e['abonnement_fin'] >= date('Y-m-d'); ?>
        <div class="col-xl-6">
            <div class="carte h-100">
                <div class="d-flex gap-3 align-items-start mb-2">
                    <div class="avatar-ent"><?= e(initiales($e['raison_sociale'])) ?></div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?= e($e['raison_sociale']) ?> <span class="text-muted small"><?= e($e['id_statut_juridique']) ?></span></div>
                        <div class="small text-muted"><?= e($e['secteur']) ?> · <?= e($e['ville']) ?>, <?= e($e['adresse']) ?></div>
                    </div>
                    <?= ['en_attente' => '<span class="badge text-bg-warning">En attente</span>', 'validee' => '<span class="badge text-bg-success">Validée</span>', 'refusee' => '<span class="badge text-bg-danger">Refusée</span>'][$e['statut_validation']] ?>
                </div>
                <div class="small mb-2">
                    <i class="fa-regular fa-envelope"></i> <?= e($e['email']) ?> · <i class="fa-solid fa-phone"></i> <?= e($e['tel_standard']) ?>
                    <br><i class="fa-regular fa-calendar"></i> Inscrite le <?= date_fr($e['date_creation']) ?> · dernière connexion : <?= $e['derniere_connexion'] ? il_y_a($e['derniere_connexion']) : 'jamais' ?> · <?= (int) $e['nb_offres'] ?> offre(s)
                </div>
                <?php if ($e['description']): ?><p class="small text-muted"><?= e(mb_strimwidth($e['description'], 0, 180, '…')) ?></p><?php endif; ?>

                <div class="d-flex flex-wrap gap-2 align-items-center border-top pt-2">
                    <?php if ($e['statut_validation'] !== 'validee'): ?>
                        <form method="post" action="index.php?page=entreprises"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
                            <button class="btn btn-sm btn-success" name="action" value="valider"><i class="fa-solid fa-check"></i> Valider</button></form>
                    <?php endif; ?>
                    <?php if ($e['statut_validation'] === 'en_attente'): ?>
                        <form method="post" action="index.php?page=entreprises" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
                            <input class="form-control form-control-sm" name="motif" placeholder="Motif du refus">
                            <button class="btn btn-sm btn-outline-danger" name="action" value="refuser" data-confirm-bouton="Refuser cette inscription ?">Refuser</button></form>
                    <?php endif; ?>
                    <?php if ($e['statut_validation'] === 'validee'): ?>
                        <span class="small">CVthèque : <?= $abo ? '<span class="badge text-bg-success">jusqu\'au ' . date_fr($e['abonnement_fin']) . '</span>' : '<span class="badge text-bg-secondary">sans abonnement</span>' ?></span>
                        <form method="post" action="index.php?page=entreprises" class="d-flex gap-1 ms-auto"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="action" value="abonnement">
                            <select class="form-select form-select-sm" name="mois">
                                <option value="1"><?= $abo ? 'Prolonger' : 'Activer' ?> 1 mois</option><option value="3">3 mois</option><option value="6">6 mois</option><option value="12">12 mois</option>
                                <?php if ($abo): ?><option value="0">Arrêter l'abonnement</option><?php endif; ?>
                            </select>
                            <button class="btn btn-sm btn-primary">OK</button></form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$data['entreprises']): ?><p class="text-muted">Aucune entreprise.</p><?php endif; ?>
</div>
