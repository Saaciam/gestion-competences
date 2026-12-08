<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

$idc = (int) ($_GET['id'] ?? 0);

// Candidatures de ce candidat aux offres de l'entreprise
$candidatures = q('SELECT ca.*, a.intitule, c.prenom, c.nom FROM candidature ca
                     JOIN appel_offre a ON a.num_appel_offre = ca.num_appel_offre
                     JOIN candidat c    ON c.id_candidat = ca.id_candidat
                    WHERE ca.id_candidat = ? AND a.id_entreprise = ? ORDER BY ca.date_candidature DESC', [$idc, $ide])->fetchAll();

// Accès : candidat ayant postulé chez nous, ou abonnement CVthèque actif (RG2)
if (!$candidatures && !abonnement_actif($ent)) {
    flash("Ce profil n'est accessible qu'avec un abonnement CVthèque actif.", 'warning');
    redirect('index.php?page=cvtheque');
}
$cv = charger_cv($idc);
if (!$cv) {
    flash('Candidat introuvable.', 'warning');
    redirect('index.php?page=ent_candidatures');
}

if (is_post() && post('action') === 'contacter') {
    csrf_check();
    if (post('objet') === '' || post('contenu') === '') {
        flash('Objet et message obligatoires.', 'danger');
    } else {
        envoyer_message(user()['id'], (int) $cv['id_utilisateur'], post('objet'), post('contenu'));
        journal('message_candidat', "{$cv['prenom']} {$cv['nom']}");
        flash('Message envoyé au candidat.');
    }
    redirect("index.php?page=ent_candidat&id=$idc");
}

// Détail des tests et de l'adéquation pour chaque candidature (RG6 : uniquement nos offres)
foreach ($candidatures as &$ca) {
    $ca['tests']      = tests_candidature((int) $ca['id_candidature']);
    $ca['adequation'] = score_adequation($idc, (int) $ca['num_appel_offre']);
}
unset($ca);

journal('consultation_cv', "{$cv['prenom']} {$cv['nom']}");

return ['titre' => $cv['prenom'] . ' ' . $cv['nom'], 'cv' => $cv, 'candidatures' => $candidatures];
