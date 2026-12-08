<?php
declare(strict_types=1);

// Préfixe vers public/ : '' depuis le site, '../' depuis le back-office.
defined('BASE') || define('BASE', '');

/** Utilisateur connecté (tableau) ou null. */
function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function role(): ?string
{
    return user()['role'] ?? null;
}

function connecter(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'   => (int) $u['id_utilisateur'],
        'role' => $u['role'],
        'nom'  => $u['nom_affiche'],
    ];
    q('UPDATE utilisateur SET derniere_connexion = NOW() WHERE id_utilisateur = ?', [$u['id_utilisateur']]);
    journal('connexion');
}

/**
 * Exige un rôle. Sans connexion : redirection vers la page de connexion
 * en mémorisant la page demandée.
 */
function exiger(string ...$roles): void
{
    if (!user()) {
        $_SESSION['apres_connexion'] = $_SERVER['REQUEST_URI'] ?? null;
        flash('Connectez-vous pour accéder à cette page.', 'info');
        redirect(BASE . 'index.php?page=connexion');
    }
    if ($roles && !in_array(role(), $roles, true)) {
        http_response_code(403);
        flash("Cette page n'est pas accessible avec votre type de compte.", 'warning');
        redirect(BASE . accueil_role());
    }
}

/** Page d'accueil selon le rôle (chemins relatifs à public/). */
function accueil_role(): string
{
    return match (role()) {
        'candidat'          => 'index.php?page=espace',
        'entreprise'        => 'index.php?page=ent_tableau',
        'admin', 'employe'  => 'admin/index.php',
        default             => 'index.php',
    };
}

/** Fiche candidat de l'utilisateur connecté. */
function mon_candidat(): array
{
    static $c = null;
    return $c ??= q('SELECT * FROM candidat WHERE id_utilisateur = ?', [user()['id']])->fetch() ?: [];
}

/** Fiche entreprise de l'utilisateur connecté. */
function mon_entreprise(): array
{
    static $ent = null;
    return $ent ??= q('SELECT * FROM entreprise WHERE id_utilisateur = ?', [user()['id']])->fetch() ?: [];
}

/** RG10 : trace des interactions. */
function journal(string $action, ?string $details = null, ?int $id_utilisateur = null): void
{
    q('INSERT INTO historique (id_utilisateur, action, details) VALUES (?,?,?)',
      [$id_utilisateur ?? (user()['id'] ?? null), $action, $details ? mb_substr($details, 0, 255) : null]);
}

/** Envoie un message interne. */
function envoyer_message(int $de, int $a, string $objet, string $contenu, ?int $id_candidature = null): void
{
    q('INSERT INTO message (id_expediteur, id_destinataire, objet, contenu, id_candidature) VALUES (?,?,?,?,?)',
      [$de, $a, mb_substr($objet, 0, 150), $contenu, $id_candidature]);
}

function nb_messages_non_lus(): int
{
    return user() ? (int) q('SELECT COUNT(*) FROM message WHERE id_destinataire = ? AND lu = 0', [user()['id']])->fetchColumn() : 0;
}
