<?php

// Nom de la boutique (affiché dans le header, le footer et les titres)
define('NOM_BOUTIQUE', 'Foulée');

// Dossier des images des chaussures
define('IMG_PATH', 'assets/images/chaussures/');

// Marques vendues sur le site
define('MARQUES', ['Nike', 'Adidas', 'New Balance', 'Asics']);

// Vrai si un utilisateur est connecté
function est_connecte()
{
    return isset($_SESSION['utilisateur_id']);
}

// Vrai si l'utilisateur connecté est administrateur
function est_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirige vers la page de connexion si personne n'est connecté
function exiger_connexion()
{
    if (!est_connecte()) {
        header('Location: connexion.php');
        exit();
    }
}

// Redirige vers l'accueil si l'utilisateur n'est pas administrateur
function exiger_admin()
{
    if (!est_admin()) {
        header('Location: index.php');
        exit();
    }
}

// Affiche un prix au format français : 99,99 €
function prix($montant)
{
    return number_format($montant, 2, ',', ' ') . ' €';
}

// Chemin de l'image d'un produit
function image_produit($image)
{
    return IMG_PATH . $image;
}

// Garde un message à afficher sur la page suivante
function message_flash($texte, $type = 'succes')
{
    $_SESSION['flash'] = ['texte' => $texte, 'type' => $type];
}

// Nombre d'articles dans le panier
function nb_articles_panier()
{
    if (isset($_SESSION['panier'])) {
        return count($_SESSION['panier']);
    }
    return 0;
}

// Enregistre l'image envoyée par un formulaire et renvoie son nom de fichier
// Renvoie null si le fichier n'est pas une image valide (jpg, png, webp, 2 Mo max)
function enregistrer_image($fichier)
{
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
        return null;
    }

    if ($fichier['size'] > 2 * 1024 * 1024 || getimagesize($fichier['tmp_name']) === false) {
        return null;
    }

    $nom = uniqid('produit_') . '.' . $extension;
    if (!move_uploaded_file($fichier['tmp_name'], __DIR__ . '/../' . IMG_PATH . $nom)) {
        return null;
    }

    return $nom;
}
