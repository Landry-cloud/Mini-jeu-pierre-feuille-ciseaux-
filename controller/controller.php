<?php
require_once "model/jeu.php";

class JeuController {
    private $jeu;
    
    public function __construct() {
        $this->jeu = new Jeu();
    }
    
    public function index() {
        // Afficher la vue principale
        require "view/jeuview.php";
    }
    
    public function jouer() {
        if (isset($_POST['choix'])) {
            // Récupérer le choix du joueur
            $choixJoueur = $_POST['choix'];
            
            // Générer le choix de l'ordinateur
            $choixOrdi = $this->jeu->choixOrdinateur();
            
            // Calculer le résultat
            $resultat = $this->jeu->resultat($choixJoueur, $choixOrdi);
            
            // Passer les variables à la vue
            require "view/jeuview.php";
        } else {
            // Si pas de choix, revenir à l'index
            $this->index();
        }
    }
    
    public function reinitialiser() {
        // Réinitialiser les scores
        $this->jeu->reinitialiser();
        
        // Retourner une réponse JSON
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }
}
?>