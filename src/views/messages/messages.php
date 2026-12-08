<section class="container py-4" style="max-width:1000px">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <h1 class="titre-page mb-0 me-auto">Messagerie</h1>
        <?php if (role() !== 'admin'): ?>
            <a class="btn btn-outline-primary" href="index.php?page=messages&amp;nouveau=cabinet"><i class="fa-regular fa-pen-to-square"></i> Écrire au cabinet</a>
        <?php endif; ?>
        <?php if ($data['cabinet']): ?>
            <a class="btn btn-primary" href="index.php?page=messages&amp;nouveau=1"><i class="fa-regular fa-pen-to-square"></i> Nouveau message</a>
        <?php endif; ?>
    </div>

    <?php if ($data['nouveau']): ?>
        <form class="carte mb-4" method="post" action="index.php?page=messages">
            <?= csrf_field() ?>
            <?php if ($data['nouveau'] === 'cabinet'): ?>
                <input type="hidden" name="a" value="cabinet">
                <p class="mb-2"><strong>À :</strong> Cabinet GDC</p>
            <?php else: ?>
                <label class="form-label">Destinataire (adresse e-mail du compte)</label>
                <input type="email" class="form-control mb-2" name="a" required>
            <?php endif; ?>
            <input class="form-control mb-2" name="objet" placeholder="Objet" maxlength="150" required>
            <textarea class="form-control mb-2" name="contenu" rows="5" placeholder="Votre message" required></textarea>
            <div class="text-end"><a class="btn btn-link" href="index.php?page=messages">Annuler</a><button class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Envoyer</button></div>
        </form>
    <?php endif; ?>

    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link <?= $data['boite'] === 'recus' ? 'active' : '' ?>" href="index.php?page=messages"><i class="fa-solid fa-inbox"></i> Reçus</a></li>
        <li class="nav-item"><a class="nav-link <?= $data['boite'] === 'envoyes' ? 'active' : '' ?>" href="index.php?page=messages&amp;boite=envoyes"><i class="fa-solid fa-paper-plane"></i> Envoyés</a></li>
    </ul>
    <div class="carte p-0 rounded-top-0 border-top-0">
        <?php foreach ($data['liste'] as $m): $non_lu = $data['boite'] === 'recus' && !$m['lu']; ?>
            <a class="ligne-message <?= $non_lu ? 'non-lu' : '' ?>" href="index.php?page=messages&amp;id=<?= (int) $m['id_message'] ?>">
                <span class="avatar avatar-init"><?= e(initiales($m['correspondant'])) ?></span>
                <span class="flex-grow-1 overflow-hidden">
                    <span class="d-flex justify-content-between"><span class="fw-semibold"><?= e($m['correspondant']) ?></span><span class="small text-muted"><?= il_y_a($m['date_envoi']) ?></span></span>
                    <span class="d-block text-truncate"><?= e($m['objet']) ?> <span class="text-muted">— <?= e(mb_strimwidth(str_replace("\n", ' ', $m['contenu']), 0, 90, '…')) ?></span></span>
                </span>
            </a>
        <?php endforeach; ?>
        <?php if (!$data['liste']): ?><p class="text-muted text-center p-4 mb-0">Aucun message.</p><?php endif; ?>
    </div>
</section>
