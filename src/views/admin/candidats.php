<form class="d-flex gap-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="page" value="candidats">
    <input class="form-control" name="q" value="<?= e($data['q']) ?>" placeholder="Nom, prénom, e-mail, titre du profil…">
    <button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
</form>
<div class="carte p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Candidat</th><th>Titre du profil</th><th>Pays</th><th>E-mail</th><th class="text-center">CV</th><th class="text-center">Compétences</th><th class="text-center">Candidatures</th><th>Inscrit</th><th>Compte</th></tr></thead>
            <tbody>
            <?php foreach ($data['candidats'] as $c): $cpl = completude_cv((int) $c['id_candidat'])['pourcent']; ?>
                <tr>
                    <td><a class="fw-semibold" href="index.php?page=candidats&amp;id=<?= (int) $c['id_candidat'] ?>"><?= e($c['prenom'] . ' ' . $c['nom']) ?></a></td>
                    <td class="small"><?= e($c['titre_profil'] ?: '—') ?></td>
                    <td class="small"><?= e($c['pays'] ?? '—') ?></td>
                    <td class="small"><?= e($c['email']) ?></td>
                    <td class="text-center"><span class="badge text-bg-<?= couleur_score($cpl) ?>"><?= $cpl ?> %</span></td>
                    <td class="text-center"><?= (int) $c['nb_comp'] ?></td>
                    <td class="text-center"><?= (int) $c['nb_cand'] ?></td>
                    <td class="small text-nowrap"><?= date_fr($c['date_creation']) ?></td>
                    <td><?= $c['actif'] ? '<span class="badge text-bg-success">Actif</span>' : '<span class="badge text-bg-secondary">Désactivé</span>' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$data['candidats']): ?><tr><td colspan="9" class="text-center text-muted p-4">Aucun candidat.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
