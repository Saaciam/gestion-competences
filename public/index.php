<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

/** page => [contrôleur dans src/pages, vue dans src/views] */
const PAGES = [
    // Public
    'accueil'      => 'public/accueil',
    'offres'       => 'public/offres',
    'offre'        => 'public/offre',
    'connexion'    => 'public/connexion',
    'inscription'  => 'public/inscription',
    'deconnexion'  => 'public/deconnexion',
    // Candidat
    'espace'       => 'candidat/espace',
    'cv'           => 'candidat/cv',
    'candidatures' => 'candidat/candidatures',
    'test'         => 'candidat/test',
    // Entreprise
    'ent_tableau'      => 'entreprise/tableau',
    'ent_profil'       => 'entreprise/profil',
    'ent_offres'       => 'entreprise/offres',
    'ent_offre'        => 'entreprise/offre',
    'ent_candidatures' => 'entreprise/candidatures',
    'ent_candidat'     => 'entreprise/candidat',
    'cvtheque'         => 'entreprise/cvtheque',
    // Commun
    'messages'     => 'messages/messages',
];

$page = $_GET['page'] ?? 'accueil';
if (!isset(PAGES[$page])) {
    http_response_code(404);
    $page = 'accueil';
}

$data  = require ROOT . '/src/pages/' . PAGES[$page] . '.php';
$titre = $data['titre'] ?? 'GDC';
$vue   = $data['vue'] ?? PAGES[$page];

require ROOT . '/src/views/layout_haut.php';
require ROOT . "/src/views/$vue.php";
require ROOT . '/src/views/layout_bas.php';
