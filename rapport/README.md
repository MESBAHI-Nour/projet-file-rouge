# Rapport de projet

Ce dossier contient le rapport de la **Plateforme de Logement Étudiant**, organisée en chapitres Markdown indépendants dans `chapitres/`.

## Compilation

Depuis ce dossier, exécuter :

```bash
npm run build
```

La commande lance `concat-chapitres.js` et produit `rapport.md`. Les chapitres sont détectés automatiquement et triés selon le numéro de leur nom. Le script génère également la table des matières à l'emplacement du marqueur `<!-- SOMMAIRE -->` dans le chapitre correspondant.

La compilation peut aussi être lancée directement :

```bash
node concat-chapitres.js --title "Rapport de Projet : Plateforme de Logement Étudiant"
```

Options disponibles : `--chapters <dossier>`, `--output <fichier>`, `--title <texte>` et `--marp`.

## Rédaction

- Modifier les fichiers de `chapitres/`, pas le rapport consolidé.
- Commencer chaque chapitre par un titre Markdown de niveau 1.
- Conserver le marqueur du sommaire ; son contenu est généré automatiquement.
- Distinguer les résultats observés des hypothèses, propositions et travaux restant à valider.
- Après toute modification, relancer la compilation pour mettre à jour `rapport.md`.
