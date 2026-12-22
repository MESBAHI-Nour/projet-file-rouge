# UI Kit & Design System — Plateforme de Logement Étudiant

## 1. Fondations graphiques & Design Tokens

Le design system de la **Plateforme de Logement Étudiant** vise une expérience claire, rassurante et facile à utiliser, notamment sur smartphone. Il met l'accent sur trois besoins ressortis de l'interview du 30/10 : comprendre facilement les informations, repérer l'emplacement d'un logement et éviter les déplacements inutiles.

La direction visuelle proposée utilise une palette **vert canard / turquoise**, associée à des neutres lumineux. Cette identité est une proposition de design à valider, pas une identité de marque déjà arrêtée.

### A. Palette chromatique

- **Couleur primaire — confiance et actions**
  - `teal-700` (`#0f766e`) : boutons principaux, liens actifs et éléments de marque.
  - `teal-800` (`#115e59`) : état hover des actions principales.
  - `teal-50` (`#f0fdfa`) : fonds légers, surfaces mises en évidence.
  - `teal-100` (`#ccfbf1`) : bordures et badges discrets.
- **Couleur secondaire — accent**
  - `amber-500` (`#f59e0b`) : petits accents, étoiles ou éléments d'attention non critiques.
  - `amber-50` (`#fffbeb`) : fond d'information douce.
- **Couleurs fonctionnelles**
  - Succès : `emerald-700` (`#047857`) sur `emerald-50` (`#ecfdf5`).
  - Avertissement : `amber-700` (`#b45309`) sur `amber-50` (`#fffbeb`).
  - Erreur : `red-700` (`#b91c1c`) sur `red-50` (`#fef2f2`).
  - Information : `sky-700` (`#0369a1`) sur `sky-50` (`#f0f9ff`).
- **Neutres — surfaces et typographie**
  - Fond principal : `slate-50` (`#f8fafc`).
  - Cartes et formulaires : `white` (`#ffffff`).
  - Bordures : `slate-200` (`#e2e8f0`).
  - Titres : `slate-900` (`#0f172a`).
  - Textes secondaires : `slate-600` (`#475569`).
  - Métadonnées : `slate-500` (`#64748b`).

### B. Échelle typographique

- **Famille :** Inter, avec une pile de secours `ui-sans-serif, system-ui, sans-serif`.
- `text-4xl` à `text-5xl` (36–48 px, extra-bold) : titre principal de la Hero Section.
- `text-3xl` (30 px, bold) : titres de sections.
- `text-xl` (20 px, semibold) : titres de cartes et sous-sections.
- `text-base` (16 px, normal) : paragraphes et contenu courant.
- `text-sm` (14 px, medium) : navigation, boutons, champs et descriptions secondaires.
- `text-xs` (12 px, semibold) : badges et métadonnées.
- **Règle :** garder des lignes courtes et des libellés explicites. Éviter les textes longs dans les boutons.

### C. Espacement, rayons et ombres

- Espacement basé sur l'échelle Tailwind : `4`, `6`, `8`, `10` et `12` pour les séparations principales.
- `rounded-lg` (8 px) : champs, boutons et badges rectangulaires.
- `rounded-xl` (12 px) : blocs de contenu et petits panneaux.
- `rounded-2xl` (16 px) : cartes de logement et grands conteneurs.
- `rounded-full` : avatars, puces et badges en forme de pilule.
- `shadow-sm` : cartes au repos.
- `shadow-md` : menus et cartes survolées.
- `shadow-lg` : panneau de recherche principal et fenêtres importantes.

### D. Grille et responsive

- Conteneur principal : `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`.
- Mobile : une colonne de cartes, navigation simplifiée, champs empilés.
- Tablette : deux colonnes de cartes lorsque l'espace le permet.
- Desktop : trois colonnes de cartes, barre de navigation complète et recherche sur une ligne.
- Les contrôles doivent rester utilisables au clavier et au toucher.

---

## 2. Composants d'interface réutilisables

### A. Boutons

- **Primaire :** `inline-flex items-center justify-center rounded-lg bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2`.
  - Usage : lancer une recherche, envoyer une demande ou publier une annonce.
- **Secondaire :** `inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2`.
  - Usage : action secondaire ou accès à des informations complémentaires.
- **Texte / Ghost :** `inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-teal-50 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600`.
  - Usage : liens secondaires et actions peu prioritaires.

### B. Champs de formulaire

- Hauteur recommandée : `min-h-12`.
- Classes de base : `w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-100`.
- Chaque champ possède un label visible.
- Les champs de recherche prévoient un exemple de valeur ou un placeholder utile.
- Les erreurs sont expliquées en texte, pas uniquement par la couleur.

### C. Badges et statuts

- **Filtre sélectionné :** `rounded-full bg-teal-700 px-4 py-2 text-xs font-semibold text-white`.
- **Filtre non sélectionné :** `rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50`.
- **Information / vérification :** `rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700`.
- **Disponibilité :** utiliser un statut daté ou confirmé par l'annonceur. Ne jamais afficher « Disponible » sans information récente.
- Pour la maquette, les badges « Exemple fictif » indiquent clairement que les annonces sont des données de démonstration.

### D. Carte de logement (Housing Card)

