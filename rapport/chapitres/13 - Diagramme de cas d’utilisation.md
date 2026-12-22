# Diagramme de cas d’utilisation

Le diagramme synthétise les fonctions envisagées dans la note de cadrage, le parcours utilisateur et le Product Backlog initial. Il représente le périmètre fonctionnel proposé pour le MVP ; il ne signifie pas que chacune de ces fonctions est déjà développée.

## Acteurs

- **Étudiant** : recherche des logements, consulte les annonces et contacte leur auteur.
- **Propriétaire ou agence** : crée un compte et dépose, modifie ou retire ses annonces.
- **Administrateur** : examine et modère les annonces, et gère les comptes selon les règles retenues.

Un visiteur peut consulter les annonces publiques sans compte, selon le parcours proposé.

## Diagramme

```mermaid
flowchart LR
    Etudiant["Étudiant"]
    Annonceur["Propriétaire / agence"]
    Admin["Administrateur"]

    subgraph Plateforme["Plateforme de Logement Étudiant"]
        Recherche(["Rechercher et filtrer des logements"])
        Liste(["Consulter les annonces publiées"])
        Detail(["Consulter le détail et la localisation"])
        Contact(["Contacter l'annonceur"])
        Inscription(["Créer un compte / se connecter"])
        Deposer(["Déposer une annonce"])
        Gerer(["Modifier ou retirer ses annonces"])
        Disponibilite(["Mettre à jour la disponibilité"])
        Moderer(["Accepter ou refuser une annonce"])
        Comptes(["Gérer les comptes"])
    end

    Etudiant --> Recherche
    Etudiant --> Liste
    Etudiant --> Detail
    Etudiant --> Contact

    Annonceur --> Inscription
    Annonceur --> Deposer
    Annonceur --> Gerer
    Annonceur --> Disponibilite

    Admin --> Moderer
    Admin --> Comptes

    Recherche --> Liste
    Liste --> Detail
    Detail --> Contact
    Deposer --> Moderer
```

_Figure — Fonctions principales envisagées pour les rôles de la plateforme._

La relation entre dépôt et modération représente le flux proposé dans le backlog : une annonce est soumise à validation et n'est rendue publique qu'après acceptation. Les règles de publication et les droits précis restent à spécifier avant le développement.
