# Foulée — boutique de chaussures

Site e-commerce de chaussures (Nike, Adidas, New Balance, Asics) en **PHP** et **MySQL**, avec un **CRUD complet des produits** dans un espace administrateur.

Technologies : PHP 8 (PDO), MySQL / MariaDB, HTML, CSS.

## Installation avec XAMPP

1. Cloner le dépôt dans `C:\xampp\htdocs\` :
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/Alfayad05/nike-Alfayad.git
   ```
2. Démarrer **Apache** et **MySQL** dans le panneau XAMPP.
3. Ouvrir phpMyAdmin (http://localhost/phpmyadmin), onglet **Importer**, et importer le fichier `data/produits.sql`.
   Il crée la base `site_chaussures`, ses 3 tables, les 40 produits et le compte administrateur.
4. Ouvrir le site : http://localhost/nike-Alfayad/

La connexion à la base se règle dans `db.php` (par défaut : utilisateur `root`, sans mot de passe).

## Compte administrateur de démonstration

| Email | Mot de passe |
|---|---|
| admin@boutique.fr | Admin123! |

Une fois connecté, le bouton **Admin** du menu ouvre la gestion des produits.

## Le CRUD

### Produits (espace administrateur)

| Opération | Fichier | Requête SQL |
|---|---|---|
| **C**reate : ajouter un produit (avec envoi d'image) | `admin_ajouter_produit.php` | `INSERT INTO produits` |
| **R**ead : liste des produits | `admin_produits.php` (aussi `categorie.php`, `produit.php`) | `SELECT ... FROM produits` |
| **U**pdate : modifier un produit | `admin_modifier_produit.php` | `UPDATE produits` |
| **D**elete : supprimer un produit | `admin_supprimer_produit.php` | `DELETE FROM produits` |

### Utilisateurs

| Opération | Fichier |
|---|---|
| Create : inscription | `inscription.php` |
| Read : connexion, profil | `connexion.php`, `profil.php` |
| Update : nom, prénom, email, mot de passe | `profil.php` |
| Delete : suppression du compte | `profil.php` |

### Favoris

| Opération | Fichier |
|---|---|
| Create : ajouter un favori | `ajouter_favori.php` |
| Read : mes favoris | `favoris.php` |
| Delete : retirer un favori | `retirer_favori.php` |

### Panier (gardé dans la session)

Ajouter, afficher, retirer un article et vider le panier : `panier.php`.
Commande : `validation.php` (livraison) → `recapitulatif.php` → `confirmation.php`.

## Organisation des fichiers

```
assets/css/styles.css      feuille de style
assets/images/chaussures/  images des produits
data/produits.sql          base de données à importer
includes/                  header, footer, fonctions et morceaux de pages réutilisés
db.php                     connexion PDO à la base
*.php                      une page par fonctionnalité
```

## Sécurité

- Requêtes préparées PDO contre les injections SQL.
- Mots de passe hachés avec `password_hash` et vérifiés avec `password_verify`.
- Affichage protégé avec `htmlspecialchars`.
- Pages d'administration réservées au rôle `admin`.
- Images envoyées vérifiées (jpg, png ou webp, 2 Mo maximum).
