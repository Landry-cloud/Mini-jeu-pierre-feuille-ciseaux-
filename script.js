class GestionnaireJeu {
    constructor() {
        this.initialiser();
    }

    initialiser() {
        this.initialiserEvenements();
        this.mettreAJourStats();
    }

    initialiserEvenements() {
        // Effet simple au clic
        document.querySelectorAll('.bouton-choix').forEach(bouton => {
            bouton.addEventListener('click', () => {
                this.effetClic(bouton);
            });
        });

        // Bouton reset
        const boutonReset = document.querySelector('.bouton-reset');
        if (boutonReset) {
            boutonReset.addEventListener('click', (e) => {
                if (!confirm('Voulez-vous vraiment réinitialiser tous les scores ?')) {
                    e.preventDefault();
                }
            });
        }

        // Bouton cacher résultat
        const boutonCacher = document.querySelector('.bouton-cacher');
        if (boutonCacher) {
            boutonCacher.addEventListener('click', () => {
                this.cacherResultat();
            });
        }
    }

    effetClic(bouton) {
        // Effet visuel simple au clic
        bouton.style.transform = 'scale(0.95)';
        bouton.style.opacity = '0.8';
        
        setTimeout(() => {
            bouton.style.transform = '';
            bouton.style.opacity = '';
        }, 200);
    }

    mettreAJourStats() {
        // Calculer et mettre à jour le taux de victoire
        const scoreJoueur = parseInt(document.getElementById('scoreJoueur')?.textContent) || 0;
        const totalParties = parseInt(document.getElementById('totalParties')?.textContent) || 0;
        const tauxVictoire = document.getElementById('tauxVictoire');
        
        if (tauxVictoire && totalParties > 0) {
            const taux = Math.round((scoreJoueur / totalParties) * 100);
            tauxVictoire.textContent = taux + '%';
        }
    }

    cacherResultat() {
        const zoneResultat = document.querySelector('.resultat-zone');
        if (zoneResultat) {
            zoneResultat.style.display = 'none';
            
            // Créer un bouton pour réafficher
            const boutonAfficher = document.createElement('button');
            boutonAfficher.className = 'bouton bouton-rejouer';
            boutonAfficher.style.width = '100%';
            boutonAfficher.style.marginTop = '20px';
            boutonAfficher.innerHTML = '<i class="fas fa-eye"></i> AFFICHER LE RÉSULTAT';
            boutonAfficher.onclick = () => {
                zoneResultat.style.display = 'block';
                boutonAfficher.remove();
            };
            
            zoneResultat.parentNode.insertBefore(boutonAfficher, zoneResultat.nextSibling);
        }
    }

    // Fonction pour mettre à jour le style du résultat
    styliserResultat() {
        const messageFinal = document.querySelector('.message-final');
        if (!messageFinal) return;

        const texte = messageFinal.textContent.toLowerCase();
        
        // Supprimer toutes les classes existantes
        messageFinal.classList.remove('victoire', 'defaite', 'egalite');
        
        // Ajouter la classe appropriée
        if (texte.includes('gagné') || texte.includes('victoire') || texte.includes('bravo') || texte.includes('excellent')) {
            messageFinal.classList.add('victoire');
        } else if (texte.includes('perdu')) {
            messageFinal.classList.add('defaite');
        } else {
            messageFinal.classList.add('egalite');
        }
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
    const gestionnaire = new GestionnaireJeu();
    gestionnaire.styliserResultat();
    
    // Stocker l'instance globalement si nécessaire
    window.gestionnaireJeu = gestionnaire;
});

// Fonction globale pour réinitialiser
function reinitialiserJeu() {
    fetch('?action=reinitialiser')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la réinitialisation');
        });
}