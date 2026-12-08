<?php
declare(strict_types=1);

return [
    'titre'   => 'Accueil',
    'offres'  => q("SELECT a.num_appel_offre, a.intitule, a.ville, a.date_limite, a.id_type_contrat, a.date_emission,
                           e.raison_sociale, s.libelle AS secteur
                      FROM appel_offre a
                      JOIN entreprise e ON e.id_entreprise = a.id_entreprise
                      JOIN secteur s    ON s.id_secteur = a.id_secteur
                     WHERE a.statut = 'publiee' AND a.date_limite >= CURDATE()
                     ORDER BY a.date_emission DESC LIMIT 6")->fetchAll(),
    'stats'   => q("SELECT (SELECT COUNT(*) FROM appel_offre WHERE statut = 'publiee' AND date_limite >= CURDATE()) AS offres,
                           (SELECT COUNT(*) FROM entreprise WHERE statut_validation = 'validee') AS entreprises,
                           (SELECT COUNT(*) FROM candidat) AS candidats,
                           (SELECT COUNT(*) FROM competence) AS competences")->fetch(),
    'secteurs' => q("SELECT s.id_secteur, s.libelle, COUNT(a.num_appel_offre) AS nb
                       FROM secteur s LEFT JOIN appel_offre a ON a.id_secteur = s.id_secteur
                        AND a.statut = 'publiee' AND a.date_limite >= CURDATE()
                      GROUP BY s.id_secteur ORDER BY nb DESC, s.libelle LIMIT 8")->fetchAll(),
];
