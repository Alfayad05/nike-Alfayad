<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_connexion();

$id_utilisateur = $_SESSION['utilisateur_id'];
$erreur_infos = '';
$erreur_mdp = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['modifier_infos'])) {
        // UPDATE : nom, prénom et email
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $email = trim($_POST['email']);

        if ($nom === '' || $prenom === '') {
            $erreur_infos = 'Le nom et le prénom sont obligatoires.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur_infos = 'Adresse email invalide.';
        } else {
            try {
                $requete = $pdo->prepare("UPDATE utilisateurs SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id");
                $requete->execute(['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'id' => $id_utilisateur]);

                $_SESSION['utilisateur_nom'] = $nom;
                $_SESSION['utilisateur_prenom'] = $prenom;
                message_flash('Vos informations ont été mises à jour.');
                header('Location: profil.php');
                exit();
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $erreur_infos = 'Cette adresse email est déjà utilisée.';
                } else {
                    $erreur_infos = 'Erreur : ' . $e->getMessage();
                }
            }
        }

    } elseif (isset($_POST['modifier_mot_de_passe'])) {
        // UPDATE : mot de passe
        $ancien_mot_de_passe = $_POST['ancien_mot_de_passe'];
        $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
        $confirmer_mot_de_passe = $_POST['confirmer_mot_de_passe'];

        $requete = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE id = :id");
        $requete->execute(['id' => $id_utilisateur]);
        $resultat = $requete->fetch();

        if (!password_verify($ancien_mot_de_passe, $resultat['mot_de_passe'])) {
            $erreur_mdp = "L'ancien mot de passe est incorrect.";
        } elseif (strlen($nouveau_mot_de_passe) < 8) {
            $erreur_mdp = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif ($nouveau_mot_de_passe !== $confirmer_mot_de_passe) {
            $erreur_mdp = 'Les nouveaux mots de passe ne correspondent pas.';
        } else {
            $requete = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = :mot_de_passe WHERE id = :id");
            $requete->execute([
                'mot_de_passe' => password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT),
                'id' => $id_utilisateur
            ]);
            message_flash('Mot de passe modifié avec succès.');
            header('Location: profil.php');
            exit();
        }

    } elseif (isset($_POST['supprimer_compte']) && !est_admin()) {
        // DELETE : suppression du compte (ses favoris partent avec, grâce à ON DELETE CASCADE)
        // Le compte admin ne peut pas être supprimé, sinon plus personne ne gère les produits
        $requete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $requete->execute(['id' => $id_utilisateur]);

        // Déconnexion, puis nouvelle session pour afficher le message
        session_destroy();
        session_start();
        message_flash('Votre compte a été supprimé.');
        header('Location: index.php');
        exit();
    }
}

// READ : informations de l'utilisateur
$requete = $pdo->prepare("SELECT nom, prenom, email, role, date_inscription FROM utilisateurs WHERE id = :id");
$requete->execute(['id' => $id_utilisateur]);
$utilisateur = $requete->fetch();

$titre = 'Mon compte';
include 'includes/header.php';
?>

<div class="conteneur page">
    <p class="surtitre">Mon compte</p>
    <h1 class="titre-page">Bonjour, <?= htmlspecialchars($utilisateur['prenom']) ?></h1>
    <p class="texte-gris">Membre depuis le <?= date('d/m/Y', strtotime($utilisateur['date_inscription'])) ?></p>

    <div class="profil-grille">
        <section class="carte-formulaire">
            <h2>Mes informations</h2>
            <?php if ($erreur_infos !== ''): ?>
                <p class="alerte alerte-erreur"><?= htmlspecialchars($erreur_infos) ?></p>
            <?php endif; ?>
            <form method="post" class="formulaire">
                <div class="champs-ligne">
                    <div class="champ">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($utilisateur['prenom']) ?>" required>
                    </div>
                    <div class="champ">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($utilisateur['nom']) ?>" required>
                    </div>
                </div>
                <div class="champ">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($utilisateur['email']) ?>" required>
                </div>
                <button type="submit" name="modifier_infos" value="1" class="btn btn-noir">Enregistrer</button>
            </form>
        </section>

        <section class="carte-formulaire">
            <h2>Mot de passe</h2>
            <?php if ($erreur_mdp !== ''): ?>
                <p class="alerte alerte-erreur"><?= htmlspecialchars($erreur_mdp) ?></p>
            <?php endif; ?>
            <form method="post" class="formulaire">
                <div class="champ">
                    <label for="ancien_mot_de_passe">Mot de passe actuel</label>
                    <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" required>
                </div>
                <div class="champ">
                    <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                    <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" minlength="8" required>
                </div>
                <div class="champ">
                    <label for="confirmer_mot_de_passe">Confirmer le nouveau mot de passe</label>
                    <input type="password" id="confirmer_mot_de_passe" name="confirmer_mot_de_passe" minlength="8" required>
                </div>
                <button type="submit" name="modifier_mot_de_passe" value="1" class="btn btn-noir">Modifier le mot de passe</button>
            </form>
        </section>

        <aside class="profil-cote">
            <?php if ($utilisateur['role'] === 'admin'): ?>
                <section class="carte-formulaire carte-sombre">
                    <h2>Administration</h2>
                    <p>Ajoutez, modifiez et supprimez les produits de la boutique.</p>
                    <a href="admin_produits.php" class="btn btn-blanc">Gérer les produits</a>
                </section>
            <?php endif; ?>

            <section class="carte-formulaire">
                <h2>Raccourcis</h2>
                <a href="favoris.php" class="lien-ligne">Mes favoris <span>→</span></a>
                <a href="panier.php" class="lien-ligne">Mon panier <span>→</span></a>
                <a href="deconnexion.php" class="lien-ligne">Se déconnecter <span>→</span></a>
            </section>

            <?php if ($utilisateur['role'] !== 'admin'): ?>
                <section class="carte-formulaire carte-danger">
                    <h2>Supprimer mon compte</h2>
                    <p>Votre compte et vos favoris seront définitivement supprimés.</p>
                    <form method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.');">
                        <button type="submit" name="supprimer_compte" value="1" class="btn btn-danger">Supprimer mon compte</button>
                    </form>
                </section>
            <?php endif; ?>
        </aside>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
