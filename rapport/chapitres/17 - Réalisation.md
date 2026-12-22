# Réalisation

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
