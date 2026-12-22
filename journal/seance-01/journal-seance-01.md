# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003163 |
| **Nom et prénom** | RAMAHERY JAONA Fitiavana |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1 heure |
| **Dépôt public** | https://github.com/Simply77Chef/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 21h29 22/12/2026 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Création de `liste.html` avec une structure HTML sémantique et un tableau contenant 4 équipements | Organisation des différentes balises | Consultation de la documentation HTML |
| | 2 | Création de `formulaire.html` avec des labels et la validation native | Association des labels aux champs | Utilisation de `for` et `id` |
| | 3 | Intégration de Bootstrap 5.3.3 et personnalisation du style | Compréhension de la priorité des styles CSS | Chargement de `style.css` après Bootstrap |
| | 4 | Tests responsive à 360, 768 et 1280 px | Bouton « Voir » coupé à 360 px | Utilisation des classes `table-sm` et `small` |
| | 5 | Création de `detail.html` avec les liens « Voir » et « Emprunter » | Organisation des éléments | Utilisation des classes Bootstrap |
| | 6 | Réalisation du défi B selon la charte ITU | Personnalisation des boutons Bootstrap | Modification des variables CSS `--bs-btn-*` |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` dit au téléphone d'afficher la page à la largeur de son écran, au lieu de la montrer en tout petit comme sur un ordinateur. `thead` et `tbody` servent à séparer les titres des colonnes des données : le tableau est plus clair à lire et plus facile à styler.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à repérer un élément dans la page, par exemple pour le relier à son label. `name` est le nom sous lequel la valeur du champ part vers le serveur. C'est donc `name` que PHP utilisera.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : en dessous de 768 px, le menu se replie. C'est la classe `navbar-expand-md` qui fixe ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : structure HTML
- **Essai seul avant le prompt** (durée, résultat) : j'ai d'abord monté la page et le tableau des équipements.
- **Prompt envoyé** : « Quelle est la différence entre les balises `thead` et `tbody` et pourquoi faut-il les utiliser ? »
- **Réponse retenue** (résumé) : à quoi sert chaque balise et pourquoi le tableau est mieux structuré avec.
- **Réponse rejetée ou modifiée**, avec la raison : aucune.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : j'ai appliqué les explications dans mon `liste.html`.
- **Apprentissage** (une phrase, avec vos mots) : les balises sémantiques ne sont pas là pour décorer, elles disent ce que contient chaque partie.

### Échange n° 2

- **Partie / niveau** : formulaire HTML
- **Essai seul avant le prompt** : j'ai écrit les champs du formulaire et leurs labels.
- **Prompt envoyé** : « Comment associer correctement un label à un input en HTML et à quoi servent les attributs `for`, `id` et `name` ? »
- **Réponse retenue** : comment `for`, `id` et `name` fonctionnent ensemble.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : en cliquant sur chaque label, le curseur va bien dans le bon champ.
- **Apprentissage** : je comprends mieux comment un formulaire est construit.

### Échange n° 3

- **Partie / niveau** : CSS et Bootstrap
- **Essai seul avant le prompt** : j'ai ajouté Bootstrap et commencé mon fichier `style.css`.
- **Prompt envoyé** : « Comment modifier les couleurs des boutons Bootstrap avec les variables CSS sans modifier directement le fichier Bootstrap ? »
- **Réponse retenue** : redéfinir les variables `--bs-btn-*` dans mon propre CSS.
- **Réponse rejetée ou modifiée** : j'ai remplacé les couleurs proposées par celles de la charte ITU.
- **Vérification effectuée** : j'ai regardé le rendu des boutons dans le navigateur.
- **Apprentissage** : on peut changer l'apparence d'un composant Bootstrap sans toucher à son fichier.

### Échange n° 4

- **Partie / niveau** : responsive design
- **Essai seul avant le prompt** : j'ai essayé la page sur plusieurs largeurs d'écran.
- **Prompt envoyé** : « Mon tableau Bootstrap dépasse de l'écran à 360 px. Comment corriger uniquement cette partie du code ? »
- **Réponse retenue** : ajouter `table-sm` et `small` pour que le tableau prenne moins de place.
- **Réponse rejetée ou modifiée** : j'ai écarté les propositions qui obligeaient à refaire une bonne partie du tableau.
- **Vérification effectuée** : nouveau test à 360, 768 et 1280 px.
- **Apprentissage** : il vaut mieux tester sur plusieurs tailles d'écran au fur et à mesure, pas seulement à la fin.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Bouton « Voir » coupé à 360 px | Tableau plus large que l'écran | Utilisation de `table-sm` et `small` | Tester dès la création du tableau |
| Couleur des boutons inchangée | Modification insuffisante de `--bs-primary` | Redéfinition des variables `--bs-btn-*` | Vérifier les variables propres aux composants |
| Mauvaise association des labels | Différence entre les attributs `for` et `id` | Utilisation de valeurs identiques | Vérifier les identifiants des champs |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, charte ITU
- **Démarche suivie** : j'ai cherché les couleurs de la charte ITU, puis je les ai appliquées dans `style.css`. L'IA m'a aidé à comprendre les variables CSS.
- **Résultat** (captures dans `journal/seance-01/captures/`) : boutons et liens en bleu `#222E76`, pastille « Disponible » en vert `#76B729`.
- **Limites constatées** : il faut redéfinir chaque type de bouton un par un.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` : le haut de la page ou d'une section.
> `nav` : les liens de navigation.
> `main` : le contenu principal de la page.
> `footer` : le bas de la page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour que le champ sache quel texte le décrit. C'est utile pour l'accessibilité, et en cliquant sur le label on arrive directement dans le champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, la colonne prend toute la largeur. À 900 px, elle en prend la moitié (6 colonnes sur 12).

**4. Différence entre `container` et `container-fluid`**

> `container` a une largeur maximale qui change selon la taille de l'écran. `container-fluid` prend toujours toute la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> À spécificité égale, c'est le dernier style chargé qui gagne. On met donc `style.css` après Bootstrap.

**6. Intérêt et coût d'un framework CSS**

> Un framework fait gagner du temps : les composants sont prêts et la page s'adapte aux écrans. En échange, il faut l'apprendre, et on embarque du code qu'on n'utilise pas.

---

## 7. Bilan

- **Une notion maintenant claire** : comment structurer une page HTML et relier un label à son champ.
- **Une notion encore floue** : la priorité des styles CSS et la personnalisation de Bootstrap.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : la redéfinition des variables `--bs-btn-*` dans `style.css`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 20 %, surtout pour comprendre et corriger quelques bouts de code.
- **Question à poser en début de séance 2** : comment m'y retrouver dans la priorité des sélecteurs CSS quand je veux modifier un composant Bootstrap ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
