<form class="d-flex gap-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="page" value="historique">
    <select class="form-select w-auto" name="action" onchange="this.form.submit()">
        <?= options(array_combine($data['actions'], array_map(fn($a) => str_replace('_', ' ', $a), $data['actions'])) ?: [], $data['action'], 'Toutes les actions') ?>
    </select>
    <span class="small text-muted align-self-center">Règle RG10 : toutes les interactions sont tracées (300 dernières).</span>
</form>
<div class="carte p-0">
    <table class="table table-sm table-hover align-middle mb-0">
        <thead><tr><th>Date</th><th>Utilisateur</th><th>Rôle</th><th>Action</th><th>Détails</th></tr></thead>
        <tbody>
        <?php foreach ($data['lignes'] as $h): ?>
            <tr>
                <td class="small text-nowrap"><?= date_fr($h['date_action'], true) ?></td>
                <td><?= e($h['nom_affiche'] ?? '—') ?></td>
                <td class="small text-muted"><?= e($h['role'] ?? '') ?></td>
                <td><span class="badge text-bg-light border"><?= e(str_replace('_', ' ', $h['action'])) ?></span></td>
                <td class="small"><?= e($h['details']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