- **Conteneur :** `overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md`.
- **Image :** ratio 16:9, `w-full object-cover`, texte alternatif descriptif.
- **Contenu :**
  - Type de logement et badge de démonstration.
  - Titre court et explicite.
  - Quartier / localisation affichés clairement.
  - Informations essentielles : type, capacité ou équipement pertinent.
  - Prix et fréquence (uniquement lorsqu'ils sont confirmés dans les vraies annonces).
- **Action :** bouton ou lien « Voir le logement ».
- La carte complète ne doit pas cacher les actions importantes ni rendre l'accès clavier difficile.

### E. Panneau de recherche

- Fond blanc, bordure `slate-200`, rayon `rounded-2xl`, ombre douce.
- Champs proposés : ville/quartier, type de logement, budget (facultatif).
- Action principale : « Rechercher ».
- La localisation automatique reste **facultative** : bouton « Utiliser ma position » déclenché par l'utilisateur, avec demande d'autorisation du navigateur. Une recherche manuelle doit toujours rester possible.

### F. Messages système

- **Aucun résultat :** expliquer qu'aucun logement ne correspond aux critères et proposer d'élargir la recherche.
- **Localisation refusée :** expliquer que la recherche manuelle reste disponible.
- **Annonce à vérifier :** afficher une date de dernière mise à jour ou une demande de confirmation.
- **Erreur :** indiquer le problème et proposer une action de reprise.

---

## 3. Mise en page & navigation

### A. Barre de navigation (Navbar)

- Fond blanc, bordure basse `border-b border-slate-200`.
- Logo textuel provisoire : **Logement Étudiant**.
- Liens : « Accueil », « Trouver un logement », « Comment ça marche ».
- Actions : « Connexion » et « Déposer une annonce ».
- Sur mobile, les éléments secondaires sont regroupés dans une navigation compacte. La maquette HTML fournie présente une version responsive statique, sans menu interactif.

### B. Hero Section

- Titre orienté bénéfice : trouver un logement étudiant à Tanger plus simplement.
- Sous-titre qui explique la valeur : consulter les informations, repérer l'emplacement et contacter l'annonceur.
- Panneau de recherche visible dès le premier écran.
- Visuel de logement à droite sur desktop ; empilement sur mobile.
- Ne pas utiliser de statistiques non vérifiées (nombre d'annonces, d'étudiants ou de propriétaires).

### C. Section des annonces

- Titre : « Des logements à découvrir ».
- Filtres possibles : tous, chambre, studio, appartement.
- Cartes cohérentes, avec localisation et informations essentielles visibles.
- Dans la maquette, les annonces, images de démonstration et prix sont fictifs et ne représentent pas des offres réelles.

### D. Section « Comment ça marche »

1. Rechercher par ville, quartier et type de logement.
2. Comparer les informations et vérifier l'emplacement.
3. Contacter l'annonceur pour confirmer la disponibilité et organiser une visite.

### E. Section annonceur

- Présenter brièvement l'intérêt de publier une annonce.
- Bouton « Déposer une annonce ».
- Ne pas promettre de publication vérifiée ou de mise en relation garantie avant que le processus soit défini.

### F. Pied de page (Footer)

- Présentation courte de la plateforme.
- Liens utiles : recherche, publier une annonce, aide et contact (à connecter plus tard).
- Mention de la zone de lancement : Tanger, si ce périmètre est confirmé.

---

## 4. Règles UX, accessibilité et contenu

- **Contraste :** viser WCAG 2.2 AA, notamment 4,5:1 pour le texte courant et 3:1 pour les grands textes et composants graphiques pertinents.
- **Focus clavier :** chaque lien, bouton et champ possède un indicateur de focus visible.
- **Labels :** les champs ont des libellés visibles ; ne pas utiliser le placeholder comme seul label.
- **Images :** fournir un texte alternatif utile ; les images décoratives ont un `alt` vide.
- **Langue :** prévoir des textes simples en français. L'arabe pourra être ajouté ensuite avec prise en charge RTL (`dir="rtl"`) et vérification de la mise en page.
- **Localisation :** demander le consentement avant d'accéder à la position ; ne pas bloquer le parcours si l'utilisateur refuse.
- **Confiance :** indiquer clairement la date de mise à jour des annonces et encourager la confirmation de disponibilité auprès de l'annonceur.
- **UX mobile :** boutons faciles à toucher, formulaires courts, contenu essentiel visible sans surcharge.

---

## 5. Périmètre de la maquette HTML fournie

Le fichier `index.html` est une **maquette statique de la page d'accueil** réalisée avec HTML et Tailwind CSS v4 (Play CDN), sans Alpine.js et sans JavaScript applicatif.

Il présente :
- une navbar responsive ;
- une Hero Section avec formulaire de recherche ;
- une entrée de localisation facultative ;
- des cartes de logements de démonstration ;
- une section « Comment ça marche » ;
- un appel à l'action destiné aux annonceurs ;
- un footer.

Les formulaires, filtres, liens de connexion et boutons sont visuels : ils ne sont pas encore reliés à une API ou à une base de données. Le Play CDN Tailwind est utilisé pour le prototypage ; pour une mise en production, il faudra compiler les styles avec le processus d’installation officiel. Les annonces et prix sont fictifs. Les images distantes nécessitent une connexion Internet.
