<?php
class Jeu {
    private $choix = ["Pierre", "Feuille", "Ciseaux"];
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Initialiser les sessions si nécessaire
        if (!isset($_SESSION['score_joueur'])) {
            $_SESSION['score_joueur'] = 0;
            $_SESSION['score_ordinateur'] = 0;
            $_SESSION['total_parties'] = 0;
            $_SESSION['serie_victoires'] = 0;
            $_SESSION['meilleure_serie'] = 0;
        }
    }
    
    public function choixOrdinateur() {
        return $this->choix[array_rand($this->choix)];
    }
    
    public function resultat($joueur, $ordi) {
        $_SESSION['total_parties']++;
        
        if ($joueur === $ordi) {
            $_SESSION['serie_victoires'] = 0;
            return "Égalité ! 🤝";
        }
        
        $victoire = false;
        
        if (
            ($joueur === "Pierre" && $ordi === "Ciseaux") ||
            ($joueur === "Feuille" && $ordi === "Pierre") ||
            ($joueur === "Ciseaux" && $ordi === "Feuille")
        ) {
            $victoire = true;
            $_SESSION['score_joueur']++;
            $_SESSION['serie_victoires']++;
            
            if ($_SESSION['serie_victoires'] > $_SESSION['meilleure_serie']) {
                $_SESSION['meilleure_serie'] = $_SESSION['serie_victoires'];
            }
        } else {
            $_SESSION['score_ordinateur']++;
            $_SESSION['serie_victoires'] = 0;
        }
        
        // Messages aléatoires
        if ($victoire) {
            $messages = [
                "Victoire ! 🏆",
                "Bravo ! Tu as gagné ! 🎉",
                "Excellent ! 👏",
                "Tu es trop fort ! 💪"
            ];
            return $messages[array_rand($messages)];
        } else {
            $messages = [
                "Perdu... 😔",
                "L'ordinateur gagne ! 🤖",
                "Essaie encore ! 💪",
                "La prochaine fois ! 🔄"
            ];
            return $messages[array_rand($messages)];
        }
    }
    
    public function reinitialiser() {
        $_SESSION['score_joueur'] = 0;
        $_SESSION['score_ordinateur'] = 0;
        $_SESSION['total_parties'] = 0;
        $_SESSION['serie_victoires'] = 0;
        $_SESSION['meilleure_serie'] = 0;
    }
    
    public function getStats() {
        return [
            'score_joueur' => $_SESSION['score_joueur'],
            'score_ordinateur' => $_SESSION['score_ordinateur'],
            'total_parties' => $_SESSION['total_parties'],
            'serie_victoires' => $_SESSION['serie_victoires'],
            'meilleure_serie' => $_SESSION['meilleure_serie']
        ];
    }
}
?>