</main>

<footer class="site-footer">
    <div class="conteneur footer-colonnes">
        <div>
            <a href="index.php" class="logo logo-footer"><?= NOM_BOUTIQUE ?><span>.</span></a>
            <p>Les modèles iconiques et les dernières sorties des plus grandes marques de sneakers.</p>
        </div>
        <div>
            <h4>Marques</h4>
            <?php foreach (MARQUES as $lien_marque): ?>
                <a href="categorie.php?marque=<?= urlencode($lien_marque) ?>"><?= $lien_marque ?></a>
            <?php endforeach; ?>
        </div>
        <div>
            <h4>Mon compte</h4>
            <?php if (est_connecte()): ?>
                <a href="profil.php">Mon profil</a>
                <a href="favoris.php">Mes favoris</a>
                <a href="deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a href="connexion.php">Connexion</a>
                <a href="inscription.php">Créer un compte</a>
            <?php endif; ?>
            <a href="panier.php">Mon panier</a>
        </div>
        <div>
            <h4>Nos engagements</h4>
            <p>Livraison offerte</p>
            <p>Retours gratuits sous 30 jours</p>
            <p>Paiement sécurisé</p>
        </div>
    </div>
    <div class="conteneur footer-bas">
        <p>&copy; <?= date('Y') ?> <?= NOM_BOUTIQUE ?> — Boutique de chaussures par Alfayad05</p>
    </div>
</footer>

</body>
</html>
