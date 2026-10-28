# RÔLE

Tu es un développeur PHP / JavaScript, niveau étudiant, expert Tailwind CSS.
Génère de zéro une petite application d'administration (SPA) pour une
"Plateforme Vente de Photos", en reproduisant EXACTEMENT l'architecture, les
technologies et le style de code de mon prototype de référence (branche
session_3), dont je colle les fichiers à la fin de ce message : api.php,
GenreController.php, GestionGenre.php, Genre.php, app.js, index.html.

# CODE SIMPLE (règle n°1)

Même méthode que le prototype : foreach / for / if-else, une méthode = une
seule tâche, noms clairs en français, commentaires courts. INTERDIT : async/await,
reduce, map/filter en chaîne, destructuring, spread, héritage, interfaces,
namespaces, traits, design patterns, méthodes statiques inutiles.

# RÈGLES STRICTES

- Utilise UNIQUEMENT : PHP natif (pas de framework, pas de Composer), fichiers JSON
  comme base de données, JavaScript vanilla avec fetch(...).then(...) (aucune
  bibliothèque, pas de modules ES, balises <script> classiques), HTML, et
  Tailwind CSS v3 via <script src="https://cdn.tailwindcss.com"></script>.
- N'ajoute AUCUN outil, bibliothèque, fichier, dossier, fonctionnalité ou concept
  non décrit ici (pas de CSS personnalisé, pas de <style>, pas de tailwind.config,
  pas d'icônes, pas de polices personnalisées, pas de mode sombre, pas de modales,
  pas de classe JS "Api", pas de toast). Si tu penses qu'il manque quelque chose,
  ARRÊTE-TOI et demande-moi.
- Pas d'authentification, pas de sessions, pas de pages publiques, pas de pages
  Photographe. Partie administrateur uniquement.
- Interface en français (<html lang="fr">). Identifiants du code en français.

# ARCHITECTURE BACKEND (celle du prototype, 4 couches)

