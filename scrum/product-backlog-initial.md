# Product Backlog Initial : Plateforme de Logement Étudiant

**Version :** 1.0 — Backlog initial du Sprint 0  
**Zone pilote envisagée :** Tanger  
**Statut :** Proposition à valider avec les étudiants et les annonceurs.

## 1. Règles du Backlog

Le backlog s'appuie sur la [Note de cadrage](../docs/produit/note-cadrage.md) et la [Vision Produit](../docs/produit/vision-produit.md). Les Personas et les besoins détaillés devront être confirmés après la recherche utilisateur.

- **Format User Story :** « En tant que [Persona], je veux [Action] afin de [Bénéfice] ».
- **Critères INVEST :** Indépendante, Négociable, Valeur, Estimable, Petite et Testable.
- **Priorisation MoSCoW :**
  - **Must Have :** indispensable pour le MVP.
  - **Should Have :** important, mais le MVP peut fonctionner sans.
  - **Could Have :** amélioration utile si le temps le permet.
  - **Won't Have (pour cette version) :** volontairement exclu du MVP actuel.
- **Estimation :** les points sont des Story Points indicatifs (échelle relative 1, 2, 3, 5, 8), et non des durées en heures ou en jours.
- **Règle de validation :** chaque User Story devra être précisée avec des critères d'acceptation avant son intégration dans un Sprint.

## 2. Grands Blocs (Epics)

- **Epic 1 — Découverte & Recherche :** consulter les annonces publiées, rechercher un logement et filtrer les résultats.
- **Epic 2 — Détails & Contact :** consulter les informations d'un logement et prendre contact avec son annonceur.
- **Epic 3 — Comptes & Profils Annonceurs :** permettre aux propriétaires et agences de créer un compte et de gérer leur profil.
- **Epic 4 — Publication & Gestion des Annonces :** déposer, modifier et gérer les annonces de logement.
- **Epic 5 — Administration & Fiabilité :** modérer les annonces et traiter les signalements.
- **Epic 6 — Expérience & Qualité :** assurer une utilisation simple, accessible sur mobile et ordinateur, et protéger les données des utilisateurs.

## 3. Liste des User Stories (MoSCoW)

### Must Have (Indispensable pour le MVP)

- **US-01 — Consulter les logements disponibles (Epic 1, 3 pts) :**  
  En tant qu'étudiant, je veux consulter la liste des logements publiés afin de découvrir les offres disponibles à Tanger.
  - **Critères d'acceptation :** seules les annonces publiées sont affichées ; chaque résultat présente au minimum le titre, le prix, le type de logement et une image lorsqu'elle est disponible.

- **US-02 — Rechercher et filtrer les logements (Epic 1, 5 pts) :**  
  En tant qu'étudiant, je veux rechercher des logements et appliquer des filtres (budget, quartier, type de logement et disponibilité) afin de trouver des offres adaptées à mes besoins.
  - **Critères d'acceptation :** les filtres sélectionnés sont appliqués aux résultats ; un message clair apparaît lorsqu'aucune annonce ne correspond.

- **US-03 — Consulter le détail d'une annonce (Epic 2, 3 pts) :**  
  En tant qu'étudiant, je veux consulter la fiche détaillée d'un logement afin de vérifier ses caractéristiques avant de contacter l'annonceur.
  - **Critères d'acceptation :** la fiche présente la description, le prix, la localisation indiquée, le type de logement, les informations de disponibilité, les photos et les conditions renseignées par l'annonceur.

- **US-04 — Contacter l'annonceur (Epic 2, 3 pts) :**  
  En tant qu'étudiant, je veux contacter l'annonceur depuis la fiche du logement afin de demander des informations ou organiser une visite.
  - **Critères d'acceptation :** un moyen de contact choisi et renseigné par l'annonceur est accessible depuis l'annonce ; le moyen de contact est clairement identifié.

- **US-05 — Créer un compte annonceur et se connecter (Epic 3, 5 pts) :**  
  En tant que propriétaire ou représentant d'une agence, je veux créer un compte et me connecter afin de publier et gérer mes annonces.
  - **Critères d'acceptation :** un utilisateur peut créer un compte, se connecter et se déconnecter ; les espaces de gestion sont réservés aux utilisateurs authentifiés.

