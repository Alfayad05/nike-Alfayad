<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_admin();

$erreurs = [];
$produit = ['nom' => '', 'marque' => '', 'prix' => '', 'description' => '', 'image' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit['nom'] = trim($_POST['nom']);
    $produit['marque'] = $_POST['marque'] ?? '';
    $produit['prix'] = str_replace(',', '.', $_POST['prix']);
    $produit['description'] = trim($_POST['description']);

    if ($produit['nom'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!in_array($produit['marque'], MARQUES)) {
        $erreurs[] = 'Choisissez une marque.';
    }
    if (!is_numeric($produit['prix']) || $produit['prix'] <= 0) {
        $erreurs[] = 'Le prix doit être un nombre supérieur à 0.';
    }
    if ($produit['description'] === '') {
        $erreurs[] = 'La description est obligatoire.';
    }

    if (empty($erreurs)) {
        $image = null;
        if (isset($_FILES['image'])) {
            $image = enregistrer_image($_FILES['image']);
        }
        if ($image === null) {
            $erreurs[] = "L'image est obligatoire : un fichier jpg, png ou webp de 2 Mo maximum.";
        }
    }

    if (empty($erreurs)) {
        // CREATE : ajout du produit dans la base
        $requete = $pdo->prepare("INSERT INTO produits (nom, description, prix, image, marque) VALUES (:nom, :description, :prix, :image, :marque)");
        $requete->execute([
            'nom' => $produit['nom'],
            'description' => $produit['description'],
            'prix' => $produit['prix'],
            'image' => $image,
            'marque' => $produit['marque']
        ]);

        message_flash('Le produit « ' . $produit['nom'] . ' » a été ajouté.');
        header('Location: admin_produits.php');
        exit();
    }
}

$titre = 'Ajouter un produit';
$bouton = 'Ajouter le produit';
include 'includes/header.php';
?>

<div class="conteneur page page-etroite">
    <a href="admin_produits.php" class="lien-retour">← Retour à la liste</a>
    <h1 class="titre-page">Ajouter un produit</h1>
    <?php include 'includes/formulaire_produit.php'; ?>
</div>

<?php include 'includes/footer.php'; ?>
