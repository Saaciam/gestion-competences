<div class="row g-4">
    <div class="col-xl-8">
        <div class="carte p-0">
            <table class="table align-middle mb-0">
                <thead><tr><th>Membre</th><th>E-mail</th><th>Groupe</th><th>Dernière connexion</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($data['membres'] as $m): $id = (int) $m['id_utilisateur']; ?>
                    <tr>
                        <td class="fw-semibold"><?= e($m['nom_affiche']) ?></td>
                        <td class="small"><?= e($m['email']) ?></td>
                        <td><?= $m['role'] === 'admin' ? '<span class="badge text-bg-dark">Administrateur</span>' : '<span class="badge text-bg-info">Chargé(e) de recrutement</span>' ?></td>
                        <td class="small"><?= $m['derniere_connexion'] ? date_fr($m['derniere_connexion'], true) : 'jamais' ?></td>
                        <td><?= $m['actif'] ? '<span class="badge text-bg-success">Actif</span>' : '<span class="badge text-bg-secondary">Désactivé</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <form method="post" action="index.php?page=equipe" class="d-inline-flex gap-1">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
                                <input type="password" class="form-control form-control-sm" name="mot_de_passe" placeholder="Nouveau mot de passe" style="width:170px" autocomplete="new-password">
                                <button class="btn btn-sm btn-outline-primary" name="action" value="mot_de_passe" title="Changer le mot de passe"><i class="fa-solid fa-key"></i></button>
                                <?php if ($id !== user()['id']): ?>
                                    <button class="btn btn-sm btn-outline-secondary" name="action" value="activation" title="Activer / désactiver"><i class="fa-solid fa-power-off"></i></button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-xl-4">
        <form class="carte" method="post" action="index.php?page=equipe">
            <?= csrf_field() ?><input type="hidden" name="action" value="ajouter">
            <h2 class="h5">Ajouter un membre</h2>
            <input class="form-control mb-2" name="nom" placeholder="Nom complet" required>
            <input type="email" class="form-control mb-2" name="email" placeholder="E-mail de connexion" required>
            <input type="password" class="form-control mb-2" name="mot_de_passe" placeholder="Mot de passe (8 caractères min.)" minlength="8" required autocomplete="new-password">
            <select class="form-select mb-3" name="role"><option value="employe">Chargé(e) de recrutement</option><option value="admin">Administrateur</option></select>
            <button class="btn btn-primary w-100">Ajouter</button>
            <p class="small text-muted mt-3 mb-0">Les chargés de recrutement ont accès à tout le back-office sauf aux référentiels et à la gestion de l'équipe.</p>
        </form>
    </div>
</div>
