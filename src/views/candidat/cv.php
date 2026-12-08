<?php
$cv  = $data['cv'];
$cpl = $data['completude'];
$val = fn(string $k) => e($cv[$k] ?? '');
$suppr = function (string $action, int $id, string $libelle): string {
    return '<form method="post" action="index.php?page=cv" class="d-inline" data-confirm="Retirer « ' . e($libelle) . ' » ?">'
         . csrf_field() . '<input type="hidden" name="action" value="' . $action . '"><input type="hidden" name="id" value="' . $id . '">'
         . '<button class="btn btn-sm btn-link text-danger" title="Retirer"><i class="fa-regular fa-trash-can"></i></button></form>';
};
?>
<section class="container py-4">
    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
        <h1 class="titre-page mb-0 me-auto">Mon CV</h1>
        <div class="d-flex align-items-center gap-2">
            <div class="progress" style="width:180px;height:10px"><div class="progress-bar bg-<?= couleur_score($cpl['pourcent']) ?>" style="width:<?= $cpl['pourcent'] ?>%"></div></div>
            <strong><?= $cpl['pourcent'] ?> %</strong>
        </div>
        <a class="btn btn-outline-primary" href="index.php?page=cv&amp;apercu=1"><i class="fa-regular fa-eye"></i> Aperçu</a>
    </div>
    <?php if ($cpl['manque']): ?>
        <div class="alert alert-warning small"><strong>Pour pouvoir postuler, il manque :</strong> <?= e(implode(' · ', $cpl['manque'])) ?>.</div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Identité -->
        <div class="col-12">
            <form class="carte" method="post" action="index.php?page=cv" enctype="multipart/form-data">
                <?= csrf_field() ?><input type="hidden" name="action" value="identite">
                <h2 class="h5"><i class="fa-solid fa-user"></i> Identité et coordonnées</h2>
                <div class="row g-3">
                    <div class="col-md-2 text-center">
                        <?php if ($cv['photo']): ?><img id="apercu-photo" class="cv-photo" src="<?= e($cv['photo']) ?>" alt="Photo">
                        <?php else: ?><img id="apercu-photo" class="cv-photo d-none" alt="Photo"><div class="cv-photo cv-initiales" id="initiales"><?= e(initiales($cv['prenom'] . ' ' . $cv['nom'])) ?></div><?php endif; ?>
                        <label class="btn btn-sm btn-outline-secondary mt-2"><i class="fa-solid fa-camera"></i> Photo
                            <input type="file" name="photo" accept="image/*" class="d-none" data-apercu="#apercu-photo"></label>
                    </div>
                    <div class="col-md-10">
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Nom *</label><input class="form-control" name="nom" value="<?= $val('nom') ?>" required></div>
                            <div class="col-md-4"><label class="form-label">Prénom(s) *</label><input class="form-control" name="prenom" value="<?= $val('prenom') ?>" required></div>
                            <div class="col-md-4"><label class="form-label">Date de naissance *</label><input type="date" class="form-control" name="date_naissance" value="<?= $val('date_naissance') ?>" max="<?= date('Y-m-d', strtotime('-16 years')) ?>"></div>
                            <div class="col-md-3"><label class="form-label">Genre *</label><select class="form-select" name="id_genre"><?= options(ref('genre'), $cv['id_genre'], '—') ?></select></div>
                            <div class="col-md-3"><label class="form-label">Situation</label><select class="form-select" name="id_situation"><?= options(ref('situation'), $cv['id_situation'], '—') ?></select></div>
                            <div class="col-md-3"><label class="form-label">Pays *</label><select class="form-select" name="id_pays"><?= options(ref('pays'), $cv['id_pays'], '—') ?></select></div>
                            <div class="col-md-3"><label class="form-label">Ville</label>
                                <select class="form-select" name="id_ville"><option value="">—</option>
                                    <?php $pays = null; foreach (villes() as $v): if ($v['pays'] !== $pays): if ($pays) echo '</optgroup>'; $pays = $v['pays']; ?><optgroup label="<?= e($pays) ?>"><?php endif; ?>
                                        <option value="<?= (int) $v['id_ville'] ?>" <?= (int) $cv['id_ville'] === (int) $v['id_ville'] ? 'selected' : '' ?>><?= e($v['libelle']) ?></option>
                                    <?php endforeach; ?></optgroup>
                                </select></div>
                            <div class="col-md-4"><label class="form-label">Téléphone *</label><input class="form-control" name="telephone" value="<?= $val('telephone') ?>"></div>
                            <div class="col-md-8"><label class="form-label">Adresse</label><input class="form-control" name="adresse" value="<?= $val('adresse') ?>"></div>
                            <div class="col-12"><label class="form-label">Titre du profil *</label><input class="form-control" name="titre_profil" value="<?= $val('titre_profil') ?>" placeholder="Ex. : Comptable confirmé, Développeur web junior…"></div>
                            <div class="col-12"><label class="form-label">Présentation</label><textarea class="form-control" name="presentation" rows="3" placeholder="Quelques lignes sur vous, votre projet professionnel…"><?= $val('presentation') ?></textarea></div>
                        </div>
                    </div>
                </div>
                <div class="text-end mt-3"><button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button></div>
            </form>
        </div>

        <!-- Compétences -->
        <div class="col-lg-6" id="competences">
            <div class="carte h-100">
                <h2 class="h5"><i class="fa-solid fa-layer-group"></i> Compétences <span class="badge text-bg-light"><?= count($cv['competences']) ?></span></h2>
                <form method="post" action="index.php?page=cv" class="row g-2 mb-3">
                    <?= csrf_field() ?><input type="hidden" name="action" value="ajout_competence">
                    <div class="col-7">
                        <select class="form-select" name="id_competence" data-recherche required>
                            <option value="">Choisir une compétence…</option>
                            <?php foreach (competences_par_categorie() as $cat => $liste): ?>
                                <optgroup label="<?= $cat === 'technique' ? 'Techniques' : 'Savoir-être' ?>"><?= options($liste, '') ?></optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-3"><select class="form-select" name="id_niveau"><?= options(ref('niveau'), 2) ?></select></div>
                    <div class="col-2 d-grid"><button class="btn btn-primary" title="Ajouter"><i class="fa-solid fa-plus"></i></button></div>
                </form>
                <?php foreach ($cv['competences'] as $c): ?>
                    <div class="cv-competence">
                        <span><?= e($c['libelle']) ?> <?php if ($c['categorie'] === 'comportementale'): ?><span class="badge text-bg-info">savoir-être</span><?php endif; ?></span>
                        <span class="d-flex align-items-center gap-2">
                            <span class="niveau" title="<?= e($c['niveau']) ?>"><?php for ($i = 1; $i <= 4; $i++): ?><i class="<?= $i <= $c['id_niveau'] ? 'plein' : '' ?>"></i><?php endfor; ?></span>
                            <span class="small text-muted" style="width:90px"><?= e($c['niveau']) ?></span>
                            <?= $suppr('suppr_competence', (int) $c['id_competence'], $c['libelle']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
                <p class="small text-muted mt-2 mb-0">Pour changer un niveau, ajoutez à nouveau la compétence avec le bon niveau.</p>
            </div>
        </div>

        <!-- Formation -->
        <div class="col-lg-6" id="formation">
            <div class="carte h-100">
                <h2 class="h5"><i class="fa-solid fa-graduation-cap"></i> Formation</h2>
                <?php foreach ($cv['cursus'] as $f): ?>
                    <div class="cv-item d-flex justify-content-between">
                        <div><div class="fw-semibold"><?= e($f['diplome']) ?> — <?= e($f['intitule']) ?></div><div class="small text-muted"><?= e($f['etablissement']) ?> · <?= (int) $f['annee'] ?></div></div>
                        <?= $suppr('suppr_cursus', (int) $f['id_cursus'], $f['intitule']) ?>
                    </div>
                <?php endforeach; ?>
                <form method="post" action="index.php?page=cv" class="row g-2 mt-2">
                    <?= csrf_field() ?><input type="hidden" name="action" value="ajout_cursus">
                    <div class="col-md-6"><select class="form-select" name="id_diplome" required><?= options(ref('diplome'), '', 'Diplôme…') ?></select></div>
                    <div class="col-md-6"><input class="form-control" name="intitule" placeholder="Spécialité" required></div>
                    <div class="col-md-8"><input class="form-control" name="etablissement" placeholder="Établissement" required></div>
                    <div class="col-md-4"><input type="number" class="form-control" name="annee" placeholder="Année" min="1960" max="<?= date('Y') + 1 ?>" required></div>
                    <div class="col-12 d-grid"><button class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i> Ajouter la formation</button></div>
                </form>
            </div>
        </div>

        <!-- Expériences -->
        <div class="col-lg-8" id="experiences">
            <div class="carte">
                <h2 class="h5"><i class="fa-solid fa-briefcase"></i> Expériences professionnelles <span class="badge text-bg-light"><?= $cv['annees'] ?> an(s)</span></h2>
                <?php foreach ($cv['experiences'] as $x): ?>
                    <div class="cv-item d-flex justify-content-between">
                        <div><div class="fw-semibold"><?= e($x['poste']) ?> <span class="badge text-bg-light border"><?= e($x['id_type_contrat']) ?></span></div>
                            <div class="small text-muted"><?= e($x['entreprise']) ?> · <?= date_fr($x['date_debut']) ?> → <?= $x['date_fin'] ? date_fr($x['date_fin']) : "aujourd'hui" ?></div></div>
                        <?= $suppr('suppr_experience', (int) $x['id_experience'], $x['poste']) ?>
                    </div>
                <?php endforeach; ?>
                <form method="post" action="index.php?page=cv" class="row g-2 mt-2">
                    <?= csrf_field() ?><input type="hidden" name="action" value="ajout_experience">
                    <div class="col-md-5"><input class="form-control" name="poste" placeholder="Poste occupé" required></div>
                    <div class="col-md-4"><input class="form-control" name="entreprise" placeholder="Entreprise" required></div>
                    <div class="col-md-3"><select class="form-select" name="id_type_contrat"><?= options(ref('type_contrat'), 'CDI') ?></select></div>
                    <div class="col-md-4"><label class="form-label small mb-0">Début</label><input type="date" class="form-control" name="date_debut" required></div>
                    <div class="col-md-4"><label class="form-label small mb-0">Fin</label><input type="date" class="form-control" name="date_fin" id="date_fin"></div>
                    <div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="en_cours" value="1" id="en_cours" data-desactive="#date_fin"><label class="form-check-label" for="en_cours">Poste actuel</label></div></div>
                    <div class="col-12"><textarea class="form-control" name="description" rows="2" placeholder="Missions et réalisations (facultatif)"></textarea></div>
                    <div class="col-12 d-grid"><button class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i> Ajouter l'expérience</button></div>
                </form>
            </div>
        </div>

        <!-- Loisirs -->
        <div class="col-lg-4" id="loisirs">
            <div class="carte">
                <h2 class="h5"><i class="fa-solid fa-futbol"></i> Centres d'intérêt</h2>
                <div class="d-flex flex-wrap gap-1 mb-3">
                    <?php foreach ($cv['loisirs'] as $l): ?>
                        <span class="badge text-bg-light border d-inline-flex align-items-center"><?= e($l['libelle']) ?><?= $suppr('suppr_loisir', (int) $l['id_loisir'], $l['libelle']) ?></span>
                    <?php endforeach; ?>
                </div>
                <form method="post" action="index.php?page=cv" class="input-group">
                    <?= csrf_field() ?><input type="hidden" name="action" value="ajout_loisir">
                    <input class="form-control" name="libelle" placeholder="Ex. : lecture" maxlength="60" required>
                    <button class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>
