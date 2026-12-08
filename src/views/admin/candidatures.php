<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link <?= $data['statut'] === '' ? 'active' : '' ?>" href="index.php?page=candidatures">Toutes</a></li>
    <?php foreach (STATUTS as $k => [$l]): ?>
        <li class="nav-item"><a class="nav-link <?= $data['statut'] === $k ? 'active' : '' ?>" href="index.php?page=candidatures&amp;statut=<?= $k ?>"><?= e($l) ?></a></li>
    <?php endforeach; ?>
</ul>
<div class="carte p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>N°</th><th>Candidat</th><th>Offre</th><th>Entreprise</th><th>Date</th><th class="text-center">Adéquation</th><th class="text-center">Tests</th><th>Statut</th></tr></thead>
            <tbody>
            <?php foreach ($data['candidatures'] as $ca): ?>
                <tr>
                    <td><?= (int) $ca['id_candidature'] ?></td>
                    <td><a href="index.php?page=candidats&amp;id=<?= (int) $ca['id_candidat'] ?>"><?= e($ca['prenom'] . ' ' . $ca['nom']) ?></a></td>
                    <td class="small"><?= e($ca['intitule']) ?></td>
                    <td class="small"><?= e($ca['raison_sociale']) ?></td>
                    <td class="small text-nowrap"><?= date_fr($ca['date_candidature']) ?></td>
                    <td class="text-center"><span class="badge text-bg-<?= couleur_score((int) $ca['score_adequation']) ?>"><?= (int) $ca['score_adequation'] ?> %</span></td>
                    <td class="text-center"><?= $ca['score_tests'] !== null ? '<span class="badge text-bg-' . couleur_score((int) $ca['score_tests']) . '">' . (int) $ca['score_tests'] . ' %</span>' : '—' ?></td>
                    <td><?= badge_statut($ca['statut']) ?>
                        <?php if ($ca['statut'] === 'envoyee' && $ca['jours_apres_cloture'] > 30): ?><span class="badge text-bg-danger" title="RG8 : plus de 30 jours après la clôture">RG8</span><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$data['candidatures']): ?><tr><td colspan="8" class="text-center text-muted p-4">Aucune candidature.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
