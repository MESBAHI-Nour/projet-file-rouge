# Rapport de Projet : Plateforme de Logement Étudiant

> Document consolidé généré automatiquement.

> Date de génération : 2026-12-22

---

1 : Remerciements

Nous remercions Solicode Tanger et notre encadrant ES-Sarraj Fouad qui ont accompagné la préparation de ce projet. Nous exprimons également notre gratitude à la personne ayant participé au premier entretien utilisateur : ses remarques ont contribué à faire ressortir les difficultés liées à la localisation, à la langue et à la disponibilité des logements.

Enfin, nous remercions les personnes qui consulteront et commenteront le cadrage, les parcours et le prototype. Leurs retours seront utiles pour vérifier les hypothèses avant le développement du produit.

---

Table des matières

- Remerciements
- Introduction
- Contexte du projet
- Cahier des charges
- Méthodologie de travail
- Méthode Scrum
- Design Thinking
- Planification
- Empathie
- Définition du problème
- Idéation
- Diagramme de cas d’utilisation
- Conception
- Diagramme de classes
- Maquettes
- Réalisation
- Interfaces
- Conclusion

---

2 : Introduction

La recherche d'un logement étudiant peut demander du temps lorsque les annonces sont dispersées, que leur description est incomplète ou que leur disponibilité n'est pas clairement indiquée. Ce projet propose une plateforme Web consacrée aux logements étudiants, avec une première expérimentation envisagée à Tanger.

La plateforme vise deux besoins complémentaires : permettre aux étudiants de rechercher et comparer des offres, puis de vérifier les informations utiles avant de contacter l'annonceur ; aider les propriétaires et les agences à présenter et gérer leurs annonces. Le périmètre proposé comprend aussi des fonctions d'administration et de modération.

Le présent rapport rassemble le cadrage, les premiers enseignements de l'analyse utilisateur, le backlog initial, la planification du Sprint 0, les choix de conception et le prototype réalisé. Il distingue les éléments observés des hypothèses et fonctionnalités qui restent à valider. À la date de rédaction, les documents du dépôt décrivent principalement le cadrage et un prototype de démonstration ; ils ne témoignent pas d'une application connectée à un serveur ou à une base de données.

---

3 : Contexte du projet

## Constat

La note de cadrage identifie plusieurs difficultés dans la recherche d'un logement étudiant : les offres sont réparties sur différents canaux, les informations peuvent être incomplètes et l'étudiant ne sait pas toujours si un logement est encore disponible. Un premier entretien, daté du 30 octobre dans les documents d'analyse, fait ressortir le besoin de connaître l'emplacement avant de se déplacer, une difficulté liée à la langue et des difficultés à trouver des logements à louer disponibles.

Ces constats sont préliminaires. La documentation disponible ne rapporte qu'un entretien étudiant et aucun entretien confirmé avec un propriétaire ou une agence. Ils constituent un point de départ pour la recherche, et non une étude représentative de l'ensemble des utilisateurs.

## Opportunité

Le projet consiste à centraliser des annonces de logements destinés aux étudiants et à faciliter la mise en relation entre les étudiants, les propriétaires et les agences immobilières. Tanger est la zone pilote envisagée afin de limiter le périmètre initial et de rendre la première expérimentation plus ciblée.

L'objectif n'est pas de remplacer la visite ou la vérification directe auprès de l'annonceur. La plateforme doit plutôt aider l'étudiant à trouver une offre, comprendre les informations disponibles, situer le logement et demander confirmation avant un déplacement.

## Parties prenantes

- **Étudiants** : recherchent un logement, consultent les annonces et contactent leur annonceur.
- **Propriétaires et agences** : publient et mettent à jour des annonces. Ce profil et ses besoins restent à confirmer par des entretiens.
- **Administration** : examine les annonces et gère les comptes selon les règles qui seront définies.

Le projet est documenté dans la note de cadrage, les documents d'analyse et de conception, le backlog Scrum et le plan du Sprint 0.

---

4 : Cahier des charges

## Objectif général

Concevoir une plateforme Web et mobile adaptée aux navigateurs des téléphones et des ordinateurs, permettant aux étudiants de trouver un logement à Tanger et aux annonceurs de présenter leurs offres.

