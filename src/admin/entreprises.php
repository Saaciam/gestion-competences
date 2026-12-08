<?php
declare(strict_types=1);

if (is_post()) {
    csrf_check();
    $id  = (int) post('id');
    $ent = q('SELECT e.*, u.id_utilisateur AS uid FROM entreprise e JOIN utilisateur u ON u.id_utilisateur = e.id_utilisateur
               WHERE e.id_entreprise = ?', [$id])->fetch();
    if ($ent) {
        switch (post('action')) {
            case 'valider':                                             // RG1
                q("UPDATE entreprise SET statut_validation = 'validee' WHERE id_entreprise = ?", [$id]);
                envoyer_message(user()['id'], (int) $ent['uid'], 'Votre compte entreprise est validé',
                    "Bonjour,\n\nVotre inscription sur GDC est validée : vous pouvez dès maintenant publier vos appels d'offres.\n\nL'équipe du cabinet GDC");
                journal('entreprise_validee', $ent['raison_sociale']);
                flash("{$ent['raison_sociale']} est validée.");
                break;
            case 'refuser':
                q("UPDATE entreprise SET statut_validation = 'refusee' WHERE id_entreprise = ?", [$id]);
                envoyer_message(user()['id'], (int) $ent['uid'], 'Votre inscription sur GDC',
                    "Bonjour,\n\nNous ne pouvons pas valider votre inscription en l'état." . (post('motif') ? "\nMotif : " . post('motif') : '')
                    . "\n\nRépondez à ce message pour toute question.\n\nL'équipe du cabinet GDC");
                journal('entreprise_refusee', $ent['raison_sociale']);
                flash("{$ent['raison_sociale']} est refusée.", 'info');
                break;
            case 'abonnement':                                          // RG2
                $mois = (int) post('mois');
                if ($mois === 0) {
                    q('UPDATE entreprise SET abonnement_fin = NULL WHERE id_entreprise = ?', [$id]);
                    flash("Abonnement de {$ent['raison_sociale']} arrêté.", 'info');
                } elseif (in_array($mois, [1, 3, 6, 12], true)) {
                    // Prolongation à partir de la fin actuelle si l'abonnement est encore en cours
                    $depart = ($ent['abonnement_fin'] && $ent['abonnement_fin'] >= date('Y-m-d')) ? $ent['abonnement_fin'] : date('Y-m-d');
                    $fin    = date('Y-m-d', strtotime("$depart +$mois months"));
                    q('UPDATE entreprise SET abonnement_fin = ? WHERE id_entreprise = ?', [$fin, $id]);
                    envoyer_message(user()['id'], (int) $ent['uid'], 'Abonnement CVthèque activé',
                        "Votre abonnement à la CVthèque GDC est actif jusqu'au " . date_fr($fin) . '.');
                    flash("Abonnement de {$ent['raison_sociale']} actif jusqu'au " . date_fr($fin) . '.');
                }
                journal('abonnement', "{$ent['raison_sociale']} : $mois mois");
                break;
        }
    }
    redirect('index.php?page=entreprises' . (isset($_GET['statut']) ? '&statut=' . urlencode((string) $_GET['statut']) : ''));
}

$statut = (string) ($_GET['statut'] ?? '');
$sql = "SELECT e.*, s.libelle AS secteur, u.email, u.date_creation, u.derniere_connexion,
               (SELECT COUNT(*) FROM appel_offre a WHERE a.id_entreprise = e.id_entreprise) AS nb_offres
          FROM entreprise e JOIN secteur s ON s.id_secteur = e.id_secteur JOIN utilisateur u ON u.id_utilisateur = e.id_utilisateur";
$p = [];
if (in_array($statut, ['en_attente', 'validee', 'refusee'], true)) {
    $sql .= ' WHERE e.statut_validation = ?';
    $p[] = $statut;
}
$sql .= " ORDER BY e.statut_validation = 'en_attente' DESC, e.raison_sociale";

return ['titre' => 'Entreprises clientes', 'statut' => $statut, 'entreprises' => q($sql, $p)->fetchAll()];
