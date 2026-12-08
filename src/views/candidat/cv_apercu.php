<section class="container py-4">
    <div class="d-flex gap-2 mb-3 no-print">
        <a href="index.php?page=cv" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Modifier mon CV</a>
        <button class="btn btn-primary ms-auto" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimer / PDF</button>
    </div>
    <div class="carte">
        <?php $cv = $data['cv']; require ROOT . '/src/views/partials/cv_fiche.php'; ?>
    </div>
</section>
