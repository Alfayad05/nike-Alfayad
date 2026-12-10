<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

if (est_connecte()) {
    header('Location: profil.php');
    exit();
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mdp'];

    // READ : recherche de l'utilisateur par son email
    $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
    $requete->execute(['email' => $email]);
    $utilisateur = $requete->fetch();

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        $_SESSION['utilisateur_id'] = $utilisateur['id'];
        $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
        $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
        $_SESSION['role'] = $utilisateur['role'];

        message_flash('Bonjour ' . $utilisateur['prenom'] . ', vous êtes connecté.');
        header('Location: index.php');
        exit();
    } else {
        $erreur = 'Adresse email ou mot de passe incorrect.';
    }
}

$titre = 'Connexion';
include 'includes/header.php';
?>

<div class="conteneur page">
    <div class="carte-auth">
        <h1>Connexion</h1>
        <p class="texte-gris">Connectez-vous pour retrouver vos favoris et votre compte.</p>

        <?php if ($erreur !== ''): ?>
            <p class="alerte alerte-erreur"><?= $erreur ?></p>
        <?php endif; ?>

        <form action="connexion.php" method="post" class="formulaire">
            <div class="champ">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="champ">
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
            </div>
            <button type="submit" class="btn btn-noir btn-large btn-plein-largeur">Se connecter</button>
        </form>

        <p class="auth-bas">Pas encore membre ? <a href="inscription.php">Créer un compte</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
