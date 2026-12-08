<?php
declare(strict_types=1);

exiger('candidat');
$idc = (int) mon_candidat()['id_candidat'];

if (is_post()) {
    csrf_check();
    // Retrait d'une candidature tant qu'elle n'est pas traitée
    if (post('action') === 'retirer') {
        $n = q("DELETE FROM candidature WHERE id_candidature = ? AND id_candidat = ? AND statut IN ('en_test','envoyee')",
               [(int) post('id'), $idc])->rowCount();
        if ($n) {
            journal('candidature_retiree', 'Candidature n° ' . (int) post('id'));
            flash('Candidature retirée.');
        } else {
            flash('Cette candidature est déjà en cours de traitement et ne peut plus être retirée.', 'warning');
        }
    }
    redirect('index.php?page=candidatures');
}

$liste = q('SELECT ca.*, a.intitule, a.ville, a.date_limite, a.statut AS statut_offre, e.raison_sociale
              FROM candidature ca
              JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
              JOIN entreprise e  ON e.id_entreprise = a.id_entreprise
             WHERE ca.id_candidat = ? ORDER BY ca.date_candidature DESC', [$idc])->fetchAll();

foreach ($liste as &$l) {
    $l['tests'] = tests_candidature((int) $l['id_candidature']);
}
unset($l);

return ['titre' => 'Mes candidatures', 'liste' => $liste];
