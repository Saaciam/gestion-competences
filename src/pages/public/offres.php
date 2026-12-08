<?php
declare(strict_types=1);

$f = [
    'q'           => trim((string) ($_GET['q'] ?? '')),
    'secteur'     => (int) ($_GET['secteur'] ?? 0),
    'contrat'     => (string) ($_GET['contrat'] ?? ''),
    'ville'       => trim((string) ($_GET['ville'] ?? '')),
    'competence'  => (int) ($_GET['competence'] ?? 0),
];

$sql = "SELECT a.*, e.raison_sociale, s.libelle AS secteur, tc.libelle AS contrat,
               (SELECT GROUP_CONCAT(c.libelle ORDER BY c.libelle SEPARATOR '|')
                  FROM appel_offre_competence aoc JOIN competence c ON c.id_competence = aoc.id_competence
                 WHERE aoc.num_appel_offre = a.num_appel_offre) AS competences
          FROM appel_offre a
          JOIN entreprise e    ON e.id_entreprise = a.id_entreprise
          JOIN secteur s       ON s.id_secteur = a.id_secteur
          JOIN type_contrat tc ON tc.id_type_contrat = a.id_type_contrat
         WHERE a.statut = 'publiee' AND a.date_limite >= CURDATE()";
$p = [];
if ($f['q'] !== '') {
    $sql .= ' AND (a.intitule LIKE :q1 OR a.mission_principale LIKE :q2 OR e.raison_sociale LIKE :q3)';
    $p['q1'] = $p['q2'] = $p['q3'] = '%' . $f['q'] . '%';
}
if ($f['secteur']) {
    $sql .= ' AND a.id_secteur = :secteur';
    $p['secteur'] = $f['secteur'];
}
if ($f['contrat'] !== '') {
    $sql .= ' AND a.id_type_contrat = :contrat';
    $p['contrat'] = $f['contrat'];
}
if ($f['ville'] !== '') {
    $sql .= ' AND a.ville = :ville';
    $p['ville'] = $f['ville'];
}
if ($f['competence']) {
    $sql .= ' AND EXISTS (SELECT 1 FROM appel_offre_competence x WHERE x.num_appel_offre = a.num_appel_offre AND x.id_competence = :comp)';
    $p['comp'] = $f['competence'];
}
$sql .= ' ORDER BY a.date_emission DESC, a.num_appel_offre DESC';

$offres = q($sql, $p)->fetchAll();

// Pour un candidat connecté : score d'adéquation et candidatures déjà envoyées.
$scores = $deja = [];
if (role() === 'candidat' && mon_candidat()) {
    $idc = (int) mon_candidat()['id_candidat'];
    foreach ($offres as $o) {
        $scores[$o['num_appel_offre']] = score_adequation($idc, (int) $o['num_appel_offre'])['score'];
    }
    $deja = q('SELECT num_appel_offre FROM candidature WHERE id_candidat = ?', [$idc])->fetchAll(PDO::FETCH_COLUMN);
}

return [
    'titre'  => "Appels d'offres",
    'f'      => $f,
    'offres' => $offres,
    'scores' => $scores,
    'deja'   => $deja,
    'villes' => q("SELECT DISTINCT ville FROM appel_offre WHERE statut = 'publiee' ORDER BY ville")->fetchAll(PDO::FETCH_COLUMN),
];
