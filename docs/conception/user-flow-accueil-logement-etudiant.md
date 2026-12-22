# User Flow : Page d'Accueil de la Plateforme de Logement Étudiant

Ce document décrit le parcours proposé depuis la page d'accueil de la plateforme de logement étudiant. Il s'appuie sur les premiers éléments de l'interview du 30/10 : importance de connaître l'emplacement avant de se déplacer, difficulté liée à la langue et difficulté à trouver des logements réellement disponibles.

Le projet prévoit un premier lancement à Tanger. Les parcours et fonctionnalités ci-dessous constituent une proposition initiale à valider avec les étudiants, les propriétaires et les agences immobilières.

## 1. Objectifs & Acteurs du Flux

### Acteurs Cibles

- **Étudiant (chercheur de logement) :** souhaite trouver un logement disponible, comprendre les informations de l'annonce, connaître son emplacement avant de se déplacer et contacter l'annonceur.
- **Propriétaire / Agence immobilière :** souhaite présenter un logement, publier une annonce claire et recevoir des demandes de contact. Ce parcours reste à confirmer par des entretiens avec des annonceurs.
- **Visiteur :** consulte la plateforme sans nécessairement être connecté et peut découvrir les logements proposés.

### Objectifs Majeurs du Parcours

1. Comprendre immédiatement que la plateforme permet de rechercher un logement étudiant, avec un premier périmètre de lancement à Tanger.
2. Permettre à l'étudiant de rechercher un logement en saisissant une localisation ou, s'il le souhaite, en utilisant la localisation automatique de son appareil.
3. Aider l'étudiant à préciser sa recherche à l'aide de filtres simples.
4. Afficher des annonces compréhensibles avec les informations essentielles, notamment le quartier ou l'emplacement et la disponibilité annoncée.
5. Permettre de consulter les détails d'un logement et de contacter son propriétaire ou l'agence avant de se déplacer.
6. Donner aux propriétaires et aux agences un accès identifiable pour proposer une annonce.

## 2. Modélisation Arborescente du Parcours Utilisateur

Le parcours principal commence sur la page d'accueil et mène l'étudiant vers une annonce, puis vers la prise de contact.

```mermaid
flowchart TD
    A["1. Arrivée sur la page d'accueil (/)"] --> B["2. Découverte de la plateforme et du formulaire de recherche"]
    B --> C{"Choix de la localisation"}

    C -->|Saisie manuelle| D["Saisir une ville, un quartier ou une zone"]
    C -->|Utiliser ma position| E{"Autorisation de localisation accordée ?"}
    E -->|Oui| F["Récupérer la position et proposer une zone de recherche"]
    E -->|Non| D

    D --> G["3. Choisir les filtres souhaités"]
    F --> G
    G --> H["Lancer la recherche"]
    H --> I{"Des annonces correspondent-elles ?"}

    I -->|Oui| J["4. Consulter les résultats"]
    I -->|Non| K["Afficher aucun résultat et proposer de modifier les critères"]
    K --> G

    J --> L{"Action de l'étudiant"}
    L -->|Modifier la recherche| G
    L -->|Consulter une annonce| M["5. Voir les détails du logement et son emplacement"]
    M --> N{"Le logement est-il toujours disponible ?"}
    N -->|Oui / à confirmer| O["Consulter les informations et contacter l'annonceur"]
    N -->|Non| P["Afficher l'indisponibilité et proposer de revenir aux résultats"]
    P --> J
    O --> Q["Contacter le propriétaire ou l'agence"]

    B --> R["Accès : Déposer une annonce"]
    R --> S["Connexion / Inscription annonceur"]
    S --> T["Accéder au formulaire de création d'annonce"]
```

## 3. Description Étape par Étape des Actions & Réponses Système

### Étape 1 : Arrivée & En-tête de Navigation (Navbar)

- **Point d'entrée :** URL racine du site `/`.
- **Composants proposés :** logo de la plateforme, lien « Trouver un logement », bouton « Déposer une annonce » et accès à la langue de l'interface si plusieurs langues sont retenues.
- **Comportement attendu :** l'étudiant peut commencer une recherche sans devoir créer un compte au préalable.
- **Comportement mobile :** les liens de navigation sont regroupés dans un menu compact adapté aux petits écrans.

### Étape 2 : Hero Section & Recherche de Logement

- **Message principal :** présenter simplement la plateforme comme un service de recherche de logements pour étudiants.
- **Zone de recherche :** proposer un champ de localisation permettant de saisir une ville, un quartier ou une zone. Pour le lancement initial, Tanger constitue le territoire de départ, sans empêcher l'utilisateur de comprendre la zone recherchée.
- **Localisation automatique :** proposer une action facultative « Utiliser ma position ». Le navigateur ou l'appareil demande l'autorisation de l'utilisateur avant d'accéder à sa position. En cas de refus ou d'indisponibilité, la saisie manuelle reste possible.
- **Filtres proposés :** type de logement, budget et disponibilité. Les filtres définitifs seront confirmés après les entretiens et la validation du Product Backlog.
- **Bouton d'action principal (CTA) :** « Rechercher » pour afficher les annonces correspondant aux critères.

### Étape 3 : Sélection des Critères & Lancement de la Recherche

