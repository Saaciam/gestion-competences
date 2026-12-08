<?php $m = $data['m']; $recu = (int) $m['id_destinataire'] === $data['moi']; ?>
<section class="container py-4" style="max-width:860px">
    <nav class="mb-3"><a href="index.php?page=messages<?= $recu ? '' : '&amp;boite=envoyes' ?>"><i class="fa-solid fa-arrow-left"></i> Messagerie</a></nav>
    <article class="carte mb-4">
        <h1 class="h4"><?= e($m['objet']) ?></h1>
        <div class="small text-muted mb-3">
            De <strong><?= e($m['de']) ?></strong> à <strong><?= e($m['pour']) ?></strong> · <?= date_fr($m['date_envoi'], true) ?>
        </div>
        <div class="contenu-message"><?= nl2br(e($m['contenu'])) ?></div>
    </article>
    <?php if ($recu): ?>
        <form class="carte" method="post" action="index.php?page=messages">
            <?= csrf_field() ?><input type="hidden" name="repondre" value="<?= (int) $m['id_message'] ?>">
            <h2 class="h6">Répondre à <?= e($m['de']) ?></h2>
            <textarea class="form-control mb-2" name="contenu" rows="5" required></textarea>
            <div class="text-end"><button class="btn btn-primary"><i class="fa-solid fa-reply"></i> Envoyer la réponse</button></div>
        </form>
    <?php endif; ?>
</section>
