<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge rounded-pill text-bg-light mb-3"><i class="fa-solid fa-brain"></i> Recrutement par les compétences</span>
                <h1>Le bon talent,<br>au bon poste.</h1>
                <p class="lead">GDC met en relation les entreprises et les candidats grâce à l'analyse des compétences et à des tests psychotechniques.</p>
                <form class="recherche-hero" action="index.php" method="get">
                    <input type="hidden" name="page" value="offres">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input name="q" class="form-control form-control-lg" placeholder="Métier, mot-clé, entreprise…" aria-label="Rechercher une offre">
                    <button class="btn btn-warning btn-lg">Rechercher</button>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 chiffres">
                    <?php foreach ([['offres', "Offres ouvertes", 'fa-briefcase'], ['entreprises', 'Entreprises', 'fa-building'],
                                    ['candidats', 'Candidats', 'fa-user-graduate'], ['competences', 'Compétences suivies', 'fa-layer-group']] as [$k, $l, $i]): ?>
                        <div class="col-6"><div class="chiffre"><i class="fa-solid <?= $i ?>"></i><strong><?= (int) $data['stats'][$k] ?></strong><span><?= $l ?></span></div></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div><h2 class="titre-section">Derniers appels d'offres</h2><p class="text-muted mb-0">Publiés par des entreprises validées par le cabinet.</p></div>
        <a href="index.php?page=offres" class="btn btn-outline-primary">Toutes les offres <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php foreach ($data['offres'] as $o): ?>
            <div class="col-md-6 col-lg-4">
                <a class="carte-offre" href="index.php?page=offre&amp;id=<?= (int) $o['num_appel_offre'] ?>">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-ent"><?= e(initiales($o['raison_sociale'])) ?></div>
                        <div><div class="fw-semibold"><?= e($o['raison_sociale']) ?></div><div class="small text-muted"><?= e($o['secteur']) ?></div></div>
                    </div>
                    <h3><?= e($o['intitule']) ?></h3>
                    <div class="d-flex flex-wrap gap-2 small">
                        <span class="pastille"><i class="fa-solid fa-location-dot"></i> <?= e($o['ville']) ?></span>
                        <span class="pastille"><i class="fa-solid fa-file-contract"></i> <?= e($o['id_type_contrat']) ?></span>
                        <span class="pastille"><i class="fa-regular fa-calendar"></i> jusqu'au <?= date_fr($o['date_limite']) ?></span>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
        <?php if (!$data['offres']): ?><p class="text-muted">Aucune offre ouverte pour le moment.</p><?php endif; ?>
    </div>
</section>

<section class="bande-claire py-5">
    <div class="container">
        <h2 class="titre-section text-center mb-5">Comment ça marche ?</h2>
        <div class="row g-4 text-center etapes">
            <?php foreach ([
                ['fa-id-card', '1. Créez votre CV', 'Renseignez vos compétences et leur niveau de maîtrise, vos diplômes et vos expériences.'],
                ['fa-bullseye', '2. Postulez', 'Chaque offre affiche votre taux d\'adéquation avec les compétences demandées.'],
                ['fa-brain', '3. Passez les tests', 'Des tests psychotechniques chronométrés, adaptés au secteur de l\'offre.'],
                ['fa-handshake', '4. Rencontrez l\'entreprise', 'Suivez l\'avancement de votre candidature jusqu\'à l\'entretien.'],
            ] as [$i, $t, $d]): ?>
                <div class="col-md-6 col-lg-3"><div class="etape"><i class="fa-solid <?= $i ?>"></i><h3><?= $t ?></h3><p><?= $d ?></p></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-6">
            <div class="bloc-cta bg-primary text-white">
                <h2>Vous cherchez un emploi ?</h2>
                <p>Créez votre CV en ligne gratuitement et postulez aux offres qui correspondent à vos compétences.</p>
                <a href="index.php?page=inscription&amp;type=candidat" class="btn btn-light">Je crée mon compte candidat</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bloc-cta bg-dark text-white">
                <h2>Vous recrutez ?</h2>
                <p>Publiez vos appels d'offres, recevez des candidatures notées et accédez à la CVthèque du cabinet.</p>
                <a href="index.php?page=inscription&amp;type=entreprise" class="btn btn-warning">J'inscris mon entreprise</a>
            </div>
        </div>
    </div>
    <h2 class="titre-section mt-5 mb-3">Par secteur</h2>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($data['secteurs'] as $s): ?>
            <a class="btn btn-outline-secondary" href="index.php?page=offres&amp;secteur=<?= (int) $s['id_secteur'] ?>"><?= e($s['libelle']) ?> <span class="badge text-bg-light"><?= (int) $s['nb'] ?></span></a>
        <?php endforeach; ?>
    </div>
</section>
