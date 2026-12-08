<?php
$cols = $data['colonnes'];
$champ = function (string $col, mixed $valeur = ''): string {
    return match ($col) {
        'categorie' => '<select class="form-select form-select-sm" name="categorie">' . options(['technique' => 'Technique', 'comportementale' => 'Savoir-être'], $valeur) . '</select>',
        'rang'      => '<input type="number" min="1" max="6" class="form-control form-control-sm" name="rang" value="' . e($valeur) . '" required>',
        'id_pays'   => '<select class="form-select form-select-sm" name="id_pays">' . options(ref('pays'), $valeur) . '</select>',
        default     => '<input class="form-control form-control-sm" name="' . $col . '" value="' . e($valeur) . '" required>',
    };
};
?>
<ul class="nav nav-tabs mb-0">
    <?php foreach (REFERENTIELS as $k => $r): ?>
        <li class="nav-item"><a class="nav-link <?= $data['cle'] === $k ? 'active' : '' ?>" href="index.php?page=referentiels&amp;ref=<?= $k ?>"><?= e($r[0]) ?></a></li>
    <?php endforeach; ?>
</ul>
<div class="carte rounded-top-0">
    <form method="post" action="index.php?page=referentiels&amp;ref=<?= e($data['cle']) ?>" class="row g-2 mb-3">
        <?= csrf_field() ?><input type="hidden" name="action" value="ajouter">
        <?php foreach ($cols as $c => $lib): ?><div class="col"><label class="form-label small mb-0"><?= e($lib) ?></label><?= $champ($c) ?></div><?php endforeach; ?>
        <div class="col-auto d-flex align-items-end"><button class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i> Ajouter</button></div>
    </form>
    <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Code</th><?php foreach ($cols as $lib): ?><th><?= e($lib) ?></th><?php endforeach; ?><th></th></tr></thead>
        <tbody>
        <?php foreach ($data['lignes'] as $l): $id = $l[$data['pk']]; $f = 'f-' . e($id); ?>
            <tr>
                <td class="text-muted small"><?= e($id) ?></td>
                <?php foreach ($cols as $c => $lib): ?><td><?= str_replace('<input ', '<input form="' . $f . '" ', str_replace('<select ', '<select form="' . $f . '" ', $champ($c, $l[$c]))) ?></td><?php endforeach; ?>
                <td class="text-end text-nowrap">
                    <form id="<?= $f ?>" method="post" action="index.php?page=referentiels&amp;ref=<?= e($data['cle']) ?>" class="d-inline">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($id) ?>">
                        <button class="btn btn-sm btn-outline-primary" name="action" value="modifier" title="Enregistrer"><i class="fa-solid fa-floppy-disk"></i></button>
                        <button class="btn btn-sm btn-outline-danger" name="action" value="supprimer" title="Supprimer" data-confirm-bouton="Supprimer cette valeur ?"><i class="fa-regular fa-trash-can"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
