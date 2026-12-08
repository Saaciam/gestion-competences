<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

if (!entreprise_validee($ent)) {                                    // RG1
    flash('Votre compte doit être validé par le cabinet avant de publier des offres.', 'warning');
    redirect('index.php?page=ent_tableau');
}

$num   = (int) ($_GET['id'] ?? 0);
$offre = $num ? q('SELECT * FROM appel_offre WHERE num_appel_offre = ? AND id_entreprise = ?', [$num, $ide])->fetch() : null;
if ($num && !$offre) {
    flash('Offre introuvable.', 'warning');
    redirect('index.php?page=ent_offres');
}
$comp_offre = $num ? q('SELECT id_competence, id_niveau_min FROM appel_offre_competence WHERE num_appel_offre = ?', [$num])->fetchAll(PDO::FETCH_KEY_PAIR) : [];

if (is_post()) {
    csrf_check();
    $v = [
        'intitule'            => post('intitule'),
        'id_secteur'          => (int) post('id_secteur'),
        'id_type_contrat'     => post('id_type_contrat'),
        'ville'               => post('ville'),
        'date_limite'         => valid_date(post('date_limite')),
        'nombre_postes'       => max(1, (int) post('nombre_postes')),
        'age_limite'          => (int) post('age_limite') ?: null,
        'experience_min'      => max(0, min(30, (int) post('experience_min'))),
        'id_diplome_min'      => (int) post('id_diplome_min') ?: null,
        'salaire_min'         => (int) post('salaire_min') ?: null,
        'salaire_max'         => (int) post('salaire_max') ?: null,
        'mission_principale'  => post('mission_principale'),
        'activite_principale' => post('activite_principale'),
    ];
    // Compétences : comp[] = id, niv[] = niveau (lignes du formulaire)
    $competences = [];
    foreach ((array) ($_POST['comp'] ?? []) as $i => $idc) {
        $idc = (int) $idc;
        $niv = (int) ($_POST['niv'][$i] ?? 2);
        if (isset(ref('competence')[$idc], ref('niveau')[$niv])) {
            $competences[$idc] = $niv;
        }
    }

    $err = [];
    if ($v['intitule'] === '' || $v['ville'] === '')                 $err[] = 'Intitulé et ville obligatoires.';
    if (!isset(ref('secteur')[$v['id_secteur']]))                    $err[] = 'Secteur invalide.';
    if (!isset(ref('type_contrat')[$v['id_type_contrat']]))          $err[] = 'Type de contrat invalide.';
    if (!$v['date_limite'] || $v['date_limite'] < date('Y-m-d'))     $err[] = 'La date limite doit être aujourd\'hui ou plus tard.';
    if ($v['mission_principale'] === '' || $v['activite_principale'] === '') $err[] = 'Mission et activités obligatoires.';
    if ($v['salaire_min'] && $v['salaire_max'] && $v['salaire_max'] < $v['salaire_min']) $err[] = 'Salaire maximum inférieur au minimum.';
    if (!$competences)                                               $err[] = 'Indiquez au moins une compétence recherchée (RG3).';
    if ($v['age_limite'] !== null && ($v['age_limite'] < 18 || $v['age_limite'] > 70)) $err[] = 'Âge limite entre 18 et 70 ans.';

    if ($err) {
        flash(implode(' ', $err), 'danger');
        $_SESSION['form_offre'] = $_POST;
        redirect('index.php?page=ent_offre' . ($num ? "&id=$num" : ''));
    }

    db()->beginTransaction();
    if ($num) {
        $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($v)));
        q("UPDATE appel_offre SET $set WHERE num_appel_offre = :num", $v + ['num' => $num]);
        q('DELETE FROM appel_offre_competence WHERE num_appel_offre = ?', [$num]);
    } else {
        $v += ['id_entreprise' => $ide, 'date_emission' => date('Y-m-d')];
        q('INSERT INTO appel_offre (' . implode(', ', array_keys($v)) . ') VALUES (:' . implode(', :', array_keys($v)) . ')', $v);
        $num = (int) db()->lastInsertId();
    }
    foreach ($competences as $idc => $niv) {
        q('INSERT INTO appel_offre_competence VALUES (?,?,?)', [$num, $idc, $niv]);
    }
    db()->commit();

    journal($offre ? 'offre_modifiee' : 'offre_publiee', $v['intitule']);
    flash($offre ? 'Offre mise à jour.' : 'Offre publiée : elle est visible par les candidats.');
    redirect('index.php?page=ent_offres');
}

$valeurs = $offre ?: ['date_limite' => date('Y-m-d', strtotime('+30 days')), 'nombre_postes' => 1, 'experience_min' => 0,
                      'id_secteur' => $ent['id_secteur'], 'ville' => $ent['ville'], 'id_type_contrat' => 'CDI'];
if (!empty($_SESSION['form_offre'])) {
    $f = $_SESSION['form_offre'];
    unset($_SESSION['form_offre']);
    $valeurs = array_merge($valeurs, $f);
    $comp_offre = [];
    foreach ((array) ($f['comp'] ?? []) as $i => $c) if ((int) $c) $comp_offre[(int) $c] = (int) ($f['niv'][$i] ?? 2);
}

return ['titre' => $num ? "Modifier l'offre" : 'Nouvel appel d\'offres', 'num' => $num, 'v' => $valeurs, 'comp_offre' => $comp_offre,
        'nb_candidatures' => $num ? (int) q('SELECT COUNT(*) FROM candidature WHERE num_appel_offre = ?', [$num])->fetchColumn() : 0];
