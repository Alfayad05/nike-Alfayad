<?php // Étapes de la commande : la page définit $etape (1 à 4) avant d'inclure ce fichier ?>
<ol class="etapes">
    <li class="<?= $etape >= 1 ? 'faite' : '' ?>">Panier</li>
    <li class="<?= $etape >= 2 ? 'faite' : '' ?>">Livraison</li>
    <li class="<?= $etape >= 3 ? 'faite' : '' ?>">Récapitulatif</li>
    <li class="<?= $etape >= 4 ? 'faite' : '' ?>">Confirmation</li>
</ol>
