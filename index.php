<?php
// Démarrer la session pour stocker les scores
session_start();

// Charger le contrôleur
require_once "controller/controller.php";

// Créer l'instance du contrôleur
$controleur = new JeuController();

// Déterminer l'action à exécuter
$action = $_GET['action'] ?? 'index';

// Exécuter l'action correspondante
if (method_exists($controleur, $action)) {
    $controleur->$action();
} else {
    $controleur->index();
}
?>