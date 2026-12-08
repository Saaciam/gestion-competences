<?php
declare(strict_types=1);

/* ================= Référentiels ================= */

/** Table de référence sous forme id => libellé (mise en cache). */
function ref(string $table): array
{
    static $cache = [];
    $map = [
        'pays'         => ['id_pays', 'libelle', 'libelle'],
        'genre'        => ['id_genre', 'libelle', 'id_genre'],
        'situation'    => ['id_situation', 'libelle', 'id_situation'],
        'secteur'      => ['id_secteur', 'libelle', 'libelle'],
        'statut_jur'   => ['id_statut_juridique', 'libelle', 'id_statut_juridique'],
        'competence'   => ['id_competence', 'libelle', 'libelle'],
        'niveau'       => ['id_niveau', 'libelle', 'id_niveau'],
        'diplome'      => ['id_diplome', 'libelle', 'rang'],
        'type_contrat' => ['id_type_contrat', 'libelle', 'libelle'],
        'type_test'    => ['id_type_test', 'libelle', 'libelle'],
    ];
    $tables = ['situation' => 'situation_matrimoniale', 'statut_jur' => 'statut_juridique', 'niveau' => 'niveau_maitrise'];
    if (!isset($map[$table])) {
        throw new InvalidArgumentException("Référentiel inconnu : $table");
    }
    if (!isset($cache[$table])) {
        [$id, $lib, $tri] = $map[$table];
        $t = $tables[$table] ?? $table;
        $cache[$table] = q("SELECT $id, $lib FROM $t ORDER BY $tri")->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    return $cache[$table];
}

/** Villes groupées par pays, pour les listes déroulantes. */
function villes(): array
{
    return q('SELECT v.id_ville, v.libelle, p.libelle AS pays FROM ville v JOIN pays p ON p.id_pays = v.id_pays ORDER BY p.libelle, v.libelle')->fetchAll();
}

/** Compétences groupées par catégorie : ['technique' => [id => lib], 'comportementale' => [...]] */
function competences_par_categorie(): array
{
    $r = ['technique' => [], 'comportementale' => []];
    foreach (q('SELECT id_competence, libelle, categorie FROM competence ORDER BY libelle') as $c) {
        $r[$c['categorie']][$c['id_competence']] = $c['libelle'];
    }
    return $r;
}

/* ================= Statuts de candidature (RG7) ================= */

const STATUTS = [
    'en_test'         => ['Tests à passer', 'warning', 'fa-hourglass-half'],
    'envoyee'         => ['Envoyée', 'primary', 'fa-paper-plane'],
    'preselectionnee' => ['Présélectionnée', 'info', 'fa-star'],
    'entretien'       => ['Entretien prévu', 'info', 'fa-handshake'],
    'retenue'         => ['Retenue', 'success', 'fa-circle-check'],
    'refusee'         => ['Non retenue', 'secondary', 'fa-circle-xmark'],
];

function badge_statut(string $s): string
{
    [$lib, $coul, $ico] = STATUTS[$s] ?? [$s, 'light', 'fa-circle'];
    return '<span class="badge text-bg-' . $coul . '"><i class="fa-solid ' . $ico . '"></i> ' . e($lib) . '</span>';
}

/* ================= Profil candidat ================= */

/**
 * Complétude du CV (RG4) : 4 blocs obligatoires.
 * Retourne ['pourcent' => int, 'manque' => [libellés]].
 */
function completude_cv(int $id_candidat): array
{
    $c = q('SELECT * FROM candidat WHERE id_candidat = ?', [$id_candidat])->fetch();
    $manque = [];

    foreach (['date_naissance', 'id_genre', 'id_pays', 'telephone', 'titre_profil'] as $champ) {
        if (empty($c[$champ])) {
            $manque[] = 'Identité et coordonnées (date de naissance, genre, pays, téléphone, titre du profil)';
            break;
        }
    }
    if (!(int) q('SELECT COUNT(*) FROM candidat_competence WHERE id_candidat = ?', [$id_candidat])->fetchColumn()) {
        $manque[] = 'Au moins une compétence';
    }
    if (!(int) q('SELECT COUNT(*) FROM cursus WHERE id_candidat = ?', [$id_candidat])->fetchColumn()) {
        $manque[] = 'Au moins un diplôme';
    }
    $nb_exp = (int) q('SELECT COUNT(*) FROM experience WHERE id_candidat = ?', [$id_candidat])->fetchColumn();
    if (!$nb_exp && mb_strlen((string) $c['presentation']) < 50) {
        $manque[] = 'Une expérience, ou une présentation de 50 caractères minimum si vous débutez';
    }

    return ['pourcent' => (4 - count($manque)) * 25, 'manque' => $manque];
}

/** CV complet d'un candidat (identité + toutes les rubriques). */
function charger_cv(int $id_candidat): ?array
{
    $c = q('SELECT c.*, u.email, g.libelle AS genre, s.libelle AS situation, p.libelle AS pays, v.libelle AS ville
              FROM candidat c
              JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
              LEFT JOIN genre g ON g.id_genre = c.id_genre
              LEFT JOIN situation_matrimoniale s ON s.id_situation = c.id_situation
              LEFT JOIN pays p  ON p.id_pays = c.id_pays
              LEFT JOIN ville v ON v.id_ville = c.id_ville
             WHERE c.id_candidat = ?', [$id_candidat])->fetch();
    if (!$c) {
        return null;
    }
    $c['competences'] = q('SELECT cc.*, co.libelle, co.categorie, n.libelle AS niveau
                             FROM candidat_competence cc
                             JOIN competence co ON co.id_competence = cc.id_competence
                             JOIN niveau_maitrise n ON n.id_niveau = cc.id_niveau
                            WHERE cc.id_candidat = ? ORDER BY co.categorie, cc.id_niveau DESC, co.libelle', [$id_candidat])->fetchAll();
    $c['cursus'] = q('SELECT cu.*, d.libelle AS diplome FROM cursus cu JOIN diplome d ON d.id_diplome = cu.id_diplome
                       WHERE cu.id_candidat = ? ORDER BY cu.annee DESC', [$id_candidat])->fetchAll();
    $c['experiences'] = q('SELECT x.*, t.libelle AS contrat FROM experience x JOIN type_contrat t ON t.id_type_contrat = x.id_type_contrat
                            WHERE x.id_candidat = ? ORDER BY x.date_fin IS NULL DESC, x.date_debut DESC', [$id_candidat])->fetchAll();
    $c['loisirs'] = q('SELECT * FROM loisir WHERE id_candidat = ? ORDER BY libelle', [$id_candidat])->fetchAll();
    $c['annees']  = annees_experience($id_candidat);
    return $c;
}

/** Années d'expérience cumulées. */
function annees_experience(int $id_candidat): float
{
    $jours = (int) q('SELECT COALESCE(SUM(DATEDIFF(COALESCE(date_fin, CURDATE()), date_debut)), 0)
                        FROM experience WHERE id_candidat = ?', [$id_candidat])->fetchColumn();
    return round($jours / 365, 1);
}

/* ================= Score d'adéquation ================= */

/**
 * Score d'adéquation candidat / offre (0-100) et détail.
 *  - 70 % : compétences demandées (niveau atteint = 100 %, en dessous = proportionnel, absente = 0)
 *  - 15 % : diplôme minimum
 *  - 15 % : années d'expérience minimum
 */
function score_adequation(int $id_candidat, int $num_offre): array
{
    $offre = q('SELECT a.*, d.rang AS rang_min FROM appel_offre a LEFT JOIN diplome d ON d.id_diplome = a.id_diplome_min
                 WHERE num_appel_offre = ?', [$num_offre])->fetch();

    $exigees = q('SELECT aoc.id_competence, aoc.id_niveau_min, c.libelle, cc.id_niveau AS niveau_candidat
                    FROM appel_offre_competence aoc
                    JOIN competence c ON c.id_competence = aoc.id_competence
                    LEFT JOIN candidat_competence cc ON cc.id_competence = aoc.id_competence AND cc.id_candidat = ?
                   WHERE aoc.num_appel_offre = ?', [$id_candidat, $num_offre])->fetchAll();

    $detail = [];
    $total  = 0.0;
    foreach ($exigees as $x) {
        $taux = $x['niveau_candidat'] ? min(1, $x['niveau_candidat'] / $x['id_niveau_min']) : 0;
        $total += $taux;
        $detail[] = $x + ['taux' => $taux];
    }
    $part_comp = $exigees ? $total / count($exigees) : 1;

    $rang = (int) q('SELECT COALESCE(MAX(d.rang), 0) FROM cursus c JOIN diplome d ON d.id_diplome = c.id_diplome
                      WHERE c.id_candidat = ?', [$id_candidat])->fetchColumn();
    $part_dipl = !$offre['rang_min'] ? 1 : min(1, $rang / $offre['rang_min']);

    $annees   = annees_experience($id_candidat);
    $part_exp = $offre['experience_min'] > 0 ? min(1, $annees / $offre['experience_min']) : 1;

    return [
        'score'      => (int) round(100 * (0.70 * $part_comp + 0.15 * $part_dipl + 0.15 * $part_exp)),
        'detail'     => $detail,
        'diplome_ok' => $part_dipl >= 1,
        'annees'     => $annees,
        'exp_ok'     => $part_exp >= 1,
    ];
}

/* ================= Tests psychotechniques (RG5) ================= */

/** Tests exigés pour une candidature, avec l'état de passage. */
function tests_candidature(int $id_candidature): array
{
    return q('SELECT st.id_type_test, st.duree_minutes, tt.libelle, tt.description,
                     (SELECT COUNT(*) FROM question q WHERE q.id_type_test = st.id_type_test) AS nb_questions,
                     pt.id_passage, pt.date_debut, pt.date_fin, pt.score
                FROM candidature ca
                JOIN appel_offre ao  ON ao.num_appel_offre = ca.num_appel_offre
                JOIN secteur_test st ON st.id_secteur = ao.id_secteur
                JOIN type_test tt    ON tt.id_type_test = st.id_type_test
                LEFT JOIN passage_test pt ON pt.id_candidature = ca.id_candidature AND pt.id_type_test = st.id_type_test
               WHERE ca.id_candidature = ?
               ORDER BY tt.libelle', [$id_candidature])->fetchAll();
}

/** Moyenne des tests terminés d'une candidature (null si aucun). */
function score_tests(int $id_candidature): ?int
{
    $v = q('SELECT AVG(score) FROM passage_test WHERE id_candidature = ? AND date_fin IS NOT NULL', [$id_candidature])->fetchColumn();
    return $v === null ? null : (int) round((float) $v);
}

/**
 * Termine un passage : enregistre les réponses fournies, calcule le score.
 * Les réponses arrivées après la limite de temps (+30 s de tolérance) sont ignorées.
 */
function terminer_passage(int $id_passage, array $reponses): int
{
    $p = q('SELECT * FROM passage_test WHERE id_passage = ?', [$id_passage])->fetch();
    if ($p['date_fin']) {
        return (int) $p['score'];
    }
    $limite   = strtotime($p['date_debut']) + $p['duree_minutes'] * 60 + 30;
    $hors_delai = time() > $limite;

    $questions = q('SELECT q.id_question, (SELECT r.id_reponse FROM reponse r WHERE r.id_question = q.id_question AND r.correcte = 1 LIMIT 1) AS bonne
                      FROM question q WHERE q.id_type_test = ?', [$p['id_type_test']])->fetchAll(PDO::FETCH_KEY_PAIR);

    $bonnes = 0;
    db()->beginTransaction();
    foreach ($questions as $id_q => $bonne) {
        $choix = $hors_delai ? null : ($reponses[$id_q] ?? null);
        // La réponse doit appartenir à la question
        if ($choix !== null && !q('SELECT 1 FROM reponse WHERE id_reponse = ? AND id_question = ?', [$choix, $id_q])->fetchColumn()) {
            $choix = null;
        }
        q('INSERT INTO reponse_candidat (id_passage, id_question, id_reponse) VALUES (?,?,?)
           ON DUPLICATE KEY UPDATE id_reponse = VALUES(id_reponse)', [$id_passage, $id_q, $choix]);
        if ($choix !== null && (int) $choix === (int) $bonne) {
            $bonnes++;
        }
    }
    $nb    = count($questions);
    $score = $nb ? (int) round(100 * $bonnes / $nb) : 0;
    q('UPDATE passage_test SET date_fin = NOW(), nb_questions = ?, nb_bonnes = ?, score = ? WHERE id_passage = ?',
      [$nb, $bonnes, $score, $id_passage]);

    // Tous les tests terminés : la candidature part chez l'entreprise.
    $reste = array_filter(tests_candidature((int) $p['id_candidature']), fn($t) => !$t['date_fin'] && $t['id_type_test'] != $p['id_type_test']);
    if (!$reste) {
        q("UPDATE candidature SET statut = 'envoyee' WHERE id_candidature = ? AND statut = 'en_test'", [$p['id_candidature']]);
    }
    db()->commit();

    return $score;
}