## Fonctionnalités envisagées pour le MVP

### Pour les étudiants

- Consulter les annonces publiées et les informations essentielles d'un logement.
- Rechercher et filtrer par localisation, budget, type de logement et disponibilité.
- Consulter le détail, les photos et les conditions communiquées.
- Contacter l'annonceur pour demander des précisions ou organiser une visite.
- Utiliser les fonctions principales sur téléphone comme sur ordinateur.

### Pour les annonceurs

- Créer un compte et accéder à un espace de gestion.
- Déposer une annonce comprenant notamment le titre, la description, le prix, le type, la localisation, les photos et la disponibilité.
- Modifier ou retirer ses propres annonces.
- Soumettre une annonce à validation avant sa publication, selon le processus proposé dans le backlog.

### Pour l'administration

- Examiner les annonces en attente, les accepter ou les refuser.
- Gérer les comptes et retirer les annonces qui ne respectent pas les règles de la plateforme.

## Exigences de qualité et contraintes

- L'interface doit être compréhensible, responsive et utilisable sur écran tactile.
- La recherche doit rester possible sans autoriser l'accès à la position de l'appareil ; la localisation automatique est facultative et soumise au consentement.
- Les annonces doivent distinguer une disponibilité déclarée d'une disponibilité récemment confirmée. L'étudiant doit être invité à vérifier la disponibilité avant de se déplacer.
- Les informations de localisation doivent être présentées avec un niveau de précision approprié, à définir pour protéger la vie privée.
- Les données d'exemple du prototype ne doivent pas être confondues avec des offres réelles.

## Hors périmètre de la première version

Le cadrage exclut l'application mobile native, le paiement et la réservation avec paiement, la messagerie instantanée intégrée, la signature électronique et le déploiement initial dans plusieurs villes. Les recommandations avancées par intelligence artificielle ne font pas partie du MVP.

Le périmètre est initial : les langues, les filtres définitifs, le niveau de vérification des annonceurs et les modalités exactes de publication doivent être validés avec les utilisateurs.

---

5 : Méthodologie de travail

La démarche associe deux approches complémentaires. Le Design Thinking sert à mieux comprendre les utilisateurs et à concevoir une réponse à leurs besoins ; Scrum sert à organiser le travail, à prioriser les fonctionnalités et à faire évoluer le produit par étapes.

Le travail commence par le cadrage et la recherche utilisateur, puis transforme les besoins en parcours, maquettes et éléments de backlog. La réalisation du produit devra ensuite se faire par incréments, en réévaluant les priorités à partir des retours recueillis.

Les informations disponibles correspondent à une phase de préparation : un premier entretien étudiant est documenté, un Sprint 0 est planifié et un prototype de démonstration est présent. Les documents ne fournissent pas de résultats de tests utilisateurs formels ni de bilans de sprints de développement ; ces activités restent donc à mener plutôt qu'à présenter comme accomplies.

---

6 : Méthode Scrum

Scrum est le cadre de travail agile retenu pour organiser le projet en périodes de travail limitées, appelées sprints. Le Product Backlog regroupe les besoins sous forme de récits utilisateurs et les classe selon leur valeur et leur priorité. Avant d'intégrer une fonctionnalité à un sprint, ses critères d'acceptation doivent être précisés.

## Application au projet

Le backlog initial répartit les besoins en six ensembles : recherche, détails et contact, comptes annonceurs, publication des annonces, administration et qualité d'expérience. Les récits sont priorisés avec MoSCoW (Must Have, Should Have, Could Have et Won't Have). Les estimations en points sont indicatives et relatives ; elles ne représentent pas une durée.

Le Sprint 0 est planifié sur dix jours ouvrés. Son objectif est de préparer le développement : comprendre les utilisateurs, délimiter le MVP, organiser le backlog, concevoir le parcours et l'interface, puis identifier les décisions techniques nécessaires. Les dates de début et de fin ne sont pas encore renseignées dans le plan.

