<?php $f = $data['f']; $retour = 'index.php?page=ent_candidatures' . ($f['offre'] ? '&offre=' . $f['offre'] : '') . ($f['statut'] ? '&statut=' . $f['statut'] : ''); ?>
<section class="container py-4">
    <h1 class="titre-page">Candidatures reçues</h1>
    <form class="carte d-flex flex-wrap gap-2 mb-3 py-3" method="get" action="index.php">
        <input type="hidden" name="page" value="ent_candidatures">
        <select class="form-select w-auto" name="offre" onchange="this.form.submit()"><?= options($data['offres'], $f['offre'], 'Toutes mes offres') ?></select>
        <select class="form-select w-auto" name="statut" onchange="this.form.submit()"><?= options(array_map(fn($s) => $s[0], STATUTS), $f['statut'], 'Tous les statuts') ?></select>
        <span class="ms-auto small text-muted align-self-center">Classement : 60 % adéquation + 40 % tests</span>
    </form>

    <div class="carte p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Candidat</th><th>Offre</th><th class="text-center">Adéquation</th><th class="text-center">Tests</th><th>Reçue</th><th>Statut</th><th class="text-end">Décision</th></tr></thead>
                <tbody>
                <?php foreach ($data['candidatures'] as $ca): ?>
                    <tr class="<?= $ca['statut'] === 'en_test' ? 'opacity-75' : '' ?>">
                        <td>
                            <a class="d-flex align-items-center gap-2 text-decoration-none" href="index.php?page=ent_candidat&amp;id=<?= (int) $ca['id_candidat'] ?>">
                                <?php if ($ca['photo']): ?><img class="avatar" src="<?= e($ca['photo']) ?>" alt=""><?php else: ?><span class="avatar avatar-init"><?= e(initiales($ca['prenom'] . ' ' . $ca['nom'])) ?></span><?php endif; ?>
                                <span><span class="fw-semibold"><?= e($ca['prenom'] . ' ' . $ca['nom']) ?></span><br><span class="small text-muted"><?= e($ca['titre_profil']) ?></span></span>
                            </a>
                        </td>
                        <td class="small"><?= e($ca['intitule']) ?></td>
                        <td class="text-center"><span class="badge text-bg-<?= couleur_score((int) $ca['score_adequation']) ?>"><?= (int) $ca['score_adequation'] ?> %</span></td>
                        <td class="text-center"><?= $ca['score_tests'] !== null ? '<span class="badge text-bg-' . couleur_score((int) $ca['score_tests']) . '">' . (int) $ca['score_tests'] . ' %</span>' : '<span class="text-muted small">—</span>' ?></td>
                        <td class="small text-nowrap"><?= date_fr($ca['date_candidature']) ?></td>
                        <td><?= badge_statut($ca['statut']) ?><?php if ($ca['date_entretien']): ?><div class="small text-muted"><?= date_fr($ca['date_entretien'], true) ?></div><?php endif; ?></td>
                        <td class="text-end text-nowrap"><?php require __DIR__ . '/_actions_candidature.php'; ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$data['candidatures']): ?><tr><td colspan="7" class="text-center text-muted p-4">Aucune candidature pour ces critères.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
