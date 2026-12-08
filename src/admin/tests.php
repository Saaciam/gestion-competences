<?php
declare(strict_types=1);

/*
 * Conception des tests psychotechniques :
 *   types de test, questions (4 réponses dont une correcte) et tests exigés par secteur.
 */
$type = (int) ($_GET['type'] ?? 0);
$ici  = 'index.php?page=tests' . ($type ? "&type=$type" : '');

if (is_post()) {
    csrf_check();
    switch (post('action')) {
        case 'ajout_type':
            if (post('libelle') !== '') {
                q('INSERT INTO type_test (libelle, description) VALUES (?,?)', [post('libelle'), post('description') ?: null]);
                $type = (int) db()->lastInsertId();
                journal('test_cree', post('libelle'));
                flash('Type de test créé. Ajoutez maintenant ses questions.');
                redirect("index.php?page=tests&type=$type");
            }
            break;

        case 'modif_type':
            q('UPDATE type_test SET libelle = ?, description = ? WHERE id_type_test = ?', [post('libelle'), post('description') ?: null, $type]);
            flash('Test mis à jour.');
            break;

        case 'suppr_type':
            $passes = (int) q('SELECT COUNT(*) FROM passage_test WHERE id_type_test = ?', [$type])->fetchColumn();
            if ($passes) {
                flash("Ce test a déjà été passé $passes fois : il ne peut pas être supprimé (les résultats seraient perdus).", 'warning');
                break;
            }
            q('DELETE FROM type_test WHERE id_type_test = ?', [$type]);
            flash('Test supprimé.');
            redirect('index.php?page=tests');

        case 'ajout_question':
            $reponses = array_map('trim', (array) ($_POST['reponses'] ?? []));
            $bonne    = (int) post('bonne');
            if (post('libelle') === '' || count(array_filter($reponses, 'strlen')) < 2 || ($reponses[$bonne] ?? '') === '') {
                flash('Une question doit avoir un énoncé, au moins 2 réponses et une bonne réponse renseignée.', 'danger');
                break;
            }
            db()->beginTransaction();
            $ordre = (int) q('SELECT COALESCE(MAX(ordre), 0) + 1 FROM question WHERE id_type_test = ?', [$type])->fetchColumn();
            q('INSERT INTO question (id_type_test, libelle, ordre) VALUES (?,?,?)', [$type, post('libelle'), $ordre]);
            $idq = (int) db()->lastInsertId();
            foreach ($reponses as $i => $r) {
                if ($r !== '') {
                    q('INSERT INTO reponse (id_question, libelle, correcte) VALUES (?,?,?)', [$idq, mb_substr($r, 0, 200), (int) ($i === $bonne)]);
                }
            }
            db()->commit();
            flash('Question ajoutée.');
            break;

        case 'suppr_question':
            q('DELETE q FROM question q WHERE q.id_question = ? AND q.id_type_test = ?', [(int) post('id'), $type]);
            flash('Question supprimée.');
            break;

        case 'secteurs':
            // Tests exigés par secteur : duree[id_secteur][id_type_test] = minutes (vide = non exigé)
            db()->beginTransaction();
            q('DELETE FROM secteur_test');
            foreach ((array) ($_POST['duree'] ?? []) as $sec => $types) {
                foreach ((array) $types as $tt => $min) {
                    $min = (int) $min;
                    if ($min > 0 && isset(ref('secteur')[(int) $sec], ref('type_test')[(int) $tt])) {
                        q('INSERT INTO secteur_test VALUES (?,?,?)', [(int) $sec, (int) $tt, min($min, 120)]);
                    }
                }
            }
            db()->commit();
            journal('tests_secteurs', 'Matrice secteurs / tests mise à jour');
            flash('Tests exigés par secteur enregistrés.');
            break;
    }
    redirect($ici);
}

$types = q('SELECT tt.*, (SELECT COUNT(*) FROM question q WHERE q.id_type_test = tt.id_type_test) AS nb_questions,
                   (SELECT COUNT(*) FROM passage_test pt WHERE pt.id_type_test = tt.id_type_test AND pt.date_fin IS NOT NULL) AS nb_passages,
                   (SELECT ROUND(AVG(score)) FROM passage_test pt WHERE pt.id_type_test = tt.id_type_test AND pt.date_fin IS NOT NULL) AS moyenne
              FROM type_test tt ORDER BY tt.libelle')->fetchAll();

$courant = null;
$questions = [];
if ($type) {
    $courant = q('SELECT * FROM type_test WHERE id_type_test = ?', [$type])->fetch() ?: null;
    $questions = q('SELECT * FROM question WHERE id_type_test = ? ORDER BY ordre, id_question', [$type])->fetchAll();
    foreach ($questions as &$qq) {
        $qq['reponses'] = q('SELECT * FROM reponse WHERE id_question = ? ORDER BY id_reponse', [$qq['id_question']])->fetchAll();
    }
    unset($qq);
}

$matrice = [];
foreach (q('SELECT * FROM secteur_test') as $st) {
    $matrice[$st['id_secteur']][$st['id_type_test']] = $st['duree_minutes'];
}

return ['titre' => 'Tests psychotechniques', 'types' => $types, 'courant' => $courant, 'questions' => $questions, 'matrice' => $matrice];
