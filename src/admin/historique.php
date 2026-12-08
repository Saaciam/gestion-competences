<?php
declare(strict_types=1);

// RG10 : historique des interactions
$action = (string) ($_GET['action'] ?? '');
$sql = 'SELECT h.*, u.nom_affiche, u.role FROM historique h LEFT JOIN utilisateur u ON u.id_utilisateur = h.id_utilisateur';
$p = [];
if ($action !== '') {
    $sql .= ' WHERE h.action = ?';
    $p[] = $action;
}
$sql .= ' ORDER BY h.date_action DESC, h.id_historique DESC LIMIT 300';

return [
    'titre'   => 'Historique des interactions',
    'action'  => $action,
    'actions' => q('SELECT DISTINCT action FROM historique ORDER BY action')->fetchAll(PDO::FETCH_COLUMN),
    'lignes'  => q($sql, $p)->fetchAll(),
];
