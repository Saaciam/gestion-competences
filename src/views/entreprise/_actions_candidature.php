<?php
/**
 * Boutons de décision sur une candidature. Variables : $ca (candidature), $retour (URL).
 * Le formulaire « entretien » ouvre une fenêtre pour choisir la date.
 */
if ($ca['statut'] === 'en_test'): ?>
    <span class="small text-muted"><i class="fa-solid fa-hourglass-half"></i> Tests en cours</span>
<?php else: $idca = (int) $ca['id_candidature']; ?>
    <div class="dropdown d-inline-block">
        <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">Décider</button>
        <ul class="dropdown-menu dropdown-menu-end">
            <?php foreach (['preselectionnee' => 'Présélectionner', 'retenue' => 'Retenir', 'refusee' => 'Ne pas retenir', 'envoyee' => 'Remettre à l\'étude'] as $st => $lib):
                if ($st === $ca['statut']) continue; ?>
                <li><form method="post" action="index.php?page=ent_candidatures" data-confirm="<?= e($lib) ?> cette candidature ? Le candidat sera prévenu par message.">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $idca ?>"><input type="hidden" name="statut" value="<?= $st ?>"><input type="hidden" name="retour" value="<?= e($retour) ?>">
                    <button class="dropdown-item"><?= STATUTS[$st] ? '<i class="fa-solid ' . STATUTS[$st][2] . ' me-1"></i>' : '' ?><?= e($lib) ?></button>
                </form></li>
            <?php endforeach; ?>
            <li><hr class="dropdown-divider"></li>
            <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entretien-<?= $idca ?>"><i class="fa-solid fa-handshake me-1"></i> Proposer un entretien…</button></li>
        </ul>
    </div>
    <div class="modal fade" id="entretien-<?= $idca ?>" tabindex="-1">
        <div class="modal-dialog"><form class="modal-content" method="post" action="index.php?page=ent_candidatures">
            <div class="modal-header"><h5 class="modal-title">Entretien avec <?= e($ca['prenom'] . ' ' . $ca['nom']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $idca ?>"><input type="hidden" name="statut" value="entretien"><input type="hidden" name="retour" value="<?= e($retour) ?>">
                <label class="form-label">Date et heure *</label>
                <input type="datetime-local" class="form-control mb-3" name="date_entretien" min="<?= date('Y-m-d\TH:i') ?>" required>
                <label class="form-label">Message au candidat (lieu, personne à demander…)</label>
                <textarea class="form-control" name="commentaire" rows="3"></textarea>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Envoyer la convocation</button></div>
        </form></div>
    </div>
<?php endif;