- **US-06 — Déposer une annonce (Epic 4, 5 pts) :**  
  En tant que propriétaire ou représentant d'une agence, je veux créer une annonce avec les informations du logement afin de le proposer aux étudiants.
  - **Critères d'acceptation :** le formulaire demande les informations essentielles (titre, description, prix, type, localisation, disponibilité et moyen de contact) ; les champs obligatoires sont contrôlés ; l'annonce créée est enregistrée avec un statut « en attente de validation ».

- **US-07 — Modifier ou retirer ses annonces (Epic 4, 5 pts) :**  
  En tant qu'annonceur, je veux modifier mes annonces ou les retirer lorsqu'un logement n'est plus disponible afin de garder mes informations à jour.
  - **Critères d'acceptation :** un annonceur peut modifier uniquement ses propres annonces ; il peut signaler qu'un logement n'est plus disponible ou retirer son annonce.

- **US-08 — Modérer les annonces (Epic 5, 5 pts) :**  
  En tant qu'administrateur, je veux consulter les annonces en attente et les accepter ou les refuser afin de limiter la publication d'informations incomplètes ou inappropriées.
  - **Critères d'acceptation :** l'administrateur peut consulter les informations de l'annonce, l'accepter ou la refuser ; une annonce acceptée devient visible publiquement ; une annonce refusée n'est pas publiée.

- **US-09 — Utiliser la plateforme sur mobile et ordinateur (Epic 6, 5 pts) :**  
  En tant qu'utilisateur, je veux consulter et utiliser les principales fonctionnalités sur téléphone et ordinateur afin d'accéder facilement à la plateforme.
  - **Critères d'acceptation :** les pages principales s'adaptent aux différentes tailles d'écran ; les actions essentielles restent utilisables sur mobile.

### Should Have (Important)

- **US-10 — Trier les résultats (Epic 1, 2 pts) :**  
  En tant qu'étudiant, je veux trier les annonces par prix ou par date de publication afin de comparer plus facilement les offres.

- **US-11 — Consulter le profil de l'annonceur (Epic 3, 3 pts) :**  
  En tant qu'étudiant, je veux consulter les informations publiques d'un annonceur afin de mieux comprendre qui propose le logement.

- **US-12 — Signaler une annonce (Epic 5, 3 pts) :**  
  En tant qu'étudiant, je veux signaler une annonce qui me semble incorrecte ou suspecte afin qu'elle puisse être examinée par l'administration.

- **US-13 — Gérer les comptes utilisateurs (Epic 5, 3 pts) :**  
  En tant qu'administrateur, je veux consulter et gérer les comptes annonceurs afin de maintenir un espace de publication organisé.

- **US-14 — Ajouter une annonce aux favoris (Epic 1, 3 pts) :**  
  En tant qu'étudiant, je veux enregistrer des logements en favoris afin de les retrouver facilement plus tard.

### Could Have (Confort / Évolution)

- **US-15 — Afficher les logements sur une carte (Epic 1, 5 pts) :**  
  En tant qu'étudiant, je veux visualiser la zone approximative des logements sur une carte afin de mieux comprendre leur emplacement.

- **US-16 — Recevoir une notification sur le statut d'une annonce (Epic 4 & 5, 3 pts) :**  
  En tant qu'annonceur, je veux être informé lorsque mon annonce est acceptée ou refusée afin de connaître son état.

- **US-17 — Comparer plusieurs logements (Epic 1, 5 pts) :**  
  En tant qu'étudiant, je veux comparer les caractéristiques de plusieurs logements afin de faciliter mon choix.

### Won't Have (Exclu du MVP actuel)

Les fonctionnalités suivantes ne sont pas prévues dans la première version. Elles pourront être réévaluées après les retours des utilisateurs :

- **WO-01 — Paiement en ligne :** payer un loyer, une réservation ou une commission directement sur la plateforme.
- **WO-02 — Réservation automatisée :** réserver un logement et bloquer sa disponibilité sans échange préalable avec l'annonceur.
- **WO-03 — Application mobile native :** développer une application Android ou iOS distincte du site Web.
- **WO-04 — Messagerie instantanée intégrée :** discuter en temps réel dans la plateforme.
- **WO-05 — Signature électronique de contrat :** créer et signer un contrat de location directement sur la plateforme.
