<?php
declare(strict_types=1);

/*
 * Gestion générique des référentiels (tables de codification).
 * Chaque entrée : table, clé, colonnes éditables, contrôles d'usage avant suppression.
 */
const REFERENTIELS = [
    'competence' => ['Compétences', 'competence', 'id_competence', ['libelle' => 'Libellé', 'categorie' => 'Catégorie'],
                     ['candidat_competence', 'appel_offre_competence']],
    'secteur'    => ["Secteurs d'activité", 'secteur', 'id_secteur', ['libelle' => 'Libellé'], ['entreprise', 'appel_offre']],
    'diplome'    => ['Diplômes', 'diplome', 'id_diplome', ['libelle' => 'Libellé', 'rang' => 'Niveau (1 à 6)'], ['cursus', 'appel_offre:id_diplome_min']],
    'ville'      => ['Villes', 'ville', 'id_ville', ['libelle' => 'Libellé', 'id_pays' => 'Pays'], ['candidat']],
];

$cle = $_GET['ref'] ?? 'competence';
if (!isset(REFERENTIELS[$cle])) {
    $cle = 'competence';
}
[$titre_ref, $table, $pk, $colonnes, $usages] = REFERENTIELS[$cle];
$ici = "index.php?page=referentiels&ref=$cle";

/** Valeurs d'une ligne saisie, contrôlées selon la colonne. */
$lire = function () use ($colonnes): ?array {
    $v = [];
    foreach (array_keys($colonnes) as $c) {
        $v[$c] = post($c);
    }
    if (($v['libelle'] ?? '') === '') return null;
    if (isset($v['categorie']) && !in_array($v['categorie'], ['technique', 'comportementale'], true)) return null;
    if (isset($v['rang']) && ((int) $v['rang'] < 1 || (int) $v['rang'] > 6)) return null;
    if (isset($v['id_pays']) && !isset(ref('pays')[$v['id_pays']])) return null;
    return $v;
};

if (is_post()) {
    csrf_check();
    $id = (int) post('id');
    switch (post('action')) {
        case 'ajouter':
            if ($v = $lire()) {
                try {
                    q("INSERT INTO $table (" . implode(',', array_keys($v)) . ') VALUES (' . rtrim(str_repeat('?,', count($v)), ',') . ')', array_values($v));
                    flash('« ' . $v['libelle'] . ' » ajouté.');
                } catch (PDOException) {
                    flash('Cette valeur existe déjà.', 'warning');
                }
            } else {
                flash('Valeur incomplète ou invalide.', 'danger');
            }
            break;
        case 'modifier':
            if ($v = $lire()) {
                $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($v)));
                q("UPDATE $table SET $set WHERE $pk = ?", [...array_values($v), $id]);
                flash('Modification enregistrée.');
            }
            break;
        case 'supprimer':
            foreach ($usages as $u) {
                [$t, $col] = array_pad(explode(':', $u), 2, $pk);
                if ((int) q("SELECT COUNT(*) FROM $t WHERE $col = ?", [$id])->fetchColumn()) {
                    flash('Valeur utilisée (' . $t . ') : suppression impossible.', 'warning');
                    redirect($ici);
                }
            }
            q("DELETE FROM $table WHERE $pk = ?", [$id]);
            flash('Valeur supprimée.');
            break;
    }
    journal('referentiel', "$titre_ref : " . post('action'));
    redirect($ici);
}

$ordre = $cle === 'diplome' ? 'rang' : ($cle === 'competence' ? 'categorie, libelle' : ($cle === 'ville' ? 'id_pays, libelle' : 'libelle'));
return [
    'titre'    => 'Référentiels',
    'cle'      => $cle,
    'titre_ref'=> $titre_ref,
    'pk'       => $pk,
    'colonnes' => $colonnes,
    'lignes'   => q("SELECT * FROM $table ORDER BY $ordre")->fetchAll(),
];
