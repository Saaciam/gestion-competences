<?php $ent = $data['ent']; $val = fn($k) => e($ent[$k] ?? ''); ?>
<section class="container py-4" style="max-width:960px">
    <h1 class="titre-page">Mon entreprise</h1>
    <?php require __DIR__ . '/_bandeau.php'; ?>
    <div class="row g-3 mb-3">
        <div class="col-md-6"><div class="carte py-3"><span class="text-muted small">Statut du compte</span><br>
            <?= ['en_attente' => '<span class="badge text-bg-warning">En attente de validation</span>', 'validee' => '<span class="badge text-bg-success">Validé</span>', 'refusee' => '<span class="badge text-bg-danger">Refusé</span>'][$ent['statut_validation']] ?></div></div>
        <div class="col-md-6"><div class="carte py-3"><span class="text-muted small">Abonnement CVthèque</span><br>
            <?= abonnement_actif($ent) ? '<span class="badge text-bg-success">Actif jusqu\'au ' . date_fr($ent['abonnement_fin']) . '</span>' : '<span class="badge text-bg-secondary">Inactif</span>' ?></div></div>
    </div>
    <form class="carte" method="post" action="index.php?page=ent_profil">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Raison sociale *</label><input class="form-control" name="raison_sociale" value="<?= $val('raison_sociale') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Statut juridique *</label><select class="form-select" name="id_statut_juridique"><?= options(ref('statut_jur'), $ent['id_statut_juridique']) ?></select></div>
            <div class="col-md-6"><label class="form-label">Secteur *</label><select class="form-select" name="id_secteur"><?= options(ref('secteur'), $ent['id_secteur']) ?></select></div>
            <div class="col-md-6"><label class="form-label">Pays *</label><select class="form-select" name="id_pays"><?= options(ref('pays'), $ent['id_pays']) ?></select></div>
            <div class="col-md-4"><label class="form-label">Ville *</label><input class="form-control" name="ville" value="<?= $val('ville') ?>" required></div>
            <div class="col-md-8"><label class="form-label">Adresse *</label><input class="form-control" name="adresse" value="<?= $val('adresse') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Tél. standard *</label><input class="form-control" name="tel_standard" value="<?= $val('tel_standard') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Tél. commercial</label><input class="form-control" name="tel_commercial" value="<?= $val('tel_commercial') ?>"></div>
            <div class="col-md-4"><label class="form-label">E-mail de contact *</label><input type="email" class="form-control" name="email_contact" value="<?= $val('email_contact') ?>" required></div>
            <div class="col-12"><label class="form-label">Site web</label><input type="url" class="form-control" name="site_web" value="<?= $val('site_web') ?>" placeholder="https://"></div>
            <div class="col-12"><label class="form-label">Présentation (visible sur vos offres)</label><textarea class="form-control" name="description" rows="4"><?= $val('description') ?></textarea></div>
        </div>
        <div class="text-end mt-3"><button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button></div>
    </form>
</section>
