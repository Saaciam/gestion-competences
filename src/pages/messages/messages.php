<?php
declare(strict_types=1);

/*
 * Messagerie interne (commune à tous les rôles).
 *  ?boite=recus|envoyes      liste
 *  ?id=X                     lecture (+ réponse)
 *  ?nouveau=cabinet          écrire au cabinet (candidats / entreprises)
 *  ?nouveau=1                écrire à n'importe quel utilisateur (équipe du cabinet)
 */
exiger();
$moi     = user()['id'];
$cabinet = in_array(role(), ['admin', 'employe'], true);

if (is_post()) {
    csrf_check();
    $objet   = post('objet');
    $contenu = post('contenu');
    $dest    = null;
    $id_cand = null;

    if (post('repondre')) {
        // Réponse : on écrit à l'expéditeur d'un message reçu
        $orig = q('SELECT * FROM message WHERE id_message = ? AND id_destinataire = ?', [(int) post('repondre'), $moi])->fetch();
        if ($orig) {
            $dest    = (int) $orig['id_expediteur'];
            $id_cand = $orig['id_candidature'] ? (int) $orig['id_candidature'] : null;
            $objet   = $objet ?: (str_starts_with($orig['objet'], 'RE : ') ? $orig['objet'] : 'RE : ' . $orig['objet']);
        }
    } elseif (post('a') === 'cabinet') {
        $dest = (int) q("SELECT id_utilisateur FROM utilisateur WHERE role = 'admin' AND actif = 1 ORDER BY id_utilisateur LIMIT 1")->fetchColumn();
    } elseif ($cabinet) {
        $dest = (int) q('SELECT id_utilisateur FROM utilisateur WHERE email = ?', [mb_strtolower(post('a'))])->fetchColumn() ?: null;
    }

    if (!$dest || $objet === '' || $contenu === '') {
        flash('Destinataire, objet et message sont obligatoires.', 'danger');
        redirect('index.php?page=messages');
    }
    envoyer_message($moi, $dest, $objet, $contenu, $id_cand);
    journal('message', $objet);
    flash('Message envoyé.');
    redirect('index.php?page=messages&boite=envoyes');
}

$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $m = q('SELECT m.*, e.nom_affiche AS de, d.nom_affiche AS pour, e.role AS role_de
              FROM message m
              JOIN utilisateur e ON e.id_utilisateur = m.id_expediteur
              JOIN utilisateur d ON d.id_utilisateur = m.id_destinataire
             WHERE m.id_message = ? AND ? IN (m.id_expediteur, m.id_destinataire)', [$id, $moi])->fetch();
    if (!$m) {
        flash('Message introuvable.', 'warning');
        redirect('index.php?page=messages');
    }
    if ((int) $m['id_destinataire'] === $moi && !$m['lu']) {
        q('UPDATE message SET lu = 1 WHERE id_message = ?', [$id]);
    }
    return ['titre' => $m['objet'], 'vue' => 'messages/lecture', 'm' => $m, 'moi' => $moi];
}

$boite = ($_GET['boite'] ?? 'recus') === 'envoyes' ? 'envoyes' : 'recus';
$liste = $boite === 'recus'
    ? q('SELECT m.*, u.nom_affiche AS correspondant FROM message m JOIN utilisateur u ON u.id_utilisateur = m.id_expediteur
          WHERE m.id_destinataire = ? ORDER BY m.date_envoi DESC', [$moi])->fetchAll()
    : q('SELECT m.*, u.nom_affiche AS correspondant FROM message m JOIN utilisateur u ON u.id_utilisateur = m.id_destinataire
          WHERE m.id_expediteur = ? ORDER BY m.date_envoi DESC', [$moi])->fetchAll();

return [
    'titre'   => 'Messagerie',
    'boite'   => $boite,
    'liste'   => $liste,
    'nouveau' => $_GET['nouveau'] ?? null,
    'cabinet' => $cabinet,
];
