<div class="carte p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>N°</th><th>Intitulé</th><th>Entreprise</th><th>Secteur</th><th>Publiée</th><th>Clôture</th><th>État</th><th class="text-center">Candid.</th><th class="text-center">Adéq. moy.</th><th class="text-center">Retenus</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($data['offres'] as $o): $n = (int) $o['num_appel_offre']; $ouverte = $o['statut'] === 'publiee' && $o['date_limite'] >= date('Y-m-d'); ?>
                <tr>
                    <td><?= $n ?></td>
                    <td class="fw-semibold"><a href="../index.php?page=offre&amp;id=<?= $n ?>" target="_blank"><?= e($o['intitule']) ?></a></td>
                    <td><?= e($o['raison_sociale']) ?></td>
                    <td class="small"><?= e($o['secteur']) ?></td>
                    <td class="text-nowrap small"><?= date_fr($o['date_emission']) ?></td>
                    <td class="text-nowrap small"><?= date_fr($o['date_limite']) ?></td>
                    <td><?= $ouverte ? '<span class="badge text-bg-success">Ouverte</span>' : '<span class="badge text-bg-secondary">Clôturée</span>' ?></td>
                    <td class="text-center"><?= (int) $o['nb'] ?></td>
                    <td class="text-center"><?= $o['moyenne'] !== null ? '<span class="badge text-bg-' . couleur_score((int) $o['moyenne']) . '">' . (int) $o['moyenne'] . ' %</span>' : '—' ?></td>
                    <td class="text-center"><?= (int) $o['retenues'] ?> / <?= (int) $o['nombre_postes'] ?></td>
                    <td class="text-end"><?php if ($o['statut'] === 'publiee'): ?>
                        <form method="post" action="index.php?page=offres" data-confirm="Clôturer l'offre n° <?= $n ?> ?"><?= csrf_field() ?><input type="hidden" name="num" value="<?= $n ?>">
                            <button class="btn btn-sm btn-outline-secondary" name="action" value="cloturer" title="Clôturer"><i class="fa-solid fa-lock"></i></button></form>
                    <?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