Les documents disponibles ne définissent pas nominativement les rôles Scrum et ne fournissent pas de compte rendu de cérémonies ou de sprint achevé. Les revues et rétrospectives devront servir à inspecter les livrables, recueillir les retours et adapter les priorités lors des sprints suivants.

---

7 : Design Thinking

Le Design Thinking est une démarche de conception centrée sur les personnes concernées par le problème. Pour la plateforme de logement étudiant, il aide à passer de difficultés de recherche observées à des pistes de solution à prototyper et à vérifier.

La démarche comprend cinq étapes liées :

- **Empathie** : recueillir les besoins et les difficultés des étudiants et des annonceurs.
- **Définition** : formuler le problème à résoudre à partir des éléments observés.
- **Idéation** : explorer plusieurs réponses possibles sans les considérer d'emblée comme validées.
- **Prototype** : matérialiser les parcours et les interfaces afin de rendre la solution discutable.
- **Test** : présenter le prototype aux utilisateurs, recueillir leurs retours et améliorer la proposition.

Dans le projet, une carte d'empathie et un persona étudiant sont documentés à partir d'un premier entretien. Un persona annonceur est explicitement provisoire. Le user flow et le UI Kit traduisent ces besoins en propositions d'interface, et une maquette SPA permet d'illustrer plusieurs parcours. Les tests auprès d'étudiants et d'annonceurs restent nécessaires pour confirmer les choix.

---

8 : Planification

Le plan de Sprint 0 prévoit dix jours ouvrés pour préparer le projet avant le développement des fonctionnalités métier. Les dates exactes sont à définir ; la répartition ci-dessous est indicative et suit les activités décrites dans le document de planification.

- **Jours 1 et 2 — Organisation et cadrage** : structurer le dépôt, préparer les questions et recueillir les premiers besoins.
- **Jours 3 et 4 — Analyse des utilisateurs** : consolider les informations, préparer la carte d'empathie, les personas, la note de cadrage et la vision produit.
- **Jour 5 — Définition des besoins** : regrouper les fonctionnalités en Epics, rédiger les User Stories et prioriser le backlog.
- **Jours 6 et 7 — Parcours et expérience** : concevoir le parcours utilisateur et définir les principes d'interface.
- **Jours 8 et 9 — Prototype et préparation technique** : produire la maquette responsive et documenter ou préparer les choix techniques retenus.
- **Jour 10 — Revue et bilan** : vérifier les livrables, effectuer les ajustements et identifier les priorités suivantes.

