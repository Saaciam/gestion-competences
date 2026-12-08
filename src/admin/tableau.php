<?php
declare(strict_types=1);

$compte = fn(string $sql) => (int) q($sql)->fetchColumn();

return [
    'titre' => 'Tableau de bord',
    'stats' => [
        'candidats'    => $compte('SELECT COUNT(*) FROM candidat'),
        'entreprises'  => $compte("SELECT COUNT(*) FROM entreprise WHERE statut_validation = 'validee'"),
        'offres'       => $compte("SELECT COUNT(*) FROM appel_offre WHERE statut = 'publiee' AND date_limite >= CURDATE()"),
        'candidatures' => $compte('SELECT COUNT(*) FROM candidature'),
        'tests'        => $compte('SELECT COUNT(*) FROM passage_test WHERE date_fin IS NOT NULL'),
        'retenues'     => $compte("SELECT COUNT(*) FROM candidature WHERE statut = 'retenue'"),
    ],
    'a_valider'  => q("SELECT e.*, s.libelle AS secteur, u.date_creation FROM entreprise e
                         JOIN secteur s ON s.id_secteur = e.id_secteur JOIN utilisateur u ON u.id_utilisateur = e.id_utilisateur
                        WHERE e.statut_validation = 'en_attente' ORDER BY u.date_creation")->fetchAll(),
    'par_statut' => q('SELECT statut, COUNT(*) AS nb FROM candidature GROUP BY statut')->fetchAll(PDO::FETCH_KEY_PAIR),
    'top_competences' => q('SELECT c.libelle, COUNT(*) AS nb FROM appel_offre_competence aoc
                              JOIN appel_offre a ON a.num_appel_offre = aoc.num_appel_offre
                              JOIN competence c ON c.id_competence = aoc.id_competence
                             GROUP BY c.id_competence ORDER BY nb DESC, c.libelle LIMIT 8')->fetchAll(),
    'moyennes_tests' => q('SELECT tt.libelle, ROUND(AVG(pt.score)) AS moyenne, COUNT(*) AS nb FROM passage_test pt
                             JOIN type_test tt ON tt.id_type_test = pt.id_type_test WHERE pt.date_fin IS NOT NULL
                            GROUP BY tt.id_type_test ORDER BY tt.libelle')->fetchAll(),
    'activite' => q('SELECT h.*, u.nom_affiche FROM historique h LEFT JOIN utilisateur u ON u.id_utilisateur = h.id_utilisateur
                      ORDER BY h.date_action DESC, h.id_historique DESC LIMIT 10')->fetchAll(),
];
