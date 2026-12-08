<?php $o = $data['offre']; $cd = $data['candidat']; ?>
<section class="container py-4">
    <nav class="mb-3"><a href="index.php?page=offres"><i class="fa-solid fa-arrow-left"></i> Toutes les offres</a></nav>
    <div class="row g-4">
        <div class="col-lg-8">
            <article class="carte">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <div class="avatar-ent avatar-lg"><?= e(initiales($o['raison_sociale'])) ?></div>
                    <div>
                        <h1 class="h3 mb-1"><?= e($o['intitule']) ?></h1>
                        <div class="text-muted"><?= e($o['raison_sociale']) ?> · <?= e($o['secteur']) ?></div>
                    </div>
                </div>
                <?php if (!$data['ouverte']): ?><div class="alert alert-secondary"><i class="fa-solid fa-lock"></i> Cet appel d'offres est clôturé.</div><?php endif; ?>
                <div class="row g-3 infos-offre mb-4">
                    <?php foreach ([
                        ['fa-location-dot', 'Lieu', $o['ville']],
                        ['fa-file-contract', 'Contrat', $o['contrat']],
                        ['fa-users', 'Postes', $o['nombre_postes']],
                        ['fa-graduation-cap', 'Diplôme minimum', $o['diplome'] ?? 'Aucun'],
                        ['fa-briefcase', 'Expérience', $o['experience_min'] ? $o['experience_min'] . ' an(s) minimum' : 'Débutant accepté'],
                        ['fa-cake-candles', 'Âge limite', $o['age_limite'] ? $o['age_limite'] . ' ans' : 'Aucun'],
                        ['fa-money-bill-wave', 'Salaire mensuel', $o['salaire_min'] ? fcfa((int) $o['salaire_min']) . ' – ' . fcfa((int) $o['salaire_max']) : 'À négocier'],
                        ['fa-calendar-xmark', 'Date limite', date_fr($o['date_limite'])],
                    ] as [$i, $l, $val]): ?>
                        <div class="col-6 col-md-3"><div class="info"><i class="fa-solid <?= $i ?>"></i><span><?= $l ?></span><strong><?= e($val) ?></strong></div></div>
                    <?php endforeach; ?>
                </div>
                <h2 class="h5">Mission principale</h2>
                <p><?= nl2br(e($o['mission_principale'])) ?></p>
                <h2 class="h5">Activités principales</h2>
                <p><?= nl2br(e($o['activite_principale'])) ?></p>
                <h2 class="h5">Compétences recherchées</h2>
                <table class="table align-middle">
                    <thead><tr><th>Compétence</th><th>Type</th><th>Niveau attendu</th><?php if ($cd): ?><th>Votre niveau</th><?php endif; ?></tr></thead>
                    <tbody>
                    <?php
                    $mien = [];
                    if ($cd) foreach ($cd['adequation']['detail'] as $d) $mien[$d['libelle']] = $d;
                    foreach ($data['competences'] as $c): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($c['libelle']) ?></td>
                            <td><span class="badge text-bg-<?= $c['categorie'] === 'technique' ? 'primary' : 'info' ?>"><?= $c['categorie'] === 'technique' ? 'Technique' : 'Savoir-être' ?></span></td>
                            <td><?= str_repeat('<i class="fa-solid fa-circle text-primary small"></i> ', (int) $c['id_niveau_min']) ?> <?= e($c['niveau']) ?></td>
                            <?php if ($cd): $m = $mien[$c['libelle']] ?? null; ?>
                                <td><?php if (!$m || !$m['niveau_candidat']): ?><span class="text-danger"><i class="fa-solid fa-xmark"></i> Absente de votre CV</span>
                                    <?php elseif ($m['taux'] >= 1): ?><span class="text-success"><i class="fa-solid fa-check"></i> <?= e(ref('niveau')[$m['niveau_candidat']]) ?></span>
                                    <?php else: ?><span class="text-warning"><i class="fa-solid fa-arrow-down"></i> <?= e(ref('niveau')[$m['niveau_candidat']]) ?></span><?php endif; ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if ($data['tests']): ?>
                    <div class="alert alert-info mb-0">
                        <i class="fa-solid fa-brain"></i> <strong>Tests psychotechniques</strong> à passer après la candidature :
                        <?= e(implode(', ', array_map(fn($t) => $t['libelle'] . ' (' . $t['duree_minutes'] . ' min)', $data['tests']))) ?>.
                    </div>
                <?php endif; ?>
            </article>
        </div>

        <aside class="col-lg-4">
            <div class="carte sticky-lg-top" style="top:90px">
                <?php if ($cd): $a = $cd['adequation']; ?>
                    <div class="text-center mb-3">
                        <div class="jauge jauge-xl jauge-<?= couleur_score($a['score']) ?> mx-auto" style="--p:<?= $a['score'] ?>"><span><?= $a['score'] ?>%</span></div>
                        <div class="text-muted small mt-2">Votre adéquation avec cette offre</div>
                    </div>
                    <ul class="list-unstyled small mb-3">
                        <li><i class="fa-solid <?= $a['diplome_ok'] ? 'fa-check text-success' : 'fa-xmark text-danger' ?>"></i> Diplôme minimum</li>
                        <li><i class="fa-solid <?= $a['exp_ok'] ? 'fa-check text-success' : 'fa-xmark text-danger' ?>"></i> Expérience (<?= $a['annees'] ?> an(s))</li>
                    </ul>
                    <?php if ($cd['candidature']): ?>
                        <div class="alert alert-success">Vous avez postulé le <?= date_fr($cd['candidature']['date_candidature']) ?>.<br><?= badge_statut($cd['candidature']['statut']) ?></div>
                        <?php if ($cd['candidature']['statut'] === 'en_test'): ?>
                            <a class="btn btn-warning w-100" href="index.php?page=test&amp;candidature=<?= (int) $cd['candidature']['id_candidature'] ?>"><i class="fa-solid fa-brain"></i> Passer mes tests</a>
                        <?php endif; ?>
                    <?php elseif (!$data['ouverte']): ?>
                        <button class="btn btn-secondary w-100" disabled>Offre clôturée</button>
                    <?php elseif ($cd['cv']['pourcent'] < 100): ?>
                        <div class="alert alert-warning small">Votre CV est complet à <?= $cd['cv']['pourcent'] ?> %. Il doit l'être à 100 % pour postuler.</div>
                        <a class="btn btn-primary w-100" href="index.php?page=cv"><i class="fa-solid fa-id-card"></i> Compléter mon CV</a>
                    <?php else: ?>
                        <form method="post" action="index.php?page=offre&amp;id=<?= (int) $o['num_appel_offre'] ?>">
                            <?= csrf_field() ?>
                            <label class="form-label" for="lettre">Message à l'entreprise (facultatif)</label>
                            <textarea class="form-control mb-3" id="lettre" name="lettre" rows="4" maxlength="2000" placeholder="Pourquoi ce poste vous intéresse…"></textarea>
                            <button class="btn btn-primary btn-lg w-100"><i class="fa-solid fa-paper-plane"></i> Postuler</button>
                        </form>
                    <?php endif; ?>
                <?php elseif (!user()): ?>
                    <p>Connectez-vous avec un compte candidat pour voir votre adéquation et postuler.</p>
                    <a class="btn btn-primary w-100 mb-2" href="index.php?page=connexion">Se connecter</a>
                    <a class="btn btn-outline-primary w-100" href="index.php?page=inscription">Créer un compte candidat</a>
                <?php else: ?>
                    <p class="text-muted mb-0">Seuls les comptes candidats peuvent postuler.</p>
                <?php endif; ?>
                <hr>
                <h3 class="h6">À propos de <?= e($o['raison_sociale']) ?></h3>
                <p class="small text-muted"><?= nl2br(e($o['desc_entreprise'] ?: 'Entreprise partenaire du cabinet GDC.')) ?></p>
                <p class="small mb-0"><i class="fa-solid fa-users"></i> <?= $data['nb_candidatures'] ?> candidature(s) · publiée <?= il_y_a($o['date_emission']) ?></p>
            </div>
        </aside>
    </div>
</section>
