<?php
declare(strict_types=1);

if (user()) {
    redirect(accueil_role());
}

$type    = ($_GET['type'] ?? $_POST['type'] ?? 'candidat') === 'entreprise' ? 'entreprise' : 'candidat';
$v       = $_POST;
$erreurs = [];

if (is_post()) {
    csrf_check();
    $email = mb_strtolower(post('email'));
    $mdp   = (string) ($_POST['mot_de_passe'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))                 $erreurs['email'] = 'Adresse e-mail invalide.';
    elseif (q('SELECT 1 FROM utilisateur WHERE email = ?', [$email])->fetchColumn()) $erreurs['email'] = 'Un compte existe déjà avec cette adresse.';
    if (mb_strlen($mdp) < 8)                                       $erreurs['mot_de_passe'] = '8 caractères minimum.';
    if ($mdp !== ($_POST['confirmation'] ?? ''))                   $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
    if (empty($_POST['cgu']))                                      $erreurs['cgu'] = 'Vous devez accepter les conditions.';

    if ($type === 'candidat') {
        if (post('nom') === '')    $erreurs['nom'] = 'Champ obligatoire.';
        if (post('prenom') === '') $erreurs['prenom'] = 'Champ obligatoire.';
    } else {
        foreach (['raison_sociale', 'ville', 'adresse', 'tel_standard'] as $c) {
            if (post($c) === '') $erreurs[$c] = 'Champ obligatoire.';
        }
        if (!isset(ref('secteur')[(int) post('id_secteur')]))           $erreurs['id_secteur'] = 'Choisissez un secteur.';
        if (!isset(ref('statut_jur')[post('id_statut_juridique')]))    $erreurs['id_statut_juridique'] = 'Choisissez un statut.';
        if (!isset(ref('pays')[post('id_pays')]))                      $erreurs['id_pays'] = 'Choisissez un pays.';
    }

    if (!$erreurs) {
        db()->beginTransaction();
        $nom_affiche = $type === 'candidat' ? post('prenom') . ' ' . post('nom') : post('raison_sociale');
        q('INSERT INTO utilisateur (email, mot_de_passe, role, nom_affiche) VALUES (?,?,?,?)',
          [$email, password_hash($mdp, PASSWORD_DEFAULT), $type, $nom_affiche]);
        $id_u = (int) db()->lastInsertId();

        if ($type === 'candidat') {
            q('INSERT INTO candidat (id_utilisateur, nom, prenom) VALUES (?,?,?)', [$id_u, post('nom'), post('prenom')]);
        } else {
            q('INSERT INTO entreprise (id_utilisateur, raison_sociale, id_secteur, id_statut_juridique, id_pays, ville, adresse,
                                       tel_standard, email_contact)
               VALUES (?,?,?,?,?,?,?,?,?)',
              [$id_u, post('raison_sociale'), (int) post('id_secteur'), post('id_statut_juridique'), post('id_pays'),
               post('ville'), post('adresse'), post('tel_standard'), $email]);
        }
        db()->commit();

        journal('inscription', $type, $id_u);
        connecter(q('SELECT * FROM utilisateur WHERE id_utilisateur = ?', [$id_u])->fetch());

        if ($type === 'candidat') {
            flash('Bienvenue ! Complétez votre CV pour pouvoir postuler aux offres.');
            redirect('index.php?page=cv');
        }
        flash('Compte créé. Il doit être validé par le cabinet avant de pouvoir publier des offres (sous 48 h).', 'info');
        redirect('index.php?page=ent_tableau');
    }
}

return ['titre' => 'Créer un compte', 'type' => $type, 'v' => $v, 'erreurs' => $erreurs];
