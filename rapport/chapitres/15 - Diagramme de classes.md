# Diagramme de classes

Le diagramme propose un modèle conceptuel pour les fonctions du backlog : un annonceur gère des annonces de logement, tandis qu'un étudiant peut enregistrer des favoris et contacter l'annonceur. Il s'agit d'une proposition de conception, pas d'un schéma technique déjà implémenté.

```mermaid
classDiagram
    direction LR

    class Utilisateur {
        +int id
        +string nom
        +string email
        +string role
    }

    class Annonce {
        +int id
        +string titre
        +string description
        +decimal prix
        +string typeLogement
        +string statutPublication
        +string disponibilite
        +datetime miseAJourDisponibilite
        +soumettre()
        +modifier()
        +retirer()
    }

    class Logement {
        +int id
        +string ville
        +string quartier
        +string localisation
        +string conditions
    }

    class Photo {
        +int id
        +string url
        +string texteAlternatif
    }

    class Favori {
        +int utilisateurId
        +int annonceId
        +datetime ajouteLe
    }

    Utilisateur "1" --> "0..*" Annonce : publie
    Annonce "1" --> "1" Logement : décrit
    Annonce "1" --> "0..*" Photo : illustre
    Utilisateur "1" --> "0..*" Favori : enregistre
    Favori "*" --> "1" Annonce : concerne
```

## Entités et relations

- **Utilisateur** représente un étudiant, un annonceur ou un administrateur. Les informations de compte et les rôles exacts restent à définir.
- **Annonce** porte les informations de publication, le prix, le type, le statut et la disponibilité. Le statut de publication doit distinguer au minimum une annonce en attente, acceptée ou refusée ; une annonce peut également être retirée ou signalée indisponible.
- **Logement** regroupe la localisation et les conditions propres au bien. La précision de l'adresse affichée publiquement reste à décider.
- **Photo** rattache des images descriptives à une annonce.
- **Favori** matérialise la fonction d'enregistrement proposée dans le backlog comme élément « Should Have ».

Un annonceur peut publier plusieurs annonces, mais chaque annonce est rattachée à un annonceur et décrit un logement. Une annonce peut contenir plusieurs photos. Un étudiant peut enregistrer plusieurs annonces en favoris. Les autres fonctionnalités de gestion et de contact devront être détaillées lors de la conception technique.
