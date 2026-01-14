<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮 Pierre-Feuille-Ciseaux</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="conteneur">
        <div class="carte">
            <!-- Titre simplifié -->
            <h1 class="titre">Pierre <span>•</span> Feuille <span>•</span> Ciseaux</h1>
            
            <!-- Scores -->
            <div class="scores">
                <div class="joueur">
                    <div class="label-score">JOUEUR</div>
                    <div class="valeur-score" id="scoreJoueur">
                        <?= $_SESSION['score_joueur'] ?? 0 ?>
                    </div>
                </div>
                
                <div class="separateur">:</div>
                
                <div class="ordinateur">
                    <div class="label-score">ORDINATEUR</div>
                    <div class="valeur-score" id="scoreOrdinateur">
                        <?= $_SESSION['score_ordinateur'] ?? 0 ?>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire de jeu -->
            <form method="POST" action="?action=jouer">
                <div class="choix">
                    <button type="submit" name="choix" value="Pierre" class="bouton-choix">
                        <div class="icone-choix">✊</div>
                        <span>Pierre</span>
                    </button>
                    
                    <button type="submit" name="choix" value="Feuille" class="bouton-choix">
                        <div class="icone-choix">✋</div>
                        <span>Feuille</span>
                    </button>
                    
                    <button type="submit" name="choix" value="Ciseaux" class="bouton-choix">
                        <div class="icone-choix">✌️</div>
                        <span>Ciseaux</span>
                    </button>
                </div>
                
                <!-- Boutons d'action -->
                <div class="boutons-action">
                    <button type="submit" name="rejouer" value="1" class="bouton bouton-rejouer">
                        <i class="fas fa-redo"></i> Rejouer
                    </button>
                    <button type="button" class="bouton bouton-reset" onclick="reinitialiserJeu()">
                        <i class="fas fa-trash-alt"></i> Reset
                    </button>
                </div>
            </form>
            
            <!-- Résultat -->
            <?php if(isset($resultat)): ?>
            <div class="resultat-zone">
                <h3 class="titre-resultat">RÉSULTAT</h3>
                
                <div class="affichage-choix">
                    <div class="choix-joueur">
                        <div class="label-choix">TON CHOIX</div>
                        <div class="valeur-choix">
                            <?= $choixJoueur ?>
                            <?= $choixJoueur == 'Pierre' ? '✊' : ($choixJoueur == 'Feuille' ? '✋' : '✌️') ?>
                        </div>
                    </div>
                    
                    <div class="vs">VS</div>
                    
                    <div class="choix-ordinateur">
                        <div class="label-choix">ORDINATEUR</div>
                        <div class="valeur-choix">
                            <?= $choixOrdi ?>
                            <?= $choixOrdi == 'Pierre' ? '✊' : ($choixOrdi == 'Feuille' ? '✋' : '✌️') ?>
                        </div>
                    </div>
                </div>
                
                <div class="message-final">
                    <?= $resultat ?>
                </div>
                
                <button type="button" class="bouton bouton-rejouer bouton-cacher" style="margin-top: 15px;">
                    <i class="fas fa-times"></i> Cacher
                </button>
            </div>
            <?php endif; ?>
            
            <!-- Statistiques simplifiées -->
            <div class="stats">
                <div class="stat">
                    <i class="fas fa-gamepad"></i>
                    <div>Parties</div>
                    <div id="totalParties"><?= $_SESSION['total_parties'] ?? 0 ?></div>
                </div>
                <div class="stat">
                    <i class="fas fa-trophy"></i>
                    <div>Victoires</div>
                    <div id="tauxVictoire">
                        <?php 
                        if(isset($_SESSION['score_joueur']) && isset($_SESSION['total_parties']) && $_SESSION['total_parties'] > 0) {
                            echo round(($_SESSION['score_joueur'] / $_SESSION['total_parties']) * 100) . '%';
                        } else {
                            echo '0%';
                        }
                        ?>
                    </div>
                </div>
                <div class="stat">
                    <i class="fas fa-fire"></i>
                    <div>Série</div>
                    <div><?= $_SESSION['serie_victoires'] ?? 0 ?></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>