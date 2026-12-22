---
marp: true
title: Plateforme de Logement Étudiant — Présentation du Sprint 0
description: Présentation du contexte, de la méthodologie, de l'analyse des besoins, de la conception et de la stack technique.
lang: fr-FR
paginate: true
size: 16:9
theme: default
style: |
  :root {
    --teal: #0f766e;
    --teal-dark: #134e4a;
    --teal-soft: #ccfbf1;
    --ink: #172b2a;
    --muted: #536765;
    --paper: #f6faf9;
    --line: #d8e5e2;
    --gold: #d6a84f;
  }
  section {
    background: var(--paper);
    color: var(--ink);
    font-family: "Aptos", "Arial", sans-serif;
    font-size: 22px;
    padding: 54px 68px;
  }
  h1, h2, h3 { color: var(--teal-dark); }
  h1 { font-size: 2.05em; line-height: 1.12; }
  h2 { font-size: 1.5em; margin-bottom: 0.5em; }
  h3 { font-size: 1.05em; margin-bottom: 0.35em; }
  p, li { line-height: 1.28; }
  strong { color: var(--teal-dark); }
  a { color: var(--teal); }
  code { color: var(--teal-dark); background: #e8f2f0; padding: 0.08em 0.28em; border-radius: 5px; }
  table { font-size: 0.72em; width: 100%; border-collapse: collapse; }
  th { background: var(--teal-dark); color: #fff; }
  td, th { padding: 8px 10px; border: 1px solid var(--line); }
  blockquote { border-left: 6px solid var(--gold); background: #fff; padding: 12px 20px; color: var(--muted); }
  header, footer { color: var(--muted); font-size: 13px; }
  section::after { color: var(--muted); font-size: 13px; }
  .eyebrow { color: var(--teal); font-size: 0.68em; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; }
  .subtitle { color: var(--muted); font-size: 1.05em; }
  .lead { background: linear-gradient(135deg, #effaf7 0%, #f6faf9 58%, #e4f3ef 100%); }
  .lead h1 { font-size: 2.5em; max-width: 820px; }
  .lead strong { color: var(--teal); }
  .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
  .grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
  .card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 16px 18px; }
  .card h3 { margin-top: 0; }
  .tag { display: inline-block; background: var(--teal-soft); color: var(--teal-dark); font-weight: 700; font-size: 0.68em; padding: 4px 10px; border-radius: 999px; }
  .muted { color: var(--muted); }
  .small { font-size: 0.72em; }
  .tiny { font-size: 0.62em; }
  .big-number { color: var(--teal); font-size: 2em; font-weight: 800; line-height: 1; }
  .flow { display: flex; align-items: stretch; gap: 8px; margin: 18px 0; }
  .step { flex: 1; background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 12px 9px; text-align: center; font-size: 0.72em; }
  .arrow { align-self: center; color: var(--teal); font-weight: 800; }
  .rule { border-top: 3px solid var(--gold); width: 90px; margin: 18px 0; }
  .right { text-align: right; }
  .center { text-align: center; }
  .no-bullets { list-style: none; padding-left: 0; }
  .no-bullets li { margin: 10px 0; }
  .footer-note { position: absolute; bottom: 42px; left: 68px; color: var(--muted); font-size: 13px; }
---

<!-- _class: lead -->
<div class="eyebrow">Présentation du projet · Sprint 0</div>

# Plateforme de Logement Étudiant

**Faciliter la recherche de logement et la mise en relation entre étudiants et annonceurs.**

<div class="rule"></div>

<div class="grid2">
  <div>
    <span class="tag">Projet digital</span>
    <p class="subtitle">Première expérimentation : Tanger</p>
  </div>
  <div class="right muted small">
    Cadrage · Recherche utilisateur · UX/UI · Prototype SPA
  </div>
</div>

---

<div class="eyebrow">Sommaire</div>

# Plan de la présentation

<div class="grid2">
  <div class="card"><span class="tag">01</span><h3>Introduction</h3><p class="small muted">Présentation et objectif du produit.</p></div>
  <div class="card"><span class="tag">02</span><h3>Contexte du projet</h3><p class="small muted">Problématique, utilisateurs et terrain initial.</p></div>
  <div class="card"><span class="tag">03</span><h3>Méthodologie et planification</h3><p class="small muted">Design Thinking, Scrum et Sprint 0.</p></div>
  <div class="card"><span class="tag">04</span><h3>Analyse des besoins</h3><p class="small muted">Interview, empathie, personas et backlog.</p></div>
  <div class="card"><span class="tag">05</span><h3>Conception</h3><p class="small muted">User Flow, UI Kit et maquette SPA.</p></div>
  <div class="card"><span class="tag">06</span><h3>Stack technique</h3><p class="small muted">Technologies du prototype et cible proposée.</p></div>
</div>

---

<div class="eyebrow">01 · Introduction</div>

# Présentation du produit

La **Plateforme de Logement Étudiant** est un projet de plateforme web qui vise à simplifier la recherche de logement pour les étudiants et à faciliter la publication d'offres par les propriétaires et les agences.

<div class="grid2">
  <div class="card">
    <h3>Pour les étudiants</h3>
    <ul>
      <li>Rechercher des logements disponibles.</li>
      <li>Comprendre les informations d'une annonce.</li>
      <li>Consulter l'emplacement avant un déplacement.</li>
      <li>Contacter l'annonceur.</li>
    </ul>
  </div>
  <div class="card">
    <h3>Pour les annonceurs</h3>
    <ul>
      <li>Publier une annonce de logement.</li>
      <li>Présenter les caractéristiques du bien.</li>
      <li>Gérer les annonces publiées.</li>
      <li>Recevoir les demandes des étudiants.</li>
    </ul>
  </div>
</div>

---

<div class="eyebrow">02 · Contexte du projet</div>

# Problématique et opportunité

<div class="grid2">
  <div class="card">
    <h3>Constats issus de l'entretien du 30/10</h3>
    <ul>
      <li>Difficulté à connaître l'emplacement avant de se déplacer.</li>
      <li>Problèmes de compréhension liés à la langue.</li>
      <li>Difficulté à identifier les logements réellement disponibles.</li>
      <li>La localisation automatique et l'expérience utilisateur (UX) ont aussi été évoquées.</li>
    </ul>
  </div>
  <div class="card">
    <h3>Problème à résoudre</h3>
    <p>Comment permettre à un étudiant de trouver plus facilement un logement, de comprendre l'annonce, de vérifier sa localisation et de contacter un annonceur ?</p>
    <div class="rule"></div>
    <span class="tag">Terrain de départ</span>
    <p><strong>Tanger</strong> est la ville retenue pour une première expérimentation du projet.</p>
  </div>
</div>


---

<div class="eyebrow">03 · Méthodologie et planification</div>

# Deux approches complémentaires

<div class="grid2">
  <div class="card">
    <span class="tag">Comprendre et concevoir</span>
    <h2>Design Thinking</h2>
    <div class="flow" style="display:block">
      <div class="step">1. Empathie<br><span class="muted">Comprendre les utilisateurs</span></div>
      <div class="arrow center">↓</div>
      <div class="step">2. Définition<br><span class="muted">Formuler les problèmes</span></div>
      <div class="arrow center">↓</div>
      <div class="step">3. Idéation<br><span class="muted">Imaginer des solutions</span></div>
      <div class="arrow center">↓</div>
      <div class="step">4. Prototype<br><span class="muted">Rendre la solution visible</span></div>
      <div class="arrow center">↓</div>
      <div class="step">5. Test<br><span class="muted">Recueillir les retours</span></div>
    </div>
  </div>
  <div class="card">
    <span class="tag">Organiser et livrer</span>
    <h2>Scrum</h2>
    <ul>
      <li><strong>Product Backlog :</strong> liste priorisée des besoins et fonctionnalités.</li>
      <li><strong>Sprint Planning :</strong> sélection du travail à réaliser.</li>
      <li><strong>Sprint :</strong> réalisation par itérations courtes.</li>
      <li><strong>Daily Scrum :</strong> synchronisation de l'équipe.</li>
      <li><strong>Review :</strong> présentation de l'incrément.</li>
      <li><strong>Retrospective :</strong> amélioration de la manière de travailler.</li>
    </ul>
  </div>
</div>


---

<div class="eyebrow">03 · Méthodologie et planification</div>

# Scrum : planification du Sprint 0

<div class="grid2">
  <div class="card">
    <div class="big-number">10</div>
    <p><strong>jours ouvrés prévus</strong></p>
    <p class="small muted">Sprint de préparation avant le développement des fonctionnalités métier.</p>
  </div>
  <div class="card">
    <h3>Objectif du Sprint 0</h3>
    <p>Obtenir une base de projet claire : besoins identifiés, périmètre initial, parcours utilisateur, identité visuelle, maquette et décisions techniques préparatoires.</p>
  </div>
</div>

| Période indicative | Travaux planifiés | Productions attendues |
|---|---|---|
| J1–J2 | Cadrage, dépôt Git, organisation | Note de cadrage |
| J3–J4 | Entretiens, carte d'empathie, personas | Empathy Map, Personas |
| J5 | Vision produit et priorisation | Vision Produit, Product Backlog initial |
| J6–J7 | Parcours et navigation | User Flow |
| J8–J9 | Identité visuelle et maquette | UI Kit, prototype de la page d'accueil et des espaces |
| J10 | Vérification, tests de base et bilan | Vérification du prototype, bilan Sprint 0 |


---

<div class="eyebrow">04 · Analyse des besoins</div>

# Recherche utilisateur : premier entretien

<div class="grid2">
  <div class="card">
    <span class="tag">Interview · 30/10</span>
    <h3>Enseignements relevés</h3>
    <ul>
      <li>Besoin de connaître la localisation du logement avant de se déplacer.</li>
      <li>Barrière linguistique lors de la recherche ou de la compréhension des annonces.</li>
      <li>Difficulté à trouver des offres disponibles.</li>
      <li>Importance de l'expérience utilisateur et discussion autour de la localisation automatique.</li>
    </ul>
  </div>
  <div class="card">
    <h3>Traduction en besoins produit</h3>
    <ul>
      <li>Informations de localisation compréhensibles.</li>
      <li>Annonces structurées et faciles à lire.</li>
      <li>Indication claire de la disponibilité.</li>
      <li>Recherche simple, avec localisation automatique facultative et recherche manuelle.</li>
    </ul>
    <div class="rule"></div>
  </div>
</div>

---

<div class="eyebrow">04 · Analyse des besoins</div>

# Empathie et profils utilisateurs

<div class="grid2">
  <div class="card">
    <h3>Persona principal · Étudiant</h3>
    <span class="tag">Fondé sur l'entretien</span>
    <ul>
      <li><strong>Objectif :</strong> trouver un logement adapté.</li>
      <li><strong>Frustrations :</strong> localisation peu claire, langue, disponibilité incertaine.</li>
      <li><strong>Attentes :</strong> informations fiables, recherche simple, contact facile.</li>
    </ul>
  </div>
  <div class="card">
    <h3>Persona secondaire · Propriétaire / agence</h3>
    <span class="tag">Hypothèse à valider</span>
    <ul>
      <li><strong>Objectif :</strong> présenter et louer un logement.</li>
      <li><strong>Besoins supposés :</strong> publier une annonce, ajouter des photos, gérer les demandes.</li>
      <li><strong>À vérifier :</strong> processus de publication, critères de confiance et attentes de suivi.</li>
    </ul>
  </div>
</div>


---

<div class="eyebrow">04 · Analyse des besoins</div>

# Vision produit et premières fonctionnalités

<blockquote>
  Permettre aux étudiants de rechercher et consulter des logements plus facilement, tout en donnant aux propriétaires et agences un espace simple pour publier et gérer leurs annonces.
</blockquote>

<div class="grid3">
  <div class="card">
    <h3>Étudiant</h3>
    <ul class="small">
      <li>Rechercher un logement</li>
      <li>Filtrer les résultats</li>
      <li>Consulter les détails</li>
      <li>Enregistrer des favoris</li>
      <li>Contacter l'annonceur</li>
    </ul>
  </div>
  <div class="card">
    <h3>Propriétaire / agence</h3>
    <ul class="small">
      <li>Créer un compte</li>
      <li>Publier une annonce</li>
      <li>Modifier ses annonces</li>
      <li>Gérer les demandes</li>
    </ul>
  </div>
  <div class="card">
    <h3>Administration</h3>
    <ul class="small">
      <li>Gérer les utilisateurs</li>
      <li>Contrôler les annonces</li>
      <li>Traiter les signalements</li>
    </ul>
    <p class="tiny muted">Périmètre à préciser.</p>
  </div>
</div>


---

<div class="eyebrow">05 · Conception</div>

# User Flow : parcours principal de l'étudiant

<div class="flow">
  <div class="step"><strong>1</strong><br>Accueil</div><div class="arrow">→</div>
  <div class="step"><strong>2</strong><br>Recherche</div><div class="arrow">→</div>
  <div class="step"><strong>3</strong><br>Filtres et résultats</div><div class="arrow">→</div>
  <div class="step"><strong>4</strong><br>Détail du logement</div><div class="arrow">→</div>
  <div class="step"><strong>5</strong><br>Contacter l'annonceur</div>
</div>

<div class="grid2">
  <div class="card">
    <h3>Choix de recherche</h3>
    <ul>
      <li>Saisie manuelle de la ville ou du quartier.</li>
      <li>Localisation automatique facultative, après autorisation.</li>
      <li>Filtres selon les critères retenus pour le MVP.</li>
    </ul>
  </div>
  <div class="card">
    <h3>États à gérer</h3>
    <ul>
      <li>Aucun logement trouvé.</li>
      <li>Annonce devenue indisponible.</li>
      <li>Localisation refusée ou indisponible.</li>
      <li>Erreur réseau et affichage mobile.</li>
    </ul>
  </div>
</div>


---

<div class="eyebrow">05 · Conception</div>

# UI Kit et identité visuelle

<div class="grid2">
  <div class="card">
    <h3>Direction visuelle</h3>
    <p>Une interface simple, rassurante et moderne, avec une identité orientée logement et confiance.</p>
    <div style="display:flex; gap:10px; margin:16px 0;">
      <div style="background:#0f766e;width:54px;height:54px;border-radius:10px;"></div>
      <div style="background:#134e4a;width:54px;height:54px;border-radius:10px;"></div>
      <div style="background:#ccfbf1;width:54px;height:54px;border-radius:10px;border:1px solid #b6d9d2;"></div>
      <div style="background:#f6faf9;width:54px;height:54px;border-radius:10px;border:1px solid #d8e5e2;"></div>
      <div style="background:#172b2a;width:54px;height:54px;border-radius:10px;"></div>
    </div>
    <p class="small muted">Vert canard · Vert foncé · Menthe · Fond clair · Texte profond</p>
  </div>
  <div class="card">
    <h3>Composants définis</h3>
    <ul>
      <li>Typographie et hiérarchie des titres.</li>
      <li>Boutons primaires, secondaires et discrets.</li>
      <li>Champs de recherche et formulaires.</li>
      <li>Badges, cartes de logement et navigation.</li>
      <li>Rayons, ombres, espacements et états de focus.</li>
    </ul>
  </div>
</div>


---

<div class="eyebrow">05 · Conception</div>

# Prototype SPA : vues conçues

<div class="grid3">
  <div class="card">
    <span class="tag">Vue publique</span>
    <h3>Accueil</h3>
    <p class="small">Recherche, filtres et aperçu des annonces.</p>
  </div>
  <div class="card">
    <span class="tag">Vue publique</span>
    <h3>Détail annonce</h3>
    <p class="small">Photos, prix, description, équipements, localisation et contact.</p>
  </div>
  <div class="card">
    <span class="tag">Accès</span>
    <h3>Connexion</h3>
    <p class="small">Formulaire de connexion et redirection selon le rôle de démonstration.</p>
  </div>
  <div class="card">
    <span class="tag">Espace étudiant</span>
    <h3>Tableau de bord</h3>
    <p class="small">Favoris, demandes et informations du profil.</p>
  </div>
  <div class="card">
    <span class="tag">Espace annonceur</span>
    <h3>Tableau de bord</h3>
    <p class="small">Annonces, demandes reçues et formulaire d'ajout de logement.</p>
  </div>
  <div class="card">
    <span class="tag">Navigation</span>
    <h3>SPA</h3>
    <p class="small">Changement de vue côté navigateur sans rechargement complet de la page.</p>
  </div>
</div>


---

<div class="eyebrow">06 · Stack technique</div>

# Stack technique retenue pour le projet

<div class="grid2">
  <div class="card">
    <span class="tag">Backend & données</span>
    <h3>Logique métier et stockage</h3>
    <ul>
      <li><strong>PHP 8.5 :</strong> langage côté serveur.</li>
      <li><strong>Laravel 13 :</strong> framework backend, routes, contrôleurs, modèles et logique métier.</li>
      <li><strong>MySQL 8.0 :</strong> stockage des utilisateurs, logements, annonces, favoris et demandes.</li>
    </ul>
  </div>
  <div class="card">
    <span class="tag">Frontend & interface</span>
    <h3>Expérience utilisateur</h3>
    <ul>
      <li><strong>Tailwind CSS v4 :</strong> styles, responsive design et design tokens.</li>
      <li><strong>Preline UI :</strong> composants d'interface réutilisables.</li>
      <li><strong>Alpine.js :</strong> interactions légères côté navigateur.</li>
    </ul>
  </div>
</div>
<div class="card" style="margin-top:16px">
  <span class="tag">Sécurité, API & qualité</span>
  <div class="grid3">
    <div><h3>Sécurité native Laravel</h3><p class="small">Validation des données, authentification, autorisations et protection CSRF.</p></div>
    <div><h3>Laravel Sanctum</h3><p class="small">Sécurisation de l'accès aux routes API et gestion de l'authentification par jetons si nécessaire.</p></div>
    <div><h3>PHPUnit</h3><p class="small">Tests automatisés des fonctionnalités et des règles métier.</p></div>
  </div>
</div>


---

<div class="eyebrow">08 · Conclusion</div>

# Bilan du Sprint 0

<div class="grid2">
  <div class="card">
    <h3>Éléments préparés</h3>
    <ul>
      <li>Note de cadrage et vision produit.</li>
      <li>Première carte d'empathie et personas.</li>
      <li>Product Backlog initial et planification du Sprint 0.</li>
      <li>User Flow de la page d'accueil.</li>
      <li>UI Kit et prototype SPA avec plusieurs espaces.</li>
    </ul>
  </div>
  <div class="card">
    <h3>Prochaines étapes</h3>
    <ul>
      <li>Réaliser davantage d'entretiens étudiants.</li>
      <li>Interroger des propriétaires et agences.</li>
      <li>Valider les priorités du MVP.</li>
      <li>Tester le prototype avec des utilisateurs.</li>
      <li>démarrer le premier sprint de développement.</li>
    </ul>
  </div>
</div>

<div class="rule"></div>

# Merci pour votre attention !
