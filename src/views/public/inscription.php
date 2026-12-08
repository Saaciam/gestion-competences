<?php
$v   = $data['v'];
$err = $data['erreurs'];
$t   = $data['type'];
$inv = fn(string $c) => isset($err[$c]) ? ' is-invalid' : '';
$msg = fn(string $c) => isset($err[$c]) ? '<div class="invalid-feedback">' . e($err[$c]) . '</div>' : '';
$val = fn(string $c) => e($v[$c] ?? '');
?>
<section class="container py-5">
    <div class="carte mx-auto" style="max-width:760px">
        <h1 class="h3 text-center mb-4">Créer un compte</h1>
        <div class="choix-type mb-4">
            <a href="index.php?page=inscription&amp;type=candidat" class="<?= $t === 'candidat' ? 'actif' : '' ?>"><i class="fa-solid fa-user-graduate"></i><strong>Je cherche un emploi</strong><span>Compte candidat</span></a>
            <a href="index.php?page=inscription&amp;type=entreprise" class="<?= $t === 'entreprise' ? 'actif' : '' ?>"><i class="fa-solid fa-building"></i><strong>Je recrute</strong><span>Compte entreprise</span></a>
        </div>
        <?php if ($err): ?><div class="alert alert-danger">Vérifiez les champs en rouge.</div><?php endif; ?>
        <form method="post" action="index.php?page=inscription" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="<?= $t ?>">
            <div class="row g-3">
                <?php if ($t === 'candidat'): ?>
                    <div class="col-md-6"><label class="form-label">Nom *</label><input class="form-control<?= $inv('nom') ?>" name="nom" value="<?= $val('nom') ?>" required><?= $msg('nom') ?></div>
                    <div class="col-md-6"><label class="form-label">Prénom(s) *</label><input class="form-control<?= $inv('prenom') ?>" name="prenom" value="<?= $val('prenom') ?>" required><?= $msg('prenom') ?></div>
                <?php else: ?>
                    <div class="col-md-8"><label class="form-label">Raison sociale *</label><input class="form-control<?= $inv('raison_sociale') ?>" name="raison_sociale" value="<?= $val('raison_sociale') ?>" required><?= $msg('raison_sociale') ?></div>
                    <div class="col-md-4"><label class="form-label">Statut juridique *</label><select class="form-select<?= $inv('id_statut_juridique') ?>" name="id_statut_juridique"><?= options(ref('statut_jur'), $v['id_statut_juridique'] ?? '', '— Choisir —') ?></select><?= $msg('id_statut_juridique') ?></div>
                    <div class="col-md-6"><label class="form-label">Secteur d'activité *</label><select class="form-select<?= $inv('id_secteur') ?>" name="id_secteur"><?= options(ref('secteur'), $v['id_secteur'] ?? '', '— Choisir —') ?></select><?= $msg('id_secteur') ?></div>
                    <div class="col-md-6"><label class="form-label">Pays *</label><select class="form-select<?= $inv('id_pays') ?>" name="id_pays"><?= options(ref('pays'), $v['id_pays'] ?? 'CIV') ?></select><?= $msg('id_pays') ?></div>
                    <div class="col-md-4"><label class="form-label">Ville *</label><input class="form-control<?= $inv('ville') ?>" name="ville" value="<?= $val('ville') ?>"><?= $msg('ville') ?></div>
                    <div class="col-md-4"><label class="form-label">Adresse *</label><input class="form-control<?= $inv('adresse') ?>" name="adresse" value="<?= $val('adresse') ?>"><?= $msg('adresse') ?></div>
                    <div class="col-md-4"><label class="form-label">Téléphone standard *</label><input class="form-control<?= $inv('tel_standard') ?>" name="tel_standard" value="<?= $val('tel_standard') ?>"><?= $msg('tel_standard') ?></div>
                <?php endif; ?>
                <div class="col-12"><label class="form-label">Adresse e-mail *</label><input type="email" class="form-control<?= $inv('email') ?>" name="email" value="<?= $val('email') ?>" required><?= $msg('email') ?></div>
                <div class="col-md-6"><label class="form-label">Mot de passe * <small class="text-muted">(8 caractères min.)</small></label><input type="password" class="form-control<?= $inv('mot_de_passe') ?>" name="mot_de_passe" required minlength="8"><?= $msg('mot_de_passe') ?></div>
                <div class="col-md-6"><label class="form-label">Confirmation *</label><input type="password" class="form-control<?= $inv('confirmation') ?>" name="confirmation" required><?= $msg('confirmation') ?></div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input<?= $inv('cgu') ?>" type="checkbox" name="cgu" id="cgu" value="1" <?= !empty($v['cgu']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="cgu">J'accepte que mes informations soient traitées par le cabinet GDC dans le cadre du recrutement.</label>
                        <?= $msg('cgu') ?>
                    </div>
                </div>
                <?php if ($t === 'entreprise'): ?>
                    <div class="col-12"><div class="alert alert-info small mb-0"><i class="fa-solid fa-circle-info"></i> Votre compte sera validé par le cabinet avant la publication de vos premières offres. L'accès à la CVthèque nécessite un abonnement.</div></div>
                <?php endif; ?>
            </div>
            <button class="btn btn-primary btn-lg w-100 mt-4">Créer mon compte</button>
        </form>
    </div>
</section>
