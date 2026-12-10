<?php // Formulaire commun à l'ajout et à la modification d'un produit (utilise $produit, $erreurs et $bouton) ?>
<?php if (!empty($erreurs)): ?>
    <div class="alerte alerte-erreur">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= $erreur ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="formulaire carte-formulaire">
    <div class="champ">
        <label for="nom">Nom du produit</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required>
    </div>

    <div class="champs-ligne">
        <div class="champ">
            <label for="marque">Marque</label>
            <select id="marque" name="marque" required>
                <option value="">Choisir une marque</option>
                <?php foreach (MARQUES as $marque): ?>
                    <option value="<?= $marque ?>" <?= $produit['marque'] === $marque ? 'selected' : '' ?>><?= $marque ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="champ">
            <label for="prix">Prix (€)</label>
            <input type="number" id="prix" name="prix" step="0.01" min="0.01" value="<?= htmlspecialchars($produit['prix']) ?>" required>
        </div>
    </div>

    <div class="champ">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($produit['description']) ?></textarea>
    </div>

    <div class="champ">
        <label for="image">Image</label>
        <?php if ($produit['image'] !== ''): ?>
            <div class="image-actuelle">
                <img src="<?= image_produit($produit['image']) ?>" alt="Image actuelle">
                <span>Image actuelle. Choisissez un fichier seulement pour la remplacer.</span>
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" <?= $produit['image'] === '' ? 'required' : '' ?>>
        <small>Formats jpg, png ou webp, 2 Mo maximum.</small>
    </div>

    <button type="submit" class="btn btn-noir btn-large"><?= $bouton ?></button>
</form>
