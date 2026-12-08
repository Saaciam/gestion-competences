<?php
/* Bandeau d'état du compte entreprise (RG1 / RG2). */
$ent ??= mon_entreprise();
if ($ent['statut_validation'] === 'en_attente'): ?>
    <div class="alert alert-warning"><i class="fa-solid fa-hourglass-half"></i> <strong>Compte en attente de validation.</strong> Le cabinet vérifie vos informations ; vous pourrez publier des offres dès la validation.</div>
<?php elseif ($ent['statut_validation'] === 'refusee'): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-ban"></i> <strong>Inscription refusée.</strong> Contactez le cabinet GDC via la messagerie pour plus d'informations.</div>
<?php endif;
