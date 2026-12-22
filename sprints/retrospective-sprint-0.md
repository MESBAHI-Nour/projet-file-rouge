# Rétrospective de Sprint 0 : Cadrage, Analyse et Maquette

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 0 — Cadrage, Analyse des besoins, Conception UX/UI et Prototype SPA.
- **Participants :** Product Owner, Scrum Master et Équipe de Développement — à confirmer.
- **Cadre :** Inspection constructive et bienveillante orientée amélioration continue.
- **Objectif du Sprint 0 :** Définir la vision du produit, comprendre les utilisateurs, organiser les fonctionnalités et préparer un premier prototype de la plateforme de logement étudiant.

## 2. Bilan Réflexif (Les 4 Piliers)

- **Ce qui a bien fonctionné :**
  - La rédaction progressive de la note de cadrage, de la vision produit et du Product Backlog a permis de structurer le projet avant le développement.
  - L'interview du 30/10 a apporté des premières informations concrètes sur la recherche de logement : importance de l'emplacement, expérience utilisateur, langue et disponibilité des logements.
  - La création de la carte d'empathie et du persona étudiant a aidé à transformer les observations de l'interview en besoins utilisateur. Les éléments non confirmés ont été conservés comme hypothèses.
  - Le User Flow a clarifié le parcours principal : rechercher un logement, consulter son détail, vérifier son emplacement et contacter l'annonceur.
  - Le UI Kit et le prototype SPA HTML/Tailwind CSS ont permis de matérialiser les principales interfaces : accueil, connexion, détail d'annonce, espace étudiant et espace propriétaire.

- **Ce qui a ralenti ou posé problème :**
  - Certaines notes de l'interview du 30/10 ont nécessité une clarification, notamment la mention « UX », initialement interprétée à tort comme « OK ».
  - Plusieurs ajustements ont été nécessaires pour trouver la bonne organisation des interfaces : séparation des espaces étudiant et propriétaire, puis regroupement de toutes les vues dans une seule SPA.
  - Le persona propriétaire reste une hypothèse, car aucun résultat d'entretien avec un propriétaire ou une agence n'a encore été fourni.
  - Le prototype repose sur des données et des comptes de démonstration statiques ; il ne possède pas encore d'authentification réelle ni de connexion à une base de données.
  - La stack technique cible a été définie à partir de celle du projet Blog des Lauréats, mais son installation et son fonctionnement dans ce projet restent à vérifier.

- **Ce qu'on a appris :**
  - Il faut vérifier les notes d'entretien avant de les interpréter et distinguer clairement les observations, les besoins déduits et les hypothèses.
  - Un persona doit être construit à partir de données utilisateur ; un profil sans entretien doit rester provisoire.
  - Les espaces étudiant et propriétaire doivent avoir des parcours et des fonctionnalités distincts, même lorsqu'ils sont accessibles depuis une seule SPA.
  - Un prototype statique permet de tester une organisation et une interface, mais ne valide pas le fonctionnement du backend, de l'authentification ou de la persistance des données.
  - Il est important de garder une cohérence entre la Vision Produit, le Product Backlog, le User Flow, le UI Kit et la maquette.

- **Opportunités d'amélioration :**
  - Compléter la recherche utilisateur avec des entretiens auprès d'étudiants et de propriétaires/agences.
  - Faire tester le prototype par des utilisateurs représentatifs et recueillir leurs retours sur la recherche, les filtres, les détails d'annonce et les espaces privés.
  - Transformer les retours en critères d'acceptation précis pour les User Stories du Sprint 1.
  - Préparer l'environnement Laravel, MySQL et les outils de tests avant de développer les premières fonctionnalités.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 1)

- **Action 1 — Compléter et valider la recherche utilisateur :**
  - **Responsable :** Product Owner / Responsable UX.
  - **Travail :** Interroger des étudiants ainsi que des propriétaires ou agences, puis mettre à jour les cartes d'empathie et les Personas.
  - **Critère de mesure :** Les besoins principaux sont associés à des retours d'entretien identifiables ; les hypothèses non vérifiées sont listées séparément.

- **Action 2 — Valider le périmètre du MVP et le Product Backlog :**
  - **Responsable :** Product Owner avec l'équipe.
  - **Travail :** Revoir les priorités MoSCoW, détailler les critères d'acceptation et estimer les User Stories retenues pour le Sprint 1.
  - **Critère de mesure :** Chaque User Story sélectionnée possède un objectif clair, des critères d'acceptation vérifiables et une priorité validée.

- **Action 3 — Préparer le socle technique :**
  - **Responsable :** Lead Tech / Équipe de Développement.
  - **Travail :** Initialiser le projet avec PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS v4, Preline UI et Alpine.js ; préparer la sécurité native Laravel, Sanctum et PHPUnit selon les besoins du projet.
  - **Critère de mesure :** L'application Laravel démarre, la connexion MySQL est vérifiée et les tests PHPUnit initiaux passent. Les versions et dépendances réellement installées sont documentées.

- **Action 4 — Développer et tester une première fonctionnalité verticale :**
  - **Responsable :** Équipe de Développement.
  - **Travail :** Commencer par le parcours prioritaire défini dans le backlog, par exemple la consultation de la liste des logements et du détail d'une annonce.
  - **Critère de mesure :** Les critères d'acceptation de la User Story sont satisfaits et les scénarios nominaux ainsi que les cas d'erreur prévus sont couverts par des tests automatisés adaptés.

- **Action 5 — Maintenir la documentation alignée :**
  - **Responsable :** Scrum Master / Responsable Documentation.
  - **Travail :** Mettre à jour les documents lorsque le périmètre, les décisions techniques ou les parcours changent.
  - **Critère de mesure :** Les liens entre les documents sont valides et la Vision Produit, le Product Backlog, le User Flow et les écrans développés décrivent le même périmètre.

## 4. Règles d'Équipe Actées

- Distinguer dans les documents les faits issus des entretiens, les interprétations et les hypothèses à valider.
- Ne pas considérer une maquette ou un compte de démonstration comme une fonctionnalité backend terminée.
- Toute User Story engagée dans un sprint doit avoir des critères d'acceptation compréhensibles et testables.
- Toute fonctionnalité est considérée terminée uniquement lorsqu'elle respecte la Definition of Done convenue par l'équipe, y compris les tests adaptés.
- Exécuter les vérifications automatisées pertinentes avant la Sprint Review et documenter les résultats réels, sans annoncer de tests non exécutés.
- Mettre à jour le Product Backlog et les documents de conception à chaque décision qui modifie le périmètre ou le parcours utilisateur.
