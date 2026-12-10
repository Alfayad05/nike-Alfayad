<?php
session_start();
session_unset();
session_destroy();

// Nouvelle session vide pour afficher le message sur l'accueil
session_start();
require_once 'includes/functions.php';
message_flash('Vous êtes déconnecté. À bientôt !');

header('Location: index.php');
exit();
