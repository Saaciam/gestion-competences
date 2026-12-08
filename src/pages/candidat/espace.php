<?php
declare(strict_types=1);

exiger('candidat');
$c   = mon_candidat();
$idc = (int) $c['id_candidat'];

$candidatures = q('SELECT ca.*, a.intitule, e.raison_sociale FROM candidature ca
                     JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
                     JOIN entreprise e  ON e.id_entreprise = a.id_entreprise
                    WHERE ca.id_candidat = ? ORDER BY ca.date_maj DESC LIMIT 5', [$idc])->fetchAll();

// Offres ouvertes où le candidat n'a pas postulé, triées par adéquation
$suggestions = [];
foreach (q("SELECT a.num_appel_offre, a.intitule, a.ville, e.raison_sociale FROM appel_offre a
              JOIN entreprise e ON e.id_entreprise = a.id_entreprise
             WHERE a.statut = 'publiee' AND a.date_limite >= CURDATE()
               AND a.num_appel_offre NOT IN (SELECT num_appel_offre FROM candidature WHERE id_candidat = ?)", [$idc]) as $o) {
    $o['score'] = score_adequation($idc, (int) $o['num_appel_offre'])['score'];
    $suggestions[] = $o;
}
usort($suggestions, fn($a, $b) => $b['score'] <=> $a['score']);

return [
    'titre'        => 'Mon espace',
    'c'            => $c,
    'cv'           => completude_cv($idc),
    'candidatures' => $candidatures,
    'en_test'      => (int) q("SELECT COUNT(*) FROM candidature WHERE id_candidat = ? AND statut = 'en_test'", [$idc])->fetchColumn(),
    'suggestions'  => array_slice($suggestions, 0, 4),
    'stats'        => q("SELECT COUNT(*) AS total, SUM(statut IN ('preselectionnee','entretien')) AS avancees,
                                SUM(statut = 'retenue') AS retenues FROM candidature WHERE id_candidat = ?", [$idc])->fetch(),
];
