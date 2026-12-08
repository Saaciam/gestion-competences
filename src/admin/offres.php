<?php
declare(strict_types=1);

if (is_post()) {
    csrf_check();
    $num = (int) post('num');
    if (post('action') === 'cloturer') {
        q("UPDATE appel_offre SET statut = 'cloturee' WHERE num_appel_offre = ?", [$num]);
        journal('offre_cloturee', "Offre n° $num (par le cabinet)");
        flash("Offre n° $num clôturée.");
    }
    redirect('index.php?page=offres');
}

return [
    'titre'  => "Appels d'offres",
    'offres' => q("SELECT a.*, e.raison_sociale, s.libelle AS secteur,
                          COUNT(ca.id_candidature) AS nb, ROUND(AVG(ca.score_adequation)) AS moyenne,
                          SUM(ca.statut = 'retenue') AS retenues
                     FROM appel_offre a
                     JOIN entreprise e ON e.id_entreprise = a.id_entreprise
                     JOIN secteur s ON s.id_secteur = a.id_secteur
                     LEFT JOIN candidature ca ON ca.num_appel_offre = a.num_appel_offre
                    GROUP BY a.num_appel_offre ORDER BY a.date_emission DESC, a.num_appel_offre DESC")->fetchAll(),
];
