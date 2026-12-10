<?php // Carte d'un produit : à inclure dans une boucle qui définit $produit ?>
<article class="carte-produit">
    <a href="produit.php?id=<?= $produit['id'] ?>" class="carte-lien">
        <div class="carte-image">
            <img src="<?= image_produit($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" loading="lazy">
        </div>
        <div class="carte-infos">
            <p class="carte-marque"><?= htmlspecialchars($produit['marque']) ?></p>
            <h3 class="carte-nom"><?= htmlspecialchars($produit['nom']) ?></h3>
            <p class="carte-prix"><?= prix($produit['prix']) ?></p>
        </div>
    </a>
</article>