1. api_xxx.php (routeur) : require_once du contrôleur, crée l'objet contrôleur,
   lit $_SERVER["REQUEST_METHOD"] (et le paramètre d'URL "action" si besoin),
   if / else if simples, echo json_encode(...). Rien d'autre.
2. XxxController.php : appelle la classe Gestion, transforme les objets en
   tableaux avec foreach + getters (comme listerGenres), lit php://input pour le
   JSON ($_POST et $_FILES pour le multipart), attrape les exceptions et choisit
   le code HTTP avec http_response_code().
3. GestionXxx.php : lit/écrit le JSON, crée les objets dans une boucle (comme
   getAll() du prototype), contient ajouter / modifier / supprimer / valider.
4. Entité (StylePhotographique.php, Image.php) : attributs privés, constructeur,
   getters, setters, toArray(). Le constructeur appelle les setters. Les setters
   LÈVENT InvalidArgumentException si la valeur est invalide (jamais d'ignorance
   silencieuse). La classe Image a valider() qui lève une exception si l'image est
   déjà "valide".
Photographe et Licence : PAS de classe entité ; GestionPhotographe et
GestionLicence lisent le JSON et renvoient les tableaux, GET seulement
(autre méthode -> 405).

# STRUCTURE DES DOSSIERS (racine du projet, servie par php -S)

backend/
  api/          api_style.php, api_image.php, api_photographe.php, api_licence.php
  controllers/  StyleController.php, ImageController.php,
                PhotographeController.php, LicenceController.php
  classes/      StylePhotographique.php, Image.php, GestionStyle.php,
                GestionImage.php, GestionPhotographe.php, GestionLicence.php
  data/         gestionStyle.json, gestionImage.json,
                gestionPhotographe.json, gestionLicence.json
  images/       (créé avec un fichier .gitkeep)
frontend/
  index.html    (la seule page de la SPA)
  assets/js/    app.js (navigation SPA uniquement), styles.js, images.js
conception/     (mes diagrammes, ne rien générer)
Le nom de fichier = nom de la classe, avec la même casse exacte dans les require_once.

# MODÈLE DE DONNÉES (noms EXACTEMENT comme clés JSON et propriétés PHP)

StylePhotographique : id_style (int), nom_style (string), description (string)
Image : id_image (int), titre (string), description (string), url_image (string),
        date_ajout (date Y-m-d), statut ("en_attente" ou "valide"),
        id_style (int), id_photographe (int), id_licence (int)
Relations : un style classifie 0..* images ; une image a exactement un style, un
photographe et une licence.
gestionPhotographe.json : id_photographe, nom, prenom (SANS email, SANS mot de passe)
gestionLicence.json : id_licence, nom_licence, description, conditions
url_image = chemin relatif au dossier backend, ex. "images/ab12cd.jpg".
Données d'exemple : gestionStyle.json (3 styles valides), gestionPhotographe.json (2),
gestionLicence.json (2), gestionImage.json VIDE ([]).

# PÉRIMÈTRE (administrateur)

1. Style photographique : consulter, ajouter, modifier, supprimer.
2. Image : consulter, ajouter (avec upload), modifier (remplacement facultatif de la
   photo), valider, supprimer.

# RÈGLES BACKEND COMMUNES

- header("Content-Type: application/json; charset=utf-8") ; JSON_UNESCAPED_UNICODE +
  JSON_PRETTY_PRINT à l'écriture ; chemins avec __DIR__ (jamais "../data/") ;
  écritures avec LOCK_EX ; aucun warning PHP si une clé manque ou si le corps est
  invalide (réponse 422).
- Codes HTTP : 200 lecture/modif/suppression, 201 création (renvoyer l'élément créé,
  pas toute la liste), 404 id inconnu, 405 méthode non autorisée, 409 conflit,
  422 données invalides. Erreur = {"erreur": "..."}.
- IDs : max(id existants) + 1 (1 si vide), JAMAIS count()+1.

# STYLE (api_style.php)

GET (liste, ou un seul avec ?id=), POST (création, corps JSON), PUT ?id=
(modification, corps JSON), DELETE ?id=.

- Validation : nom_style >= 2 caractères, description >= 10 (trim, mb_strlen).
- Nom de style unique (insensible à la casse) -> 409 si doublon.
- DELETE d'un style utilisé par au moins une image -> 409
  {"erreur": "Ce style est utilisé par des images"}.

# IMAGE (api_image.php)

- GET (liste, ou une seule avec ?id=).
- POST sans action : créer une image.
- POST ?id=X&action=modifier : modifier (multipart, car PHP ne remplit pas $_FILES
  pour PUT).
- PUT ?id=X&action=valider : statut -> "valide" (404 si inconnue, 409 si déjà valide).
- DELETE ?id=X : supprime l'entrée JSON ET le fichier physique dans backend/images/
  (unlink seulement s'il existe et si le chemin reste dans backend/images/).
- Autre -> 405.
- Les deux POST reçoivent du multipart/form-data : champs titre, description,
  id_style, id_photographe, id_licence et fichier dans "fichier". Lire les champs
  dans $_POST et le fichier dans $_FILES (jamais php://input). La gestion du fichier
  est dans UNE méthode privée de GestionImage (enregistrerFichier()) utilisée par
  la création et la modification.
- Validation : titre >= 2, description >= 10 (trim, mb_strlen) ; id_style doit
  exister dans gestionStyle.json ; id_photographe dans gestionPhotographe.json ;
  id_licence dans gestionLicence.json.
- Fichier : si $_FILES est vide alors que CONTENT_LENGTH > 0 -> 422 "Fichier trop
  volumineux (limite du serveur)". Vérifier $_FILES["fichier"]["error"] : à la
  CRÉATION, UPLOAD_ERR_NO_FILE -> 422 "Photo obligatoire" ; à la MODIFICATION,
  UPLOAD_ERR_NO_FILE = "garder la photo actuelle" ; toute autre erreur -> 422 avec
  un message français clair. Formats : jpg, jpeg, png, webp. Vérifier le VRAI type
  MIME côté serveur (finfo_file ou getimagesize), jamais l'extension ni le type
  envoyé par le client. Taille max 5 Mo. Ne JAMAIS utiliser le nom du client : nom
  aléatoire bin2hex(random_bytes(16)) + extension du MIME vérifié. Enregistrer avec
  move_uploaded_file dans backend/images/.
- CRÉATION : date_ajout = date("Y-m-d") côté serveur ; statut = "en_attente". Si
  l'écriture du JSON échoue après le déplacement du fichier, supprimer le fichier.
- MODIFICATION : vérifier que l'id existe AVANT de toucher un fichier (sinon 404).
  Met à jour titre, description, id_style, id_photographe, id_licence ; ne change
  jamais id, date_ajout ni statut. Si nouveau fichier : le valider et l'enregistrer,
  écrire le JSON avec le nouvel url_image, et SEULEMENT APRÈS écriture réussie
  supprimer l'ancien fichier. Si l'écriture échoue, supprimer le nouveau fichier et
  garder l'ancien. Sans fichier : garder url_image actuel.

# FRONTEND

- index.html : page unique, <html lang="fr">. Barre latérale sombre avec titre
  "Dashboard Admin" et deux liens (#nav-styles -> "#styles", #nav-images ->
  "#images"), zone principale avec #message-container et deux sections
  (#section-styles, #section-images). Une seule visible à la fois (classe "hidden").
  Balises <script> fermées explicitement, en fin de body, dans l'ordre : styles.js,
  images.js, app.js (chemin assets/js/).
- URLs fetch : "<http://localhost:8000/backend/api/api_xxx.php>" (comme le prototype).
- app.js : navigation par hash (#styles par défaut, #images), exécutée au
  DOMContentLoaded et à chaque "hashchange" ; met en évidence le lien actif et pose
  aria-current="page". Classes actives/inactives dans deux constantes. Rien d'autre.
- Chaque fichier JS : même style que app.js du prototype (une fonction par action :
  afficherXxx, ajouter, modifier, supprimer ; écouteurs dans DOMContentLoaded) ;
  vérifie que les éléments du DOM existent ; vérifie response.ok sur chaque fetch ;
  affiche succès/erreur dans #message-container (jamais seulement console.error) ;
  charge ses données au DOMContentLoaded et quand sa section est ouverte.
- Sécurité : JAMAIS innerHTML / insertAdjacentHTML avec des données du serveur ;
  lignes construites avec createElement et textContent.
- styles.js : tableau (ID, Nom, Description, Actions : Modifier / Supprimer), bouton
  "+ Nouveau style" qui affiche le formulaire masqué (même formulaire pour créer et
  modifier), bouton "Annuler", window.confirm avant suppression.
- images.js : tableau (ID, miniature, Titre, Style, Photographe "prenom nom", Licence,
  Statut, Date d'ajout, Actions : Modifier / Valider (seulement si "en_attente") /
  Supprimer). Noms résolus en chargeant api_style.php, api_photographe.php et
  api_licence.php. Miniature : <img> src "../backend/" + url_image, alt = titre.
  Tableau vide : une ligne "Aucune image pour le moment.".
- Formulaire image (masqué, bouton "+ Nouvelle image") : titre, description
  (textarea), style (<select>), photographe (<select>, "prenom nom"), licence
  (<select>), photo (<input type="file" accept="image/jpeg,image/png,image/webp">).
  Chaque champ a un <label for> correspondant à l'id du champ.
  - AJOUT : photo obligatoire ; fetch(API, {method:"POST", body: formData}) avec un
    FormData. Ne JAMAIS définir Content-Type à la main.
  - MODIFICATION : même formulaire pré-rempli, miniature actuelle, libellé
    "Remplacer la photo (facultatif)", input fichier NON obligatoire ;
    fetch(API + "?id=" + id + "&action=modifier", {method:"POST", body: formData}).
  - Après succès : masquer et réinitialiser le formulaire, recharger la liste,
    message de succès. Réinitialiser formulaire, input fichier et état d'édition à
    chaque clic sur "+ Nouvelle image" ou "Annuler". Désactiver le bouton d'envoi
    pendant la requête.

# STYLE (Tailwind v3 uniquement, ces jetons partout)

- Palette : slate (neutres), indigo (accent), vert (succès), ambre (attente), rouge
  (danger). Body : "min-h-screen bg-slate-100 text-slate-800 antialiased".
- Barre latérale : "bg-slate-900", titre "text-white font-semibold tracking-tight".
  Liens : "rounded-lg px-3 py-2 text-sm font-medium transition-colors" ; inactif
  "text-slate-300 hover:bg-slate-800 hover:text-white" ; actif "bg-indigo-600 text-white".
- Cartes : "bg-white rounded-xl shadow-sm ring-1 ring-slate-200". Titre de page :
  "text-2xl font-semibold tracking-tight text-slate-900", sous-titre
  "text-sm text-slate-500", bouton principal aligné à droite.
- Boutons (tous avec "transition-colors focus:outline-none focus-visible:ring-2
  focus-visible:ring-offset-2 rounded-lg px-4 py-2 text-sm font-medium") : principal
  "bg-indigo-600 text-white hover:bg-indigo-700 focus-visible:ring-indigo-500" ;
  secondaire "bg-white text-slate-700 ring-1 ring-slate-300 hover:bg-slate-50" ;
  succès "bg-green-600 text-white hover:bg-green-700" ; danger "bg-white text-red-600
  ring-1 ring-red-200 hover:bg-red-50" ; petite variante "px-3 py-1.5 text-xs".
- Formulaires : label "block text-sm font-medium text-slate-700 mb-1" ; champs
  "w-full rounded-lg border-0 ring-1 ring-slate-300 px-3 py-2 text-sm
  placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" ;
  grille "grid gap-4 md:grid-cols-2" ; boutons "flex justify-end gap-3".
- Tableaux : conteneur "overflow-x-auto" dans une carte ; "min-w-full divide-y
  divide-slate-200" ; thead "bg-slate-50", th "px-4 py-3 text-left text-xs
  font-semibold uppercase tracking-wider text-slate-500" (scope="col") ; lignes
  "hover:bg-slate-50 transition-colors" ; td "px-4 py-3 text-sm text-slate-700".
- Badge statut : base "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs
  font-medium" ; valide "bg-green-50 text-green-700 ring-1 ring-inset
  ring-green-600/20" ; en attente "bg-amber-50 text-amber-700 ring-1 ring-inset
  ring-amber-600/20".
- Miniature : "h-14 w-14 rounded-lg object-cover ring-1 ring-slate-200".
- Messages : "rounded-lg px-4 py-3 text-sm" ; succès "bg-green-50 text-green-800
  ring-1 ring-green-200" ; erreur "bg-red-50 text-red-800 ring-1 ring-red-200" ;
  role="alert".
- Responsive : desktop "md:flex-row", barre latérale "md:w-64 md:sticky md:top-0
  md:h-screen" ; mobile : barre latérale en haut avec liens en ligne défilante,
  tableaux défilants horizontalement, grilles sur une colonne.
- Accessibilité : <label for> partout, focus visible, boutons <button>.

# EFFETS 3D (arbitrary values Tailwind v3, pas de classes v4)

- Miniatures : "transition-transform duration-300 ease-out
  hover:[transform:perspective(600px)_rotateY(-14deg)_rotateX(6deg)_scale(1.15)]
  hover:shadow-xl hover:relative hover:z-10".
- Cartes de formulaire seulement : "transition-all duration-300 ease-out
  hover:[transform:perspective(1000px)_rotateX(2deg)_rotateY(-2deg)] hover:shadow-2xl".
- Boutons principaux : "shadow-[0_5px_0_0_#3730a3] transition-all duration-100
  active:translate-y-1 active:shadow-[0_1px_0_0_#3730a3]".
- Jamais de 3D sur lignes/tableaux, texte, champs, barre latérale, zone de messages.
  Chaque élément animé a aussi "motion-reduce:transition-none
  motion-reduce:hover:[transform:none]". Le conteneur du tableau des images utilise
  overflow-x-auto (jamais overflow-hidden).

# À NE PAS COPIER DU PROTOTYPE

count()+1 pour les IDs, chemins relatifs "../data/", innerHTML avec des données du
serveur, toast, label for qui ne correspond pas à l'id, require_once avec une casse
différente du nom de fichier, absence de validation et de codes HTTP.

# ÉTAPES ET FORMAT DE SORTIE

1. Avant tout code : en 5 lignes, résume l'architecture du prototype que tu as comprise.
2. Affiche l'arborescence finale.
3. Puis chaque fichier COMPLET, un bloc de code par fichier avec son chemin en titre,
   dans l'ordre : classes (entités puis Gestion), controllers, api, JSON, puis
   frontend (index.html, app.js, styles.js, images.js). Ne coupe aucun fichier.
4. Termine par : (a) la commande (php -S localhost:8000 depuis la racine) et l'URL
   de la page (<http://localhost:8000/frontend/index.html>), (b) 5 tests manuels,
   (c) en 3 à 5 lignes, tout ce que tu as supposé ou été tenté d'ajouter hors des
   règles ci-dessus (ne l'implémente PAS).
