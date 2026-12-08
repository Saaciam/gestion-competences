<?php
declare(strict_types=1);

/* Fonctions partagées par les pages de l'espace entreprise. */

exiger('entreprise');
$ent  = mon_entreprise();
$ide  = (int) $ent['id_entreprise'];

/** RG1 : entreprise validée par le cabinet. */
function entreprise_validee(array $ent): bool
{
    return $ent['statut_validation'] === 'validee';
}

/** RG2 : abonnement en cours. */
function abonnement_actif(array $ent): bool
{
    return $ent['abonnement_fin'] !== null && $ent['abonnement_fin'] >= date('Y-m-d');
}

/** Vérifie qu'une candidature concerne une offre de l'entreprise. */
function candidature_de(int $id_candidature, int $ide): ?array
{
    return q('SELECT ca.*, a.intitule, a.id_entreprise, c.id_utilisateur AS id_user_candidat, c.prenom, c.nom
                FROM candidature ca
                JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
                JOIN candidat c    ON c.id_candidat = ca.id_candidat
               WHERE ca.id_candidature = ? AND a.id_entreprise = ?', [$id_candidature, $ide])->fetch() ?: null;
}

/**
 * Change le statut d'une candidature et prévient le candidat (RG7).
 */
function changer_statut(array $ca, string $statut, ?string $commentaire, ?string $date_entretien, string $raison_sociale): void
{
    q('UPDATE candidature SET statut = ?, commentaire = ?, date_entretien = ? WHERE id_candidature = ?',
      [$statut, $commentaire, $date_entretien, $ca['id_candidature']]);

    $textes = [
        'preselectionnee' => "Bonne nouvelle : votre candidature a été présélectionnée.",
        'entretien'       => "Vous êtes convié(e) à un entretien" . ($date_entretien ? ' le ' . date_fr($date_entretien, true) : '') . '.',
        'retenue'         => "Félicitations : votre candidature a été retenue ! Nous vous contacterons pour la suite.",
        'refusee'         => "Après étude, nous ne donnerons pas suite à votre candidature. Merci de l'intérêt porté à notre entreprise.",
        'envoyee'         => "Votre candidature est à nouveau en cours d'étude.",
    ];
    envoyer_message(user()['id'], (int) $ca['id_user_candidat'], 'Votre candidature : ' . $ca['intitule'],
        "Bonjour {$ca['prenom']},\n\n" . ($textes[$statut] ?? '') . ($commentaire ? "\n\n$commentaire" : '') . "\n\nCordialement,\n$raison_sociale",
        (int) $ca['id_candidature']);
    journal('statut_candidature', "Candidature n° {$ca['id_candidature']} → " . STATUTS[$statut][0]);
}
