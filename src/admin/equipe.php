<?php
declare(strict_types=1);

if (is_post()) {
    csrf_check();
    $id = (int) post('id');
    switch (post('action')) {
        case 'ajouter':
            $email = mb_strtolower(post('email'));
            $mdp   = (string) ($_POST['mot_de_passe'] ?? '');
            $role  = post('role') === 'admin' ? 'admin' : 'employe';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || post('nom') === '' || mb_strlen($mdp) < 8) {
                flash('Nom, e-mail valide et mot de passe de 8 caractères minimum obligatoires.', 'danger');
                break;
            }
            if (q('SELECT 1 FROM utilisateur WHERE email = ?', [$email])->fetchColumn()) {
                flash('Cette adresse est déjà utilisée.', 'warning');
                break;
            }
            q('INSERT INTO utilisateur (email, mot_de_passe, role, nom_affiche) VALUES (?,?,?,?)',
              [$email, password_hash($mdp, PASSWORD_DEFAULT), $role, post('nom')]);
            journal('membre_ajoute', "$email ($role)");
            flash('Membre ajouté. Communiquez-lui son mot de passe : il pourra se connecter immédiatement.');
            break;

        case 'activation':
            if ($id === user()['id']) {
                flash('Vous ne pouvez pas désactiver votre propre compte.', 'warning');
                break;
            }
            q("UPDATE utilisateur SET actif = 1 - actif WHERE id_utilisateur = ? AND role IN ('admin','employe')", [$id]);
            journal('activation_compte', "Membre n° $id");
            flash('Statut du compte modifié.');
            break;

        case 'mot_de_passe':
            $mdp = (string) ($_POST['mot_de_passe'] ?? '');
            if (mb_strlen($mdp) < 8) {
                flash('8 caractères minimum.', 'danger');
                break;
            }
            q("UPDATE utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ? AND role IN ('admin','employe')", [password_hash($mdp, PASSWORD_DEFAULT), $id]);
            journal('mot_de_passe_reinitialise', "Membre n° $id");
            flash('Mot de passe modifié.');
            break;
    }
    redirect('index.php?page=equipe');
}

return [
    'titre'  => 'Équipe du cabinet',
    'membres' => q("SELECT * FROM utilisateur WHERE role IN ('admin','employe') ORDER BY role, nom_affiche")->fetchAll(),
];
