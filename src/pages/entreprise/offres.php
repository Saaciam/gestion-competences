<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

if (is_post()) {
    csrf_check();
    $num = (int) post('num');
    $a   = q('SELECT * FROM appel_offre WHERE num_appel_offre = ? AND id_entreprise = ?', [$num, $ide])->fetch();
    if ($a) {
        switch (post('action')) {
            case 'cloturer':
                q("UPDATE appel_offre SET statut = 'cloturee' WHERE num_appel_offre = ?", [$num]);
                journal('offre_cloturee', $a['intitule']);
                flash('Offre clôturée : elle n\'apparaît plus sur le site.');
                break;
            case 'rouvrir':
                if ($a['date_limite'] < date('Y-m-d')) {
                    flash("Reportez d'abord la date limite (modifier l'offre).", 'warning');
                } else {
                    q("UPDATE appel_offre SET statut = 'publiee' WHERE num_appel_offre = ?", [$num]);
                    flash('Offre republiée.');
                }
                break;
            case 'supprimer':
                $nb = (int) q('SELECT COUNT(*) FROM candidature WHERE num_appel_offre = ?', [$num])->fetchColumn();
                if ($nb) {
                    flash("Impossible de supprimer une offre qui a reçu $nb candidature(s) : clôturez-la plutôt.", 'warning');
                } else {
                    q('DELETE FROM appel_offre WHERE num_appel_offre = ?', [$num]);
                    journal('offre_supprimee', $a['intitule']);
                    flash('Offre supprimée.');
                }
                break;
        }
    }
    redirect('index.php?page=ent_offres');
}

return [
    'titre'  => 'Mes offres',
    'ent'    => $ent,
    'offres' => q("SELECT a.*, s.libelle AS secteur, COUNT(ca.id_candidature) AS nb, SUM(ca.statut = 'envoyee') AS nouvelles
                     FROM appel_offre a JOIN secteur s ON s.id_secteur = a.id_secteur
                     LEFT JOIN candidature ca ON ca.num_appel_offre = a.num_appel_offre
                    WHERE a.id_entreprise = ? GROUP BY a.num_appel_offre ORDER BY a.date_emission DESC, a.num_appel_offre DESC", [$ide])->fetchAll(),
];
