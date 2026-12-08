<?php
declare(strict_types=1);

$num   = (int) ($_GET['id'] ?? 0);
$offre = q('SELECT a.*, e.raison_sociale, e.description AS desc_entreprise, e.ville AS ville_entreprise, e.site_web,
                   e.id_utilisateur AS id_user_entreprise, s.libelle AS secteur, tc.libelle AS contrat, d.libelle AS diplome
              FROM appel_offre a
              JOIN entreprise e    ON e.id_entreprise = a.id_entreprise
              JOIN secteur s       ON s.id_secteur = a.id_secteur
              JOIN type_contrat tc ON tc.id_type_contrat = a.id_type_contrat
              LEFT JOIN diplome d  ON d.id_diplome = a.id_diplome_min
             WHERE a.num_appel_offre = ?', [$num])->fetch();

if (!$offre) {
    flash("Cet appel d'offres n'existe pas.", 'warning');
    redirect('index.php?page=offres');
}

$ouverte = $offre['statut'] === 'publiee' && $offre['date_limite'] >= date('Y-m-d');

/* ---------- Candidature (POST) ---------- */
if (is_post()) {
    csrf_check();
    exiger('candidat');
    $idc = (int) mon_candidat()['id_candidat'];

    if (!$ouverte) {
        flash('Cet appel d\'offres est clôturé.', 'warning');
        redirect("index.php?page=offre&id=$num");
    }
    if (q('SELECT 1 FROM candidature WHERE id_candidat = ? AND num_appel_offre = ?', [$idc, $num])->fetchColumn()) {
        flash('Vous avez déjà postulé à cette offre.', 'info');
        redirect('index.php?page=candidatures');
    }
    $cv = completude_cv($idc);
    if ($cv['pourcent'] < 100) {                                           // RG4
        flash('Complétez votre CV à 100 % avant de postuler : ' . implode(' ; ', $cv['manque']) . '.', 'warning');
        redirect('index.php?page=cv');
    }
    $age = age(mon_candidat()['date_naissance']);
    if ($offre['age_limite'] && $age > $offre['age_limite']) {
        flash("Cette offre est limitée aux candidats de {$offre['age_limite']} ans maximum.", 'warning');
        redirect("index.php?page=offre&id=$num");
    }

    $score = score_adequation($idc, $num)['score'];
    $tests = (int) q('SELECT COUNT(*) FROM secteur_test WHERE id_secteur = ?', [$offre['id_secteur']])->fetchColumn();
    q('INSERT INTO candidature (id_candidat, num_appel_offre, lettre, score_adequation, statut) VALUES (?,?,?,?,?)',
      [$idc, $num, post('lettre') ?: null, $score, $tests ? 'en_test' : 'envoyee']);
    $id_cand = (int) db()->lastInsertId();

    journal('candidature', "Offre n° $num ({$offre['intitule']})");
    envoyer_message(user()['id'], (int) $offre['id_user_entreprise'], 'Nouvelle candidature : ' . $offre['intitule'],
        user()['nom'] . " a postulé à votre offre « {$offre['intitule']} » (adéquation : $score %)."
        . ($tests ? "\nLe candidat doit encore passer les tests psychotechniques." : ''), $id_cand);

    if ($tests) {
        flash("Candidature enregistrée. Dernière étape : $tests test(s) psychotechnique(s) à passer.", 'info');
        redirect("index.php?page=test&candidature=$id_cand");
    }
    flash('Votre candidature a bien été envoyée.');
    redirect('index.php?page=candidatures');
}

/* ---------- Affichage ---------- */
$competences = q('SELECT c.libelle, c.categorie, n.libelle AS niveau, aoc.id_niveau_min
                    FROM appel_offre_competence aoc
                    JOIN competence c ON c.id_competence = aoc.id_competence
                    JOIN niveau_maitrise n ON n.id_niveau = aoc.id_niveau_min
                   WHERE aoc.num_appel_offre = ? ORDER BY c.categorie, c.libelle', [$num])->fetchAll();

$candidat = null;
if (role() === 'candidat' && mon_candidat()) {
    $idc = (int) mon_candidat()['id_candidat'];
    $candidat = [
        'adequation'  => score_adequation($idc, $num),
        'cv'          => completude_cv($idc),
        'candidature' => q('SELECT * FROM candidature WHERE id_candidat = ? AND num_appel_offre = ?', [$idc, $num])->fetch(),
    ];
}

return [
    'titre'       => $offre['intitule'],
    'offre'       => $offre,
    'ouverte'     => $ouverte,
    'competences' => $competences,
    'tests'       => q('SELECT tt.libelle, st.duree_minutes FROM secteur_test st JOIN type_test tt ON tt.id_type_test = st.id_type_test
                         WHERE st.id_secteur = ?', [$offre['id_secteur']])->fetchAll(),
    'candidat'    => $candidat,
    'nb_candidatures' => (int) q('SELECT COUNT(*) FROM candidature WHERE num_appel_offre = ?', [$num])->fetchColumn(),
];
