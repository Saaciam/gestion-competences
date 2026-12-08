<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

$stats = q("SELECT
              (SELECT COUNT(*) FROM appel_offre WHERE id_entreprise = :e1 AND statut = 'publiee' AND date_limite >= CURDATE()) AS offres,
              (SELECT COUNT(*) FROM candidature ca JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre WHERE a.id_entreprise = :e2) AS candidatures,
              (SELECT COUNT(*) FROM candidature ca JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre WHERE a.id_entreprise = :e3 AND ca.statut = 'envoyee') AS a_traiter,
              (SELECT COUNT(*) FROM candidature ca JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre WHERE a.id_entreprise = :e4 AND ca.statut = 'retenue') AS retenues",
           ['e1' => $ide, 'e2' => $ide, 'e3' => $ide, 'e4' => $ide])->fetch();

// RG8 : candidatures sans réponse plus de 30 jours après la clôture
$en_retard = (int) q("SELECT COUNT(*) FROM candidature ca JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
                       WHERE a.id_entreprise = ? AND ca.statut = 'envoyee' AND DATEDIFF(CURDATE(), a.date_limite) > 30", [$ide])->fetchColumn();

return [
    'titre'     => 'Tableau de bord',
    'ent'       => $ent,
    'stats'     => $stats,
    'en_retard' => $en_retard,
    'offres'    => q("SELECT a.num_appel_offre, a.intitule, a.date_limite, a.statut,
                             COUNT(ca.id_candidature) AS nb, SUM(ca.statut = 'envoyee') AS nouvelles,
                             ROUND(AVG(ca.score_adequation)) AS moyenne
                        FROM appel_offre a LEFT JOIN candidature ca ON ca.num_appel_offre = a.num_appel_offre
                       WHERE a.id_entreprise = ? GROUP BY a.num_appel_offre ORDER BY a.date_emission DESC LIMIT 5", [$ide])->fetchAll(),
    'meilleures' => q("SELECT ca.id_candidature, ca.score_adequation, ca.statut, a.intitule, c.prenom, c.nom, c.titre_profil, c.id_candidat
                         FROM candidature ca
                         JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
                         JOIN candidat c    ON c.id_candidat = ca.id_candidat
                        WHERE a.id_entreprise = ? AND ca.statut IN ('envoyee','preselectionnee')
                        ORDER BY ca.score_adequation DESC LIMIT 5", [$ide])->fetchAll(),
];
