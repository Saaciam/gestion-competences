<?php $ent = $data['ent']; $s = $data['stats']; ?>
<section class="container py-4">
    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
        <h1 class="titre-page mb-0 me-auto"><?= e($ent['raison_sociale']) ?></h1>
        <?php if (entreprise_validee($ent)): ?>
            <a class="btn btn-primary" href="index.php?page=ent_offre"><i class="fa-solid fa-plus"></i> Publier une offre</a>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/_bandeau.php'; ?>
    <?php if ($data['en_retard']): ?>
        <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= $data['en_retard'] ?> candidature(s) attendent une réponse depuis plus de 30 jours après la clôture de l'offre (règle RG8).</div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <?php foreach ([['offres', 'Offres en ligne', 'fa-bullhorn', 'primary', 'ent_offres'], ['candidatures', 'Candidatures reçues', 'fa-users', 'info', 'ent_candidatures'],
                        ['a_traiter', 'À traiter', 'fa-inbox', 'warning', 'ent_candidatures&amp;statut=envoyee'], ['retenues', 'Recrutements', 'fa-circle-check', 'success', 'ent_candidatures&amp;statut=retenue']] as [$k, $l, $i, $c, $lien]): ?>
            <div class="col-6 col-lg-3"><a class="tuile border-<?= $c ?>" href="index.php?page=<?= $lien ?>"><i class="fa-solid <?= $i ?> text-<?= $c ?>"></i><div><div class="valeur"><?= (int) $s[$k] ?></div><div class="libelle"><?= $l ?></div></div></a></div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="carte">
                <h2 class="h5">Mes dernières offres</h2>
                <table class="table align-middle mb-0">
                    <thead><tr><th>Offre</th><th>Clôture</th><th class="text-center">Candidatures</th><th class="text-center">Adéq. moy.</th></tr></thead>
                    <tbody>
                    <?php foreach ($data['offres'] as $o): ?>
                        <tr>
                            <td><a href="index.php?page=ent_candidatures&amp;offre=<?= (int) $o['num_appel_offre'] ?>"><?= e($o['intitule']) ?></a>
                                <?php if ($o['statut'] === 'cloturee' || $o['date_limite'] < date('Y-m-d')): ?><span class="badge text-bg-secondary">clôturée</span><?php endif; ?></td>
                            <td><?= date_fr($o['date_limite']) ?></td>
                            <td class="text-center"><?= (int) $o['nb'] ?><?php if ($o['nouvelles']): ?> <span class="badge text-bg-warning"><?= (int) $o['nouvelles'] ?> nouv.</span><?php endif; ?></td>
                            <td class="text-center"><?= $o['moyenne'] !== null ? '<span class="badge text-bg-' . couleur_score((int) $o['moyenne']) . '">' . (int) $o['moyenne'] . ' %</span>' : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$data['offres']): ?><tr><td colspan="4" class="text-muted">Aucune offre publiée.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="carte mb-4">
                <h2 class="h5">Meilleurs profils à traiter</h2>
                <?php foreach ($data['meilleures'] as $m): ?>
                    <a class="ligne-lien" href="index.php?page=ent_candidat&amp;id=<?= (int) $m['id_candidat'] ?>">
                        <div class="jauge jauge-<?= couleur_score((int) $m['score_adequation']) ?>" style="--p:<?= (int) $m['score_adequation'] ?>"><span><?= (int) $m['score_adequation'] ?>%</span></div>
                        <div class="flex-grow-1"><div class="fw-semibold"><?= e($m['prenom'] . ' ' . $m['nom']) ?></div><div class="small text-muted"><?= e($m['intitule']) ?></div></div>
                        <?= badge_statut($m['statut']) ?>
                    </a>
                <?php endforeach; ?>
                <?php if (!$data['meilleures']): ?><p class="text-muted mb-0">Aucune candidature en attente.</p><?php endif; ?>
            </div>
            <div class="carte">
                <h2 class="h5"><i class="fa-solid fa-magnifying-glass"></i> CVthèque</h2>
                <?php if (abonnement_actif($ent)): ?>
                    <p class="small">Abonnement actif jusqu'au <strong><?= date_fr($ent['abonnement_fin']) ?></strong>.</p>
                    <a class="btn btn-outline-primary w-100" href="index.php?page=cvtheque">Rechercher des profils</a>
                <?php else: ?>
                    <p class="small text-muted mb-0">Sans abonnement. Contactez le cabinet pour accéder à l'ensemble des CV (règle RG2).</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
