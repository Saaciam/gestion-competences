<?php
declare(strict_types=1);

if (is_post()) {
    csrf_check();
    $id = (int) post('id');
    if (post('action') === 'activation') {
        q('UPDATE utilisateur u JOIN candidat c ON c.id_utilisateur = u.id_utilisateur SET u.actif = 1 - u.actif WHERE c.id_candidat = ?', [$id]);
        journal('activation_compte', "Candidat n° $id");
        flash('Statut du compte modifié.');
    }
    redirect('index.php?page=candidats' . ($id && isset($_GET['id']) ? "&id=$id" : ''));
}

$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $cv = charger_cv($id);
    if (!$cv) {
        redirect('index.php?page=candidats');
    }
    $candidatures = q('SELECT ca.*, a.intitule, e.raison_sociale FROM candidature ca
                         JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
                         JOIN entreprise e ON e.id_entreprise = a.id_entreprise
                        WHERE ca.id_candidat = ? ORDER BY ca.date_candidature DESC', [$id])->fetchAll();
    foreach ($candidatures as &$ca) {
        $ca['tests'] = tests_candidature((int) $ca['id_candidature']);
    }
    unset($ca);
    return ['titre' => $cv['prenom'] . ' ' . $cv['nom'], 'vue' => 'candidat_fiche', 'cv' => $cv, 'candidatures' => $candidatures,
            'actif' => (int) q('SELECT actif FROM utilisateur WHERE id_utilisateur = ?', [$cv['id_utilisateur']])->fetchColumn(),
            'completude' => completude_cv($id)];
}

$q = trim((string) ($_GET['q'] ?? ''));
$sql = "SELECT c.*, u.email, u.actif, u.date_creation, p.libelle AS pays,
               (SELECT COUNT(*) FROM candidat_competence cc WHERE cc.id_candidat = c.id_candidat) AS nb_comp,
               (SELECT COUNT(*) FROM candidature ca WHERE ca.id_candidat = c.id_candidat) AS nb_cand
          FROM candidat c JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur LEFT JOIN pays p ON p.id_pays = c.id_pays";
$p = [];
if ($q !== '') {
    $sql .= ' WHERE c.nom LIKE ? OR c.prenom LIKE ? OR u.email LIKE ? OR c.titre_profil LIKE ?';
    $p = array_fill(0, 4, "%$q%");
}
$sql .= ' ORDER BY c.id_candidat DESC';

return ['titre' => 'Candidats', 'q' => $q, 'candidats' => q($sql, $p)->fetchAll()];
