<section class="container py-5">
    <div class="carte carte-auth mx-auto">
        <div class="text-center mb-4">
            <img src="assets/img/gdc-icone.svg" alt="" width="56">
            <h1 class="h3 mt-2">Connexion</h1>
            <p class="text-muted">Candidats, entreprises et équipe du cabinet.</p>
        </div>
        <?php if ($data['erreur']): ?><div class="alert alert-danger"><?= e($data['erreur']) ?></div><?php endif; ?>
        <form method="post" action="index.php?page=connexion">
            <?= csrf_field() ?>
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" name="email" placeholder="E-mail" value="<?= e($data['email']) ?>" required autofocus>
                <label for="email">Adresse e-mail</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" placeholder="Mot de passe" required>
                <label for="mot_de_passe">Mot de passe</label>
            </div>
            <button class="btn btn-primary btn-lg w-100">Se connecter</button>
        </form>
        <p class="text-center mt-4 mb-0">Pas encore de compte ? <a href="index.php?page=inscription">Inscrivez-vous</a></p>
    </div>
</section>
