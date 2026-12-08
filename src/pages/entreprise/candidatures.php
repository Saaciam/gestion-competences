<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

if (is_post()) {
    csrf_check();
    $ca     = candidature_de((int) post('id'), $ide);
    $statut = post('statut');
    if ($ca && $ca['statut'] === 'en_test') {
        flash("Le candidat doit d'abord terminer ses tests psychotechniques (RG5).", 'warning');
    } elseif ($ca && isset(STATUTS[$statut]) && $statut !== 'en_test') {
        $date = null;
        if ($statut === 'entretien') {
            $date = post('date_entretien') ? date('Y-m-d H:i:s', strtotime(post('date_entretien'))) : null;
            if (!$date || $date < date('Y-m-d H:i:s')) {
                flash("Indiquez une date d'entretien à venir.", 'danger');
                redirect($_POST['retour'] ?? 'index.php?page=ent_candidatures');
            }
        }
        changer_statut($ca, $statut, post('commentaire') ?: null, $date, $ent['raison_sociale']);
        flash("Candidature de {$ca['prenom']} {$ca['nom']} : " . STATUTS[$statut][0] . '. Le candidat a été prévenu.');
    }
    $retour = (string) ($_POST['retour'] ?? '');
    redirect(str_starts_with($retour, 'index.php?') ? $retour : 'index.php?page=ent_candidatures');
}

$f = ['offre' => (int) ($_GET['offre'] ?? 0), 'statut' => (string) ($_GET['statut'] ?? '')];

$sql = 'SELECT ca.*, a.intitule, a.date_limite, c.id_candidat, c.prenom, c.nom, c.titre_profil, c.photo,
               (SELECT ROUND(AVG(pt.score)) FROM passage_test pt WHERE pt.id_candidature = ca.id_candidature AND pt.date_fin IS NOT NULL) AS score_tests
          FROM candidature ca
          JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
          JOIN candidat c    ON c.id_candidat = ca.id_candidat
         WHERE a.id_entreprise = :ide';
$p = ['ide' => $ide];
if ($f['offre']) {
    $sql .= ' AND a.num_appel_offre = :offre';
    $p['offre'] = $f['offre'];
}
if ($f['statut'] !== '' && isset(STATUTS[$f['statut']])) {
    $sql .= ' AND ca.statut = :statut';
    $p['statut'] = $f['statut'];
}
// Score global : 60 % adéquation + 40 % tests (si passés)
$sql .= " ORDER BY ca.statut = 'en_test', (ca.score_adequation * 0.6 + COALESCE(score_tests, 0) * 0.4) DESC";

return [
    'titre'        => 'Candidatures reçues',
    'f'            => $f,
    'candidatures' => q($sql, $p)->fetchAll(),
    'offres'       => q('SELECT num_appel_offre, intitule FROM appel_offre WHERE id_entreprise = ? ORDER BY date_emission DESC', [$ide])->fetchAll(PDO::FETCH_KEY_PAIR),
];
