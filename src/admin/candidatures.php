<?php
declare(strict_types=1);

$statut = (string) ($_GET['statut'] ?? '');
$sql = 'SELECT ca.*, a.intitule, e.raison_sociale, c.id_candidat, c.prenom, c.nom,
               (SELECT ROUND(AVG(pt.score)) FROM passage_test pt WHERE pt.id_candidature = ca.id_candidature AND pt.date_fin IS NOT NULL) AS score_tests,
               DATEDIFF(CURDATE(), a.date_limite) AS jours_apres_cloture
          FROM candidature ca
          JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
          JOIN entreprise e  ON e.id_entreprise = a.id_entreprise
          JOIN candidat c    ON c.id_candidat = ca.id_candidat';
$p = [];
if (isset(STATUTS[$statut])) {
    $sql .= ' WHERE ca.statut = ?';
    $p[] = $statut;
}
$sql .= ' ORDER BY ca.date_candidature DESC';

return ['titre' => 'Toutes les candidatures', 'statut' => $statut, 'candidatures' => q($sql, $p)->fetchAll()];
