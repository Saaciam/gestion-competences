<?php
declare(strict_types=1);

define('BASE', '../');
require dirname(__DIR__, 2) . '/src/bootstrap.php';

exiger('admin', 'employe');

const PAGES_ADMIN = [
    'tableau'      => ['fa-gauge', 'Tableau de bord'],
    'entreprises'  => ['fa-building', 'Entreprises'],
    'offres'       => ['fa-bullhorn', "Appels d'offres"],
    'candidatures' => ['fa-folder-open', 'Candidatures'],
    'candidats'    => ['fa-user-graduate', 'Candidats'],
    'tests'        => ['fa-brain', 'Tests psychotechniques'],
    'referentiels' => ['fa-list', 'Référentiels'],
    'equipe'       => ['fa-user-shield', 'Équipe du cabinet'],
    'historique'   => ['fa-clock-rotate-left', 'Historique'],
];
// Réservé aux administrateurs (groupe d'utilisateurs « admin »)
const PAGES_ADMIN_SEULEMENT = ['referentiels', 'equipe'];

$page = $_GET['page'] ?? 'tableau';
if (!isset(PAGES_ADMIN[$page])) {
    $page = 'tableau';
}
if (in_array($page, PAGES_ADMIN_SEULEMENT, true) && role() !== 'admin') {
    flash('Cette rubrique est réservée aux administrateurs du cabinet.', 'warning');
    redirect('index.php');
}

$data  = require ROOT . "/src/admin/$page.php";
$titre = $data['titre'] ?? PAGES_ADMIN[$page][1];
$vue   = $data['vue'] ?? $page;

require ROOT . '/src/views/admin/layout_haut.php';
require ROOT . "/src/views/admin/$vue.php";
require ROOT . '/src/views/admin/layout_bas.php';