- **Composants :** champs et filtres simples, avec des libellés faciles à comprendre.
- **Actions possibles :** saisir ou modifier la localisation, choisir un ou plusieurs critères disponibles et lancer la recherche.
- **Réaction système :** la plateforme récupère les annonces correspondant aux critères et affiche les résultats.
- **Règle UX :** la localisation automatique ne doit jamais être obligatoire. L'utilisateur doit pouvoir contrôler et modifier la zone de recherche proposée.

### Étape 4 : Consultation des Résultats

- **Présentation des annonces :** chaque carte devrait afficher, selon les informations disponibles :
  - une photo représentative du logement ;
  - le titre ou le type de logement ;
  - le prix et la période correspondante, à préciser dans le modèle d'annonce ;
  - le quartier ou la zone ;
  - le statut de disponibilité et, si possible, la date de dernière mise à jour.
- **Actions possibles :** ouvrir une annonce, modifier les filtres ou lancer une nouvelle recherche.
- **Objectif UX :** permettre une première comparaison des logements sans ouvrir chaque annonce.

### Étape 5 : Détails du Logement & Emplacement

- **Informations proposées :** description, photos, prix, conditions principales, quartier, informations sur l'annonceur et disponibilité déclarée.
- **Emplacement :** présenter le quartier et une carte ou un repère géographique afin que l'étudiant puisse comprendre où se situe le logement avant de se déplacer.
- **Protection de la vie privée :** le niveau de précision de l'adresse affichée publiquement reste à décider. Une position approximative peut être affichée avant le contact, puis l'adresse précise communiquée par l'annonceur selon les modalités retenues.
- **Disponibilité :** indiquer clairement que l'étudiant doit confirmer la disponibilité auprès de l'annonceur avant tout déplacement, surtout si l'annonce n'a pas été actualisée récemment.
- **Bouton d'action principal (CTA) :** « Contacter l'annonceur ».

### Étape 6 : Prise de Contact

- **Action :** l'étudiant utilise le moyen de contact proposé sur l'annonce, par exemple téléphone ou WhatsApp si ce canal est retenu dans le MVP.
- **Objectif :** demander confirmation de la disponibilité, obtenir les informations manquantes et convenir éventuellement d'une visite.
- **Limite de périmètre :** une messagerie instantanée intégrée à la plateforme n'est pas considérée comme indispensable au premier MVP, sauf décision contraire dans le Product Backlog.

### Parcours Secondaire : Déposer une Annonce

- **Point d'entrée :** bouton « Déposer une annonce » depuis la page d'accueil.
- **Étapes proposées :** accès à la connexion ou à l'inscription annonceur, puis ouverture d'un formulaire de création d'annonce.
- **Informations possibles :** titre, description, type de logement, prix, localisation, photos et disponibilité.
- **Suite du parcours :** l'annonce est enregistrée puis affichée selon les règles de vérification et de publication qui restent à définir.
- **À valider :** les conditions d'inscription, la vérification des annonceurs et la modération des annonces devront être confirmées avec les propriétaires/agences.

## 4. Gestion des États Limites (Edge Cases)

- **Localisation refusée ou indisponible :** afficher un message simple et permettre de saisir manuellement la ville ou le quartier. Ne pas bloquer la recherche.
- **Aucun résultat (Empty State) :** afficher « Aucun logement trouvé pour ces critères » et proposer de modifier la localisation, d'élargir le budget ou de retirer certains filtres.
- **Logement devenu indisponible :** afficher clairement le statut et proposer un retour aux résultats pour consulter d'autres annonces.
- **Disponibilité non confirmée :** distinguer une disponibilité déclarée par l'annonceur d'une disponibilité confirmée récemment. Encourager l'étudiant à contacter l'annonceur avant de se déplacer.
- **Informations de localisation incomplètes :** signaler que l'emplacement n'est pas suffisamment renseigné et éviter de présenter une localisation comme précise si elle ne l'est pas.
- **Difficulté liée à la langue :** utiliser des libellés simples et cohérents. Le choix des langues de l'interface et des annonces doit être validé avec les utilisateurs avant d'être fixé.
- **Écran étroit (Mobile State) :** afficher les annonces sur une seule colonne, garder les critères de recherche accessibles et adapter la carte à la taille de l'écran.
- **Erreur réseau ou chargement impossible (Error State) :** afficher un message compréhensible et proposer de réessayer sans perdre inutilement les critères de recherche.

## 5. Points à Valider Avant la Maquette

- Les langues nécessaires pour l'interface et les annonces.
- Les filtres réellement utiles aux étudiants (type de logement, budget, quartier, disponibilité, etc.).
- Le niveau de précision de la localisation affichée avant la prise de contact.
- Les moyens de contact préférés par les étudiants et les annonceurs.
- Les informations obligatoires d'une annonce et la fréquence de mise à jour de sa disponibilité.
- Les étapes de connexion, de vérification et de publication pour un propriétaire ou une agence.

## 6. Résultat Attendu

À la fin de cette conception, le parcours principal doit être compréhensible :

**Accueil → Recherche → Résultats → Détails du logement et emplacement → Contact de l'annonceur.**

Le parcours secondaire doit également être identifié :

**Accueil → Déposer une annonce → Connexion / Inscription → Formulaire d'annonce.**

Ce User Flow constitue une base de conception. Il devra être ajusté après validation auprès des étudiants, des propriétaires et des agences immobilières avant la réalisation de la maquette UI.
