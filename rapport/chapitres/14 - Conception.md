# Conception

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
