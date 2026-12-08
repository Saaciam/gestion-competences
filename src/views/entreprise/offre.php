<?php $v = $data['v']; $val = fn($k) => e($v[$k] ?? ''); $comp = $data['comp_offre'] ?: ['' => 2]; ?>
<section class="container py-4" style="max-width:1000px">
    <nav class="mb-3"><a href="index.php?page=ent_offres"><i class="fa-solid fa-arrow-left"></i> Mes offres</a></nav>
    <h1 class="titre-page"><?= e($data['titre']) ?></h1>
    <?php if ($data['nb_candidatures']): ?>
        <div class="alert alert-info small">Cette offre a déjà reçu <?= $data['nb_candidatures'] ?> candidature(s) : les scores d'adéquation déjà calculés ne changeront pas si vous modifiez les compétences.</div>
    <?php endif; ?>
    <form method="post" action="index.php?page=ent_offre<?= $data['num'] ? '&amp;id=' . $data['num'] : '' ?>">
        <?= csrf_field() ?>
        <div class="carte mb-4">
            <h2 class="h5">Le poste</h2>
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label">Intitulé du poste *</label><input class="form-control" name="intitule" value="<?= $val('intitule') ?>" maxlength="150" required></div>
                <div class="col-md-4"><label class="form-label">Contrat *</label><select class="form-select" name="id_type_contrat"><?= options(ref('type_contrat'), $v['id_type_contrat'] ?? '') ?></select></div>
                <div class="col-md-5"><label class="form-label">Secteur *</label><select class="form-select" name="id_secteur"><?= options(ref('secteur'), $v['id_secteur'] ?? '') ?></select>
                    <div class="form-text">Le secteur détermine les tests psychotechniques imposés aux candidats.</div></div>
                <div class="col-md-4"><label class="form-label">Ville *</label><input class="form-control" name="ville" value="<?= $val('ville') ?>" required></div>
                <div class="col-md-3"><label class="form-label">Postes à pourvoir</label><input type="number" min="1" class="form-control" name="nombre_postes" value="<?= $val('nombre_postes') ?>"></div>
                <div class="col-12"><label class="form-label">Mission principale *</label><textarea class="form-control" name="mission_principale" rows="2" required><?= $val('mission_principale') ?></textarea></div>
                <div class="col-12"><label class="form-label">Activités principales *</label><textarea class="form-control" name="activite_principale" rows="4" required><?= $val('activite_principale') ?></textarea></div>
            </div>
        </div>

        <div class="carte mb-4">
            <h2 class="h5">Compétences recherchées *</h2>
            <p class="small text-muted">Elles servent à calculer le taux d'adéquation de chaque candidat (70 % du score).</p>
            <div id="lignes-competences">
                <?php foreach ($comp as $idc => $niv): ?>
                    <div class="row g-2 mb-2 ligne-competence">
                        <div class="col-md-7"><select class="form-select" name="comp[]">
                            <option value="">Choisir…</option>
                            <?php foreach (competences_par_categorie() as $cat => $liste): ?><optgroup label="<?= $cat === 'technique' ? 'Techniques' : 'Savoir-être' ?>"><?= options($liste, $idc) ?></optgroup><?php endforeach; ?>
                        </select></div>
                        <div class="col-md-4"><select class="form-select" name="niv[]"><?php foreach (ref('niveau') as $id => $l): ?><option value="<?= $id ?>" <?= $id == $niv ? 'selected' : '' ?>>Niveau minimum : <?= e($l) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-1 d-grid"><button type="button" class="btn btn-outline-danger" data-retirer-ligne title="Retirer"><i class="fa-solid fa-xmark"></i></button></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="ajouter-competence"><i class="fa-solid fa-plus"></i> Ajouter une compétence</button>
        </div>

        <div class="carte mb-4">
            <h2 class="h5">Profil et conditions</h2>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Diplôme minimum</label><select class="form-select" name="id_diplome_min"><?= options(ref('diplome'), $v['id_diplome_min'] ?? '', 'Aucun') ?></select></div>
                <div class="col-md-4"><label class="form-label">Expérience minimum (années)</label><input type="number" min="0" max="30" class="form-control" name="experience_min" value="<?= $val('experience_min') ?>"></div>
                <div class="col-md-4"><label class="form-label">Âge limite</label><input type="number" min="18" max="70" class="form-control" name="age_limite" value="<?= $val('age_limite') ?>" placeholder="Aucun"></div>
                <div class="col-md-4"><label class="form-label">Salaire min. (FCFA / mois)</label><input type="number" min="0" step="5000" class="form-control" name="salaire_min" value="<?= $val('salaire_min') ?>"></div>
                <div class="col-md-4"><label class="form-label">Salaire max. (FCFA / mois)</label><input type="number" min="0" step="5000" class="form-control" name="salaire_max" value="<?= $val('salaire_max') ?>"></div>
                <div class="col-md-4"><label class="form-label">Date limite de candidature *</label><input type="date" class="form-control" name="date_limite" value="<?= $val('date_limite') ?>" min="<?= date('Y-m-d') ?>" required></div>
            </div>
        </div>
        <div class="text-end"><button class="btn btn-primary btn-lg"><i class="fa-solid fa-bullhorn"></i> <?= $data['num'] ? 'Enregistrer les modifications' : 'Publier l\'offre' ?></button></div>
    </form>
</section>
