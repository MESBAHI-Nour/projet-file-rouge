# Procès-Verbal de Sprint Review 0 : Cadrage & Prototype

## 1. Fiche d'Identification de la Séance
- **Projet :** Plateforme de Logement Étudiant
- **Sprint évalué :** Sprint 0 — Cadrage, Analyse des Besoins et Conception UX/UI
- **Participants :** Product Owner, Scrum Master et équipe de réalisation — noms à compléter
- **Sprint Goal rappelé :** Comprendre les besoins des étudiants et des annonceurs, définir le périmètre du MVP, organiser le Product Backlog et concevoir un premier prototype de la plateforme.

## 2. Démonstration & Vérification du Prototype
La démonstration porte sur le prototype statique `index.html`, réalisé en HTML, Tailwind CSS et JavaScript Vanilla. Les écrans sont regroupés dans une seule page et la navigation s'effectue côté client, sans rechargement.

- **Scénario 1 — Page d'accueil :** Présentation de la plateforme, accès à la recherche et consultation des annonces de démonstration.
- **Scénario 2 — Détail d'une annonce :** Consultation des informations du logement : photos, prix, description, équipements, localisation et coordonnées de contact fictives.
- **Scénario 3 — Connexion de démonstration :** Affichage du formulaire de connexion et utilisation de comptes fictifs pour simuler l'accès selon le rôle.
- **Scénario 4 — Espace étudiant :** Présentation de l'interface étudiant avec les rubriques prévues, notamment les favoris, les demandes et le profil.
- **Scénario 5 — Espace propriétaire :** Présentation de l'interface annonceur avec la gestion des annonces, les demandes reçues et le formulaire d'ajout.
- **Scénario 6 — Navigation SPA :** Passage entre les vues au sein de `index.html` sans rechargement complet de la page.
- **Scénario 7 — Affichage responsive :** Vérification visuelle à réaliser sur les formats ordinateur, tablette et mobile avant validation définitive.
- **Limite du prototype :** Les annonces, comptes, formulaires, favoris et demandes sont simulés. Aucune donnée n'est persistée et aucune authentification réelle n'est mise en place.

## 3. Audit de Conformité à la Definition of Done (DoD)
- **Documentation de cadrage :** Note de cadrage, vision produit, carte d'empathie, personas, Product Backlog et planification du Sprint 0 rédigés.
- **Analyse utilisateur :** Une première interview datée du 30/10 a servi de base à la carte d'empathie. Les besoins et les personas restent à enrichir avec d'autres entretiens, notamment auprès des propriétaires et des agences.
- **Conception UX :** User Flow de la page d'accueil défini ; UI Kit et prototype SPA préparés.
- **Prototype :** Les principales vues sont réunies dans un seul fichier `index.html` : accueil, connexion, détail d'annonce, espace étudiant et espace propriétaire.
- **Stack cible :** PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS v4, Preline UI, Alpine.js, sécurité native Laravel, Sanctum et PHPUnit. Cette stack est retenue comme cible de réalisation, mais son installation et son fonctionnement ne sont pas encore démontrés dans le prototype statique.
- **Tests automatisés :** Aucun résultat PHPUnit n'est déclaré à ce stade ; les tests seront ajoutés lors de la mise en place du socle Laravel.
- **État de la DoD :** Les livrables de cadrage et de conception sont préparés. La validation responsive, les tests utilisateurs, l'installation de la stack cible, la connexion MySQL et les tests automatisés restent à effectuer.

## 4. Bilan du Périmètre Sprint 0
- **Cadrage & Vision Produit :** `note-cadrage.md` et `vision-produit.md` — **Rédigés, à valider avec les parties prenantes**.
- **Empathie & Personas :** `carte-empathie-logement-etudiant.md` et `personas.md` — **Première version disponible ; collecte terrain à compléter**.
- **Product Backlog :** `product-backlog-initial.md` — **Backlog initial organisé par Epics et priorités MoSCoW ; estimations à réviser après validation des besoins**.
- **Planification Scrum :** `planification-sprint-0.md` — **Plan de Sprint 0 préparé**.
- **User Flow :** `user-flow-accueil-logement-etudiant.md` — **Parcours principal et parcours annonceur décrits**.
- **UI Kit & Maquette :** `ui-kit.md` et `index.html` — **Prototype statique SPA préparé ; tests d'utilisabilité formels à réaliser**.
- **Socle technique Laravel :** **Non réalisé dans ce Sprint 0** — installation Laravel, configuration MySQL, authentification réelle et tests PHPUnit à planifier.

## 5. Décision & Suites à Donner
- **Décision proposée :** **GO conditionnel** pour le Sprint 1, consacré à la mise en place du socle technique et à la validation des parcours prioritaires.
- **Conditions avant ou pendant le Sprint 1 :** compléter les entretiens auprès des étudiants et des annonceurs ; valider le périmètre MVP avec le Product Owner ; vérifier le prototype sur mobile et ordinateur ; confirmer la stack cible et préparer l'environnement de développement.
- **Objectif proposé du Sprint 1 :** Initialiser Laravel 13, configurer MySQL 8.0, intégrer Tailwind CSS v4 et Preline UI, mettre en place les premières règles d'accès et créer les premiers modèles et tests liés aux annonces.
- **Points à suivre :** disponibilité réelle des logements, fiabilité et mise à jour des annonces, compréhension linguistique, précision de la localisation et simplicité de contact entre étudiant et annonceur.
