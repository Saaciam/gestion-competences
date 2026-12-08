<?php
declare(strict_types=1);

exiger('candidat');
$c   = mon_candidat();
$idc = (int) $c['id_candidat'];
$ici = 'index.php?page=cv';

if (is_post()) {
    csrf_check();
    $action = post('action');

    switch ($action) {
        case 'identite':
            $v = [
                'nom'            => post('nom'),
                'prenom'         => post('prenom'),
                'date_naissance' => valid_date(post('date_naissance')),
                'id_genre'       => isset(ref('genre')[post('id_genre')]) ? post('id_genre') : null,
                'id_situation'   => isset(ref('situation')[post('id_situation')]) ? post('id_situation') : null,
                'id_pays'        => isset(ref('pays')[post('id_pays')]) ? post('id_pays') : null,
                'id_ville'       => (int) post('id_ville') ?: null,
                'telephone'      => post('telephone') ?: null,
                'adresse'        => post('adresse') ?: null,
                'titre_profil'   => post('titre_profil') ?: null,
                'presentation'   => post('presentation') ?: null,
            ];
            $erreurs = [];
            if ($v['nom'] === '' || $v['prenom'] === '') $erreurs[] = 'Nom et prénom obligatoires.';
            if ($v['date_naissance'] && age($v['date_naissance']) < 16) $erreurs[] = 'Vous devez avoir au moins 16 ans.';
            if ($v['telephone'] && !preg_match('/^[0-9 +().-]{8,20}$/', $v['telephone'])) $erreurs[] = 'Téléphone invalide.';
            try {
                $photo = upload_image('photo');
            } catch (RuntimeException $ex) {
                $erreurs[] = $ex->getMessage();
                $photo = null;
            }
            if ($erreurs) {
                flash(implode(' ', $erreurs), 'danger');
                redirect($ici);
            }
            if ($photo) {
                delete_upload($c['photo']);
                $v['photo'] = $photo;
            }
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($v)));
            q("UPDATE candidat SET $set WHERE id_candidat = :id", $v + ['id' => $idc]);
            q('UPDATE utilisateur SET nom_affiche = ? WHERE id_utilisateur = ?', [$v['prenom'] . ' ' . $v['nom'], user()['id']]);
            $_SESSION['user']['nom'] = $v['prenom'] . ' ' . $v['nom'];
            flash('Informations personnelles enregistrées.');
            break;

        case 'ajout_competence':
            $comp = (int) post('id_competence');
            $niv  = (int) post('id_niveau');
            if (isset(ref('competence')[$comp], ref('niveau')[$niv])) {
                q('INSERT INTO candidat_competence VALUES (?,?,?) ON DUPLICATE KEY UPDATE id_niveau = VALUES(id_niveau)', [$idc, $comp, $niv]);
                flash('Compétence « ' . ref('competence')[$comp] . ' » enregistrée.');
            }
            break;

        case 'suppr_competence':
            q('DELETE FROM candidat_competence WHERE id_candidat = ? AND id_competence = ?', [$idc, (int) post('id')]);
            flash('Compétence retirée.');
            break;

        case 'ajout_cursus':
            $annee = (int) post('annee');
            if (!isset(ref('diplome')[(int) post('id_diplome')]) || post('intitule') === '' || post('etablissement') === ''
                || $annee < 1960 || $annee > (int) date('Y') + 1) {
                flash('Formation incomplète : diplôme, spécialité, établissement et année sont obligatoires.', 'danger');
                break;
            }
            q('INSERT INTO cursus (id_candidat, id_diplome, intitule, etablissement, annee) VALUES (?,?,?,?,?)',
              [$idc, (int) post('id_diplome'), post('intitule'), post('etablissement'), $annee]);
            flash('Formation ajoutée.');
            break;

        case 'suppr_cursus':
            q('DELETE FROM cursus WHERE id_cursus = ? AND id_candidat = ?', [(int) post('id'), $idc]);
            flash('Formation retirée.');
            break;

        case 'ajout_experience':
            $debut = valid_date(post('date_debut'));
            $fin   = post('en_cours') ? null : valid_date(post('date_fin'));
            if (post('poste') === '' || post('entreprise') === '' || !$debut || !isset(ref('type_contrat')[post('id_type_contrat')])
                || (!post('en_cours') && (!$fin || $fin < $debut))) {
                flash('Expérience incomplète ou dates incohérentes.', 'danger');
                break;
            }
            q('INSERT INTO experience (id_candidat, poste, entreprise, id_type_contrat, date_debut, date_fin, description) VALUES (?,?,?,?,?,?,?)',
              [$idc, post('poste'), post('entreprise'), post('id_type_contrat'), $debut, $fin, post('description') ?: null]);
            flash('Expérience ajoutée.');
            break;

        case 'suppr_experience':
            q('DELETE FROM experience WHERE id_experience = ? AND id_candidat = ?', [(int) post('id'), $idc]);
            flash('Expérience retirée.');
            break;

        case 'ajout_loisir':
            if (post('libelle') !== '') {
                q('INSERT INTO loisir (id_candidat, libelle) VALUES (?,?)', [$idc, mb_substr(post('libelle'), 0, 60)]);
            }
            break;

        case 'suppr_loisir':
            q('DELETE FROM loisir WHERE id_loisir = ? AND id_candidat = ?', [(int) post('id'), $idc]);
            break;
    }
    $ancre = ['ajout_competence' => '#competences', 'suppr_competence' => '#competences', 'ajout_cursus' => '#formation',
              'suppr_cursus' => '#formation', 'ajout_experience' => '#experiences', 'suppr_experience' => '#experiences',
              'ajout_loisir' => '#loisirs', 'suppr_loisir' => '#loisirs'][$action] ?? '';
    redirect($ici . $ancre);
}

if (isset($_GET['apercu'])) {
    return ['titre' => 'Aperçu de mon CV', 'vue' => 'candidat/cv_apercu', 'cv' => charger_cv($idc)];
}

return [
    'titre'      => 'Mon CV',
    'cv'         => charger_cv($idc),
    'completude' => completude_cv($idc),
];
