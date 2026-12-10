<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

if (est_connecte()) {
    header('Location: profil.php');
    exit();
}

$erreur = '';
$nom = '';
$prenom = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mdp'];

    if ($nom === '' || $prenom === '') {
        $erreur = 'Le nom et le prénom sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif (strlen($mot_de_passe) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
    } else {
        try {
            // CREATE : nouvel utilisateur, avec le mot de passe haché
            $requete = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :mot_de_passe)");
            $requete->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
            ]);

            // Connexion directe après l'inscription
            $_SESSION['utilisateur_id'] = $pdo->lastInsertId();
            $_SESSION['utilisateur_nom'] = $nom;
            $_SESSION['utilisateur_prenom'] = $prenom;
            $_SESSION['role'] = 'client';

            message_flash('Bienvenue ' . $prenom . ', votre compte a été créé.');
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erreur = 'Cette adresse email est déjà utilisée.';
            } else {
                $erreur = 'Erreur : ' . $e->getMessage();
            }
        }
    }
}

$titre = 'Créer un compte';
include 'includes/header.php';
?>

<div class="conteneur page">
    <div class="carte-auth">
        <h1>Devenez membre</h1>
        <p class="texte-gris">Créez votre compte pour enregistrer vos favoris et commander plus vite.</p>

        <?php if ($erreur !== ''): ?>
            <p class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form action="inscription.php" method="post" class="formulaire">
            <div class="champs-ligne">
                <div class="champ">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
                </div>
                <div class="champ">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
                </div>
            </div>
            <div class="champ">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="champ">
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" minlength="8" required>
                <small>8 caractères minimum.</small>
            </div>
            <button type="submit" class="btn btn-noir btn-large btn-plein-largeur">Créer mon compte</button>
        </form>

        <p class="auth-bas">Déjà membre ? <a href="connexion.php">Se connecter</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
