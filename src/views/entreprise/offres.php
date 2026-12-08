<?php $ent = $data['ent']; ?>
<section class="container py-4">
    <div class="d-flex align-items-center mb-3">
        <h1 class="titre-page mb-0 me-auto">Mes appels d'offres</h1>
        <?php if (entreprise_validee($ent)): ?><a class="btn btn-primary" href="index.php?page=ent_offre"><i class="fa-solid fa-plus"></i> Nouvelle offre</a><?php endif; ?>
    </div>
    <?php require __DIR__ . '/_bandeau.php'; ?>
    <div class="carte p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>N°</th><th>Intitulé</th><th>Secteur</th><th>Contrat</th><th>Publiée</th><th>Clôture</th><th>État</th><th class="text-center">Candidatures</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($data['offres'] as $o): $n = (int) $o['num_appel_offre']; $expiree = $o['date_limite'] < date('Y-m-d'); ?>
                    <tr>
                        <td><?= $n ?></td>
                        <td class="fw-semibold"><a href="index.php?page=offre&amp;id=<?= $n ?>" target="_blank"><?= e($o['intitule']) ?></a></td>
                        <td class="small"><?= e($o['secteur']) ?></td>
                        <td><?= e($o['id_type_contrat']) ?></td>
                        <td class="text-nowrap"><?= date_fr($o['date_emission']) ?></td>
                        <td class="text-nowrap"><?= date_fr($o['date_limite']) ?></td>
                        <td><?= $o['statut'] === 'cloturee' ? '<span class="badge text-bg-secondary">Clôturée</span>' : ($expiree ? '<span class="badge text-bg-warning">Expirée</span>' : '<span class="badge text-bg-success">En ligne</span>') ?></td>
                        <td class="text-center"><a href="index.php?page=ent_candidatures&amp;offre=<?= $n ?>"><?= (int) $o['nb'] ?></a><?php if ($o['nouvelles']): ?> <span class="badge text-bg-warning"><?= (int) $o['nouvelles'] ?></span><?php endif; ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="index.php?page=ent_offre&amp;id=<?= $n ?>" title="Modifier"><i class="fa-regular fa-pen-to-square"></i></a>
                            <form method="post" action="index.php?page=ent_offres" class="d-inline" <?= $o['statut'] === 'publiee' ? 'data-confirm="Clôturer cette offre ?"' : '' ?>>
                                <?= csrf_field() ?><input type="hidden" name="num" value="<?= $n ?>">
                                <?php if ($o['statut'] === 'publiee'): ?>
                                    <button class="btn btn-sm btn-outline-secondary" name="action" value="cloturer" title="Clôturer"><i class="fa-solid fa-lock"></i></button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-success" name="action" value="rouvrir" title="Republier"><i class="fa-solid fa-lock-open"></i></button>
                                <?php endif; ?>
                            </form>
                            <?php if (!$o['nb']): ?>
                                <form method="post" action="index.php?page=ent_offres" class="d-inline" data-confirm="Supprimer définitivement cette offre ?">
                                    <?= csrf_field() ?><input type="hidden" name="num" value="<?= $n ?>">
                                    <button class="btn btn-sm btn-outline-danger" name="action" value="supprimer" title="Supprimer"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$data['offres']): ?><tr><td colspan="9" class="text-muted p-4 text-center">Vous n'avez publié aucune offre.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
