<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

$actif = abonnement_actif($ent);
$f = [
    'competences' => array_values(array_filter(array_map('intval', (array) ($_GET['competences'] ?? [])))),
    'niveau'      => (int) ($_GET['niveau'] ?? 1),
    'diplome'     => (int) ($_GET['diplome'] ?? 0),
    'pays'        => (string) ($_GET['pays'] ?? ''),
    'q'           => trim((string) ($_GET['q'] ?? '')),
];

$resultats = [];
if ($actif) {
    $p   = [];
    $sql = "SELECT c.id_candidat, c.prenom, c.nom, c.titre_profil, c.photo, p.libelle AS pays, v.libelle AS ville,
                   (SELECT MAX(d.rang) FROM cursus cu JOIN diplome d ON d.id_diplome = cu.id_diplome WHERE cu.id_candidat = c.id_candidat) AS rang_diplome,
                   (SELECT GROUP_CONCAT(co.libelle ORDER BY cc.id_niveau DESC SEPARATOR '|') FROM candidat_competence cc
                      JOIN competence co ON co.id_competence = cc.id_competence WHERE cc.id_candidat = c.id_candidat) AS competences";
    if ($f['competences']) {
        $in   = implode(',', $f['competences']);       // entiers filtrés ci-dessus
        $sql .= ", (SELECT COUNT(*) FROM candidat_competence cc WHERE cc.id_candidat = c.id_candidat
                     AND cc.id_competence IN ($in) AND cc.id_niveau >= :niv1) AS correspondances";
        $p['niv1'] = $f['niveau'];
    } else {
        $sql .= ', 0 AS correspondances';
    }
    $sql .= ' FROM candidat c JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur AND u.actif = 1
              LEFT JOIN pays p ON p.id_pays = c.id_pays LEFT JOIN ville v ON v.id_ville = c.id_ville WHERE 1 = 1';
    if ($f['q'] !== '') {
        $sql .= ' AND (c.titre_profil LIKE :q1 OR c.presentation LIKE :q2)';
        $p['q1'] = $p['q2'] = '%' . $f['q'] . '%';
    }
    if ($f['pays'] !== '') {
        $sql .= ' AND c.id_pays = :pays';
        $p['pays'] = $f['pays'];
    }
    $sql .= ' HAVING 1 = 1';
    if ($f['competences']) {
        $sql .= ' AND correspondances > 0';
    }
    if ($f['diplome']) {
        $sql .= ' AND rang_diplome >= :rang';
        $p['rang'] = (int) q('SELECT rang FROM diplome WHERE id_diplome = ?', [$f['diplome']])->fetchColumn();
    }
    $sql .= ' ORDER BY correspondances DESC, c.id_candidat DESC LIMIT 50';
    $resultats = q($sql, $p)->fetchAll();
    journal('recherche_cvtheque', count($resultats) . ' résultat(s)');
}

return ['titre' => 'CVthèque', 'ent' => $ent, 'actif' => $actif, 'f' => $f, 'resultats' => $resultats];