Les productions attendues incluent la note de cadrage, la vision produit, les éléments d'analyse utilisateur, le backlog, le user flow, le UI Kit, la maquette d'accueil et la préparation technique. Le dépôt contient plusieurs de ces livrables, mais certains documents attendus dans le plan (notamment une vision produit distincte et des retours détaillés issus d'une enquête) ne sont pas présents. Le plan ne permet pas de conclure que toutes les activités prévues sont achevées.

---

9 : Empathie

## Sources et limites

La carte d'empathie et le persona étudiant s'appuient sur les notes d'un entretien daté du 30 octobre. Les notes mettent en évidence trois difficultés : connaître l'emplacement avant de se déplacer, comprendre les informations malgré une difficulté de langue et trouver des logements disponibles. Elles ne décrivent pas précisément les canaux de recherche utilisés ni l'ensemble des critères de choix.

Les pensées et émotions de la carte d'empathie sont des interprétations à confirmer, et non des citations ou des faits établis. Le persona propriétaire est provisoire, car aucun entretien avec un propriétaire ou une agence n'est documenté.

## Persona principal : étudiant en recherche de logement

- **Objectif** : trouver un logement adapté et comprendre où il se trouve avant d'organiser une visite.
- **Besoins identifiés** : informations de localisation claires, annonces faciles à comprendre et disponibilité indiquée.
- **Difficultés rapportées** : problèmes liés à la langue et difficulté à trouver des logements disponibles.
- **Pistes à vérifier** : recherche par zone, aide à la localisation, informations de disponibilité récentes et simplicité du parcours.

La phrase « Je veux connaître l'emplacement du logement avant de me déplacer et trouver des annonces réellement disponibles » est une reformulation des besoins relevés, pas une citation mot à mot.

## Persona secondaire provisoire : propriétaire ou agence

Le profil envisagé souhaite présenter un logement, publier ses caractéristiques et garder l'annonce à jour. La facilité de dépôt, la gestion des demandes, les informations à rendre publiques et les besoins de modération restent à étudier auprès d'annonceurs.

## Conséquences pour la conception

Le parcours doit laisser le choix entre une localisation saisie manuellement et une localisation automatique facultative. Il doit afficher clairement les informations géographiques disponibles et éviter de garantir une disponibilité qui n'a pas été confirmée. Les textes doivent rester simples et le choix des langues doit être décidé après consultation des utilisateurs.

---

10 : Définition du problème

## Problème central

Les étudiants qui cherchent un logement à Tanger peuvent avoir du mal à réunir, au même endroit, des annonces compréhensibles, suffisamment localisées et dont la disponibilité est connue. Ces difficultés peuvent entraîner des recherches inefficaces ou des déplacements qui auraient pu être évités.

La documentation actuelle repose sur un premier entretien et sur des hypothèses de conception. La fréquence et l'ampleur de ces difficultés, ainsi que les besoins des propriétaires et des agences, devront être vérifiées par une recherche utilisateur plus large.

## Question de conception

**Comment aider un étudiant à trouver et comprendre des offres de logement à Tanger, à situer le logement avant une visite et à contacter l'annonceur pour confirmer les informations importantes ?**

En parallèle, le produit doit permettre aux propriétaires et aux agences de proposer des annonces et de les maintenir à jour, sans compliquer leur gestion.

## Objectifs du projet

La note de cadrage propose de commencer par Tanger, de réaliser un MVP de recherche, de consultation détaillée et de publication d'annonces, puis de recueillir des retours d'au moins cinq étudiants et trois propriétaires ou représentants d'agences. Cet objectif de validation est une cible du projet ; aucun résultat de cette évaluation n'est fourni dans les documents présents.

## Principes de réponse

- Rendre visibles les informations de prix, de type, de localisation et de disponibilité.
- Prévoir une recherche manuelle et ne demander la géolocalisation qu'avec l'accord explicite de l'utilisateur.
- Inviter l'étudiant à vérifier la disponibilité directement auprès de l'annonceur.
- Concevoir un parcours lisible sur mobile et ordinateur.
- Signaler clairement les données fictives utilisées dans le prototype.

---

11 : Idéation

Les pistes ci-dessous traduisent les premiers besoins exprimés et le backlog initial en possibilités de conception. Elles ne constituent pas toutes des fonctionnalités réalisées ni des choix validés par les utilisateurs.

## Pistes de solution

- **Recherche guidée** : commencer par une localisation saisie par l'étudiant, avec la possibilité d'utiliser sa position après autorisation.
- **Filtres essentiels** : proposer le type de logement, le budget, la zone et la disponibilité, en confirmant leur priorité avec les étudiants.
- **Annonces lisibles** : présenter le prix, le quartier, le type, les photos, les conditions et les informations de contact de façon structurée.
- **Disponibilité transparente** : permettre à l'annonceur de mettre à jour le statut et afficher quand l'information a été mise à jour.
- **Mise en relation directe** : donner accès au moyen de contact choisi par l'annonceur ; la messagerie intégrée n'est pas indispensable au MVP.
- **Publication encadrée** : permettre aux annonceurs de déposer et modifier leurs annonces, avec une validation administrative avant affichage public.
- **Confiance et vie privée** : ne pas exposer une adresse plus précise que nécessaire et ne pas présenter une disponibilité non confirmée comme certaine.

## Priorisation initiale

Le backlog classe comme indispensables la consultation et la recherche d'annonces, leur détail, le contact, la création d'un compte annonceur, le dépôt et la gestion d'annonces, leur modération et l'usage sur mobile comme sur ordinateur. Le tri, le profil annonceur, les signalements, la gestion détaillée des comptes et les favoris sont indiqués comme importants. La carte, les notifications et la comparaison de logements sont des évolutions possibles.

Le paiement en ligne, la réservation automatisée, l'application mobile native, la messagerie instantanée et la signature électronique sont exclus du MVP initial.

## Suite proposée

Les pistes doivent être confrontées aux besoins d'autres étudiants et d'annonceurs. Le user flow et la maquette servent de supports de discussion ; les filtres, les langues, les modalités de contact, la précision de la localisation et le processus de modération restent à décider.

---

12 : Diagramme de cas d’utilisation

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

---

13 : Conception

La conception du MVP s'appuie sur le parcours principal de l'étudiant, le parcours secondaire de dépôt d'annonce et les principes du UI Kit.

## Parcours utilisateur

Le parcours étudiant proposé suit les étapes suivantes :

**Accueil → recherche par localisation → filtres → résultats → détail du logement et emplacement → contact de l'annonceur.**

La localisation automatique est facultative. Si l'utilisateur la refuse ou si elle n'est pas disponible, la saisie manuelle doit rester possible. En l'absence de résultat, l'interface doit expliquer la situation et permettre d'élargir ou de modifier les critères. Le détail doit préciser que la disponibilité est à confirmer auprès de l'annonceur avant un déplacement.

Le parcours annonceur proposé est :

**Accueil → déposer une annonce → connexion ou inscription → formulaire → soumission à validation.**

## Principes d'interface

Le UI Kit propose une direction visuelle vert canard et turquoise, des surfaces claires, la police Inter, des composants réutilisables et une mise en page responsive. Il prévoit des libellés explicites, des états de focus visibles, des messages d'erreur lisibles et des cartes qui rendent la localisation et les informations essentielles faciles à repérer.

Les annonces de démonstration doivent être identifiées comme fictives. Une localisation exacte ne doit pas être divulguée sans décision explicite sur la protection de la vie privée. Les critères, langues et niveaux de précision proposés doivent être validés avec les utilisateurs.

## Modèle fonctionnel

Le modèle conceptuel du chapitre suivant distingue les comptes, les annonces, les logements et leurs informations de localisation et de disponibilité. Il sert à structurer les échanges et le backlog ; aucun schéma de base de données n'est présent dans le dépôt.

---

14 : Diagramme de classes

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

---

15 : Maquettes

La maquette du projet est disponible dans `docs/conception/maquette/index.html`. Elle prend la forme d'un prototype SPA de démonstration conçu pour illustrer les parcours et les écrans de la plateforme.

Le prototype présente notamment une page d'accueil responsive, la recherche et des cartes de logements, une consultation détaillée, l'accès annonceur, ainsi que des vues de démonstration liées aux espaces étudiant et annonceur. La navigation et les actions simulées permettent d'explorer l'interface ; les comptes, annonces, demandes, images et prix affichés sont fictifs.

Cette maquette est un support de conception et de discussion, pas une plateforme opérationnelle : elle n'est pas reliée à une API ni à une base de données, n'effectue pas de réservation ou de transaction réelle et ne publie pas d'annonces. Le rendu utilise Tailwind CSS via le navigateur et des images distantes, ce qui convient au prototypage mais doit être remplacé ou configuré autrement pour une mise en production.

Le UI Kit décrit la palette, la typographie, les composants, les principes responsive et les règles d'accessibilité visées. Les propositions visuelles et les parcours restent à tester auprès des utilisateurs ciblés avant d'être considérés comme validés.

---

16 : Réalisation

## État des réalisations documentées

Le dépôt contient le cadrage, le backlog initial, la planification du Sprint 0, les documents d'analyse et de conception, ainsi qu'un prototype SPA dans `docs/conception/maquette/index.html`. Le dossier `src/` ne contient qu'un fichier README indiquant qu'il accueillera le code source de l'application. Aucune application backend, base de données ou suite de tests n'est donc documentée à ce stade.

Le prototype est un fichier HTML utilisant HTML, Tailwind CSS v4 chargé via le navigateur et du JavaScript côté client. Il propose des données de démonstration et simule certains parcours ; il ne constitue pas la réalisation de services serveur ou de traitements persistants.

## Technologies envisagées pour le produit

La note de stack technique mentionne comme cible PHP 8.5, Laravel 13 et MySQL 8.0, avec Tailwind CSS v4 et Preline UI pour l'interface, Laravel Sanctum pour les besoins d'authentification ou d'API, et PHPUnit pour les tests. Ces éléments sont documentés comme choix de stack, mais leur installation et leur intégration ne sont pas attestées par les fichiers source présents.

La maquette observée utilise son propre HTML et JavaScript ; le dépôt ne montre pas d'utilisation de Blade, Alpine.js, Sanctum, PHPUnit ou d'accès MySQL. La note de stack cite aussi Kotlin et Android, alors que le cahier des charges exclut une application mobile native du premier périmètre. Ces technologies ne sont donc pas retenues comme des réalisations du MVP dans le présent rapport.

## Architecture cible

Pour la plateforme à développer, l'architecture envisagée sépare :

- **Présentation** : interface Web responsive pour la recherche et la gestion des annonces.
- **Logique applicative** : traitement des règles de recherche, de publication et de modération.
- **Données** : stockage des comptes, annonces, logements, photos et statuts.

Laravel et MySQL sont proposés dans le document de stack. Les contrôles d'accès, la validation des formulaires, la gestion des photos et les règles de modération devront être conçus et testés avant toute mise en service. Cette architecture est une cible, et non une description d'un système déjà déployé.

## Étapes suivantes

Avant de présenter le MVP comme réalisé, il reste à confirmer la stack, initialiser le code de l'application, définir le schéma de données, connecter les parcours à des services réels et tester les scénarios prioritaires, notamment la recherche, le dépôt, la modération et la mise à jour de disponibilité.

---

17 : Interfaces

Le prototype propose une interface responsive destinée aux étudiants et aux annonceurs. Sa direction visuelle utilise des tons turquoise et des fonds clairs, des cartes de logement, des formulaires aux libellés visibles et des états de focus conçus pour faciliter la navigation au clavier.

## Écrans et parcours illustrés

- **Accueil** : présentation du service, zone de recherche et accès aux annonces.
- **Résultats et détail d'une annonce** : présentation des caractéristiques, du prix, du quartier, de photos et d'une action de contact.
- **Connexion** : entrée vers les parcours de démonstration par profil.
- **Espace étudiant** : vues de démonstration pour les favoris et les demandes.
- **Espace annonceur** : vues de démonstration pour les annonces et leur dépôt.

Les interactions sont simulées dans le navigateur et les données affichées sont fictives. Il n'existe pas de compte réel ni de persistance côté serveur. L'interface finale devra notamment rendre évidentes les annonces non vérifiées, la date de mise à jour de disponibilité, les erreurs de recherche et les solutions de repli en cas de refus de géolocalisation.

Le prototype ne suffit pas à démontrer la conformité d'une application complète aux exigences d'accessibilité ou de sécurité. Ces aspects devront être vérifiés sur les écrans et fonctions effectivement développés.

---

18 : Conclusion

Le projet pose les bases d'une plateforme de logement étudiant dont la première zone d'expérimentation envisagée est Tanger. Le cadrage définit les principaux utilisateurs et les fonctions du MVP ; l'analyse disponible met en évidence les enjeux de localisation, de compréhension des annonces et de disponibilité. Le backlog, le plan du Sprint 0, le parcours utilisateur, le UI Kit, les diagrammes conceptuels et le prototype fournissent une première base de travail.

Les résultats doivent toutefois être interprétés selon leur niveau de maturité. La recherche utilisateur repose sur un entretien étudiant documenté, le persona annonceur est hypothétique et plusieurs choix du parcours restent à valider. La maquette est une démonstration côté navigateur avec des données fictives ; le dépôt ne contient pas encore d'application serveur ni de base de données.

Les prochaines étapes sont de mener des entretiens supplémentaires auprès d'étudiants et d'annonceurs, de tester les maquettes, de confirmer les priorités du MVP et les choix techniques, puis de développer les scénarios prioritaires. Une attention particulière devra être portée à la protection de la localisation, à la modération et à l'actualisation de la disponibilité des annonces.

Cette progression permettra de transformer une proposition de conception en produit vérifiable, en s'appuyant sur des retours utilisateurs plutôt que sur des hypothèses non confirmées.

---

