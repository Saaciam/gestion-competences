<?php
declare(strict_types=1);

/*
 * Tests psychotechniques (RG5)
 *  GET  ?candidature=X               → liste des tests à passer pour cette candidature
 *  POST action=demarrer, type=T      → crée le passage (le chrono démarre côté serveur)
 *  GET  ?candidature=X&type=T        → questionnaire du passage en cours
 *  POST action=terminer, type=T      → correction et score
 */
exiger('candidat');
$idc  = (int) mon_candidat()['id_candidat'];
$idca = (int) ($_GET['candidature'] ?? 0);

$cand = q('SELECT ca.*, a.intitule, e.raison_sociale FROM candidature ca
             JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
             JOIN entreprise e ON e.id_entreprise = a.id_entreprise
            WHERE ca.id_candidature = ? AND ca.id_candidat = ?', [$idca, $idc])->fetch();
if (!$cand) {
    flash('Candidature introuvable.', 'warning');
    redirect('index.php?page=candidatures');
}

$tests = tests_candidature($idca);
$ici   = "index.php?page=test&candidature=$idca";
$type  = (int) ($_GET['type'] ?? $_POST['type'] ?? 0);
$test  = null;
foreach ($tests as $t) {
    if ((int) $t['id_type_test'] === $type) {
        $test = $t;
    }
}

if (is_post()) {
    csrf_check();
    if (!$test) {
        redirect($ici);
    }
    if (post('action') === 'demarrer' && !$test['id_passage']) {
        q('INSERT INTO passage_test (id_candidature, id_type_test, duree_minutes) VALUES (?,?,?)',
          [$idca, $type, (int) $test['duree_minutes']]);
        journal('test_demarre', "{$test['libelle']} · candidature n° $idca");
        redirect("$ici&type=$type");
    }
    if (post('action') === 'terminer' && $test['id_passage'] && !$test['date_fin']) {
        $rep = [];
        foreach ((array) ($_POST['q'] ?? []) as $q => $r) {
            $rep[(int) $q] = (int) $r;
        }
        $score = terminer_passage((int) $test['id_passage'], $rep);
        journal('test_termine', "{$test['libelle']} : $score % · candidature n° $idca");
        flash("Test « {$test['libelle']} » terminé. Votre score : $score %.");
    }
    redirect($ici);
}

// Questionnaire en cours
if ($test && $test['id_passage'] && !$test['date_fin']) {
    $fin = strtotime($test['date_debut']) + $test['duree_minutes'] * 60;
    if (time() > $fin + 30) {
        // Temps écoulé sans envoi : on clôt avec les réponses vides.
        $score = terminer_passage((int) $test['id_passage'], []);
        flash("Le temps imparti pour « {$test['libelle']} » est écoulé. Score : $score %.", 'warning');
        redirect($ici);
    }
    $questions = q('SELECT * FROM question WHERE id_type_test = ? ORDER BY ordre, id_question', [$type])->fetchAll();
    foreach ($questions as &$qq) {
        // Ordre des réponses mélangé mais stable pour ce passage
        $qq['reponses'] = q('SELECT id_reponse, libelle FROM reponse WHERE id_question = ? ORDER BY MD5(CONCAT(id_reponse, ?))',
                            [$qq['id_question'], $test['id_passage']])->fetchAll();
    }
    unset($qq);
    return ['titre' => $test['libelle'], 'vue' => 'candidat/test_passage', 'cand' => $cand, 'test' => $test,
            'questions' => $questions, 'secondes' => max(0, $fin - time())];
}

return ['titre' => 'Tests psychotechniques', 'cand' => $cand, 'tests' => $tests];
