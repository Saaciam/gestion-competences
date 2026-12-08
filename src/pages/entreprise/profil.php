<?php
declare(strict_types=1);

require __DIR__ . '/_commun.php';

if (is_post()) {
    csrf_check();
    $v = [
        'raison_sociale'      => post('raison_sociale'),
        'id_secteur'          => (int) post('id_secteur'),
        'id_statut_juridique' => post('id_statut_juridique'),
        'id_pays'             => post('id_pays'),
        'ville'               => post('ville'),
        'adresse'             => post('adresse'),
        'tel_standard'        => post('tel_standard'),
        'tel_commercial'      => post('tel_commercial') ?: null,
        'email_contact'       => mb_strtolower(post('email_contact')),
        'site_web'            => post('site_web') ?: null,
        'description'         => post('description') ?: null,
    ];
    $err = [];
    foreach (['raison_sociale', 'ville', 'adresse', 'tel_standard'] as $c) if ($v[$c] === '') $err[] = 'Champs obligatoires manquants.';
    if (!filter_var($v['email_contact'], FILTER_VALIDATE_EMAIL)) $err[] = 'E-mail de contact invalide.';
    if ($v['site_web'] && !filter_var($v['site_web'], FILTER_VALIDATE_URL)) $err[] = 'Adresse du site invalide (https://…).';
    if (!isset(ref('secteur')[$v['id_secteur']], ref('statut_jur')[$v['id_statut_juridique']], ref('pays')[$v['id_pays']])) $err[] = 'Secteur, statut ou pays invalide.';

    if ($err) {
        flash(implode(' ', array_unique($err)), 'danger');
    } else {
        $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($v)));
        q("UPDATE entreprise SET $set WHERE id_entreprise = :id", $v + ['id' => $ide]);
        q('UPDATE utilisateur SET nom_affiche = ? WHERE id_utilisateur = ?', [$v['raison_sociale'], user()['id']]);
        $_SESSION['user']['nom'] = $v['raison_sociale'];
        flash('Fiche entreprise mise à jour.');
    }
    redirect('index.php?page=ent_profil');
}

return ['titre' => 'Mon entreprise', 'ent' => $ent];
