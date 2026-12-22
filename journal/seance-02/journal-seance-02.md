# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003163 |
| **Nom et prénom** | RAMAHERY JAONA Fitiavana |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1 heure |
| **Dépôt public** | https://github.com/Simply77Chef/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 22h43 22/12/2026 |
| **Système et version de PHP** | Windows 11 Professionnel, PHP 8.2.12 (XAMPP) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | Mise en place | J'ai copié `seance-01/`, passé les pages en PHP et créé `data/` et `inc/` | Savoir où ranger chaque fichier | Mettre ce qui est commun à part des pages |
| | 1 | `schema.sql`, `inc/db.php` et `init.php` | Se connecter à SQLite avec PDO | La documentation de PDO |
| | 2 | `liste.php` lit les équipements dans la base | Afficher ce que la base renvoie | `fetchAll()` puis une boucle |
| | 3 | `formulaire.php` : vérification et enregistrement | Gérer les erreurs de saisie | Tout revérifier côté serveur |
| | 4 | `detail.php` avec l'historique et le bouton « Emprunter » | Un identifiant qui n'existe pas | Renvoyer une erreur 404 |
| | 5 | `inc/header.php` et `inc/footer.php` | Le même HTML dans chaque page | Un `require` |
| | 6 | Essais d'injection SQL et de XSS | Comprendre le danger des données saisies | Requêtes préparées et échappement |
| | 7 | Défi A avec `retour.php` | Mettre à jour le prêt et l'équipement ensemble | Une transaction |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : la première fois, la base est créée avec les quatre équipements. La seconde fois, les tables sont supprimées puis recréées : pas de doublons, mais les prêts ajoutés entre-temps sont perdus. `PDO::ERRMODE_EXCEPTION` fait lever une exception quand une requête échoue, au lieu de laisser l'erreur passer sans rien dire. Le `.sqlite` n'est pas versionné parce qu'on le recrée à tout moment avec `init.php` et `schema.sql`.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : c'est la même chose, `<?= ?>` est juste plus court. `(int)` garantit que ce qui est écrit dans le lien est bien un nombre entier.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : rien de plus n'est enregistré, F5 recharge seulement la page détail. Sans redirection, le navigateur proposerait de renvoyer le formulaire. Ici le second envoi serait refusé, puisque l'équipement n'est plus disponible.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 33 lignes étaient identiques dans les quatre pages, d'après le comptage indiqué dans le TP. Si le fichier manque, `include` affiche un avertissement et continue, alors que `require` arrête le script. Le point fragile : `header.php` compte sur `$titre` et `$page`, et rien n'oblige la page à les définir.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non dans les deux cas. La requête préparée protège la base contre l'injection SQL, l'échappement protège la page au moment de l'affichage. Il faut les deux, plus la vérification des champs.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Les cinq messages d'erreur s'affichent | Oui |
| E-mail invalide | Message sur l'e-mail, le nom reste rempli | Oui |
| Retour antérieur à la sortie | « Le retour prévu ne peut pas précéder la sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers la page détail, équipement passé à « Prêté » | Oui |
| Actualisation (F5) après enregistrement | Pas de deuxième prêt dans la base | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | « L'équipement choisi n'est pas disponible. » | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Cam` donne seulement CA-007.
- **Recherche `' OR '1'='1`** : la requête devient `... LIKE '%' OR '1'='1%' ORDER BY reference`. Les quatre équipements s'affichent, parce que ce que j'ai tapé est lu comme du SQL et que la condition est toujours vraie.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');`
- **Résultat après correction** : « Aucun équipement ». La saisie est traitée comme un simple texte.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert(1)</script>`
- **Comportement observé dans la page** : la balise est recopiée telle quelle dans le code de la page détail, donc le navigateur l'exécute.
- **Explication** : le nom saisi est affiché sans aucun traitement.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. La page contient `&lt;script&gt;` et le nom s'affiche comme du texte.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : mise en place du projet
- **Essai seul avant le prompt** (durée, résultat) : j'ai rangé les fichiers de la séance précédente.
- **Prompt envoyé** : « Quelle est la première étape pour passer mon projet HTML vers PHP et SQLite ? »
- **Réponse retenue** (résumé) : les étapes de mise en place et les commandes PowerShell.
- **Réponse rejetée ou modifiée**, avec la raison : j'ai adapté les chemins à mon projet.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : j'ai contrôlé l'arborescence dans le terminal.
- **Apprentissage** (une phrase, avec vos mots) : je vois mieux comment s'organise un projet PHP.

### Échange n° 2

- **Partie / niveau** : partie 1, SQLite et PDO
- **Essai seul avant le prompt** : j'ai commencé le schéma et les fichiers PHP.
- **Prompt envoyé** : « Comment connecter PHP à une base SQLite avec PDO et à quoi sert `PDO::ERRMODE_EXCEPTION` ? »
- **Réponse retenue** : comment se connecter et recevoir les erreurs sous forme d'exceptions.
- **Réponse rejetée ou modifiée** : j'ai mis le chemin de ma propre base.
- **Vérification effectuée** : j'ai lancé `php init.php` et regardé les équipements enregistrés.
- **Apprentissage** : PDO est le lien entre PHP et la base.

### Échange n° 3

- **Partie / niveau** : parties 2 et 3, lire et enregistrer les données
- **Essai seul avant le prompt** : j'ai fait la liste des équipements et le formulaire de prêt.
- **Prompt envoyé** : « Comment récupérer les données de SQLite avec PDO et vérifier les champs d'un formulaire PHP avant leur enregistrement ? »
- **Réponse retenue** : `fetchAll()`, les requêtes préparées et la vérification des champs.
- **Réponse rejetée ou modifiée** : j'ai adapté les exemples à mes champs.
- **Vérification effectuée** : essais du formulaire avec de bonnes et de mauvaises valeurs.
- **Apprentissage** : le serveur doit tout vérifier, même si le navigateur le fait déjà.

### Échange n° 4

- **Partie / niveau** : parties 4 et 5, page détail et inclusions
- **Essai seul avant le prompt** : j'ai créé la page détail et repéré ce qui se répétait.
- **Prompt envoyé** : « Quelle est la différence entre `include` et `require` et comment éviter de répéter le header et le footer dans chaque page ? »
- **Réponse retenue** : mettre l'en-tête et le pied de page dans des fichiers communs.
- **Réponse rejetée ou modifiée** : j'ai corrigé les chemins des fichiers inclus.
- **Vérification effectuée** : j'ai rouvert les différentes pages.
- **Apprentissage** : un changement dans l'en-tête ne se fait plus qu'à un endroit.

### Échange n° 5

- **Partie / niveau** : partie 6, sécurité
- **Essai seul avant le prompt** : j'ai lu l'énoncé et repéré les données venant des formulaires.
- **Prompt envoyé** : « Quelle est la différence entre une requête préparée et l'échappement HTML ? »
- **Réponse retenue** : le rôle de chacun.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : j'ai regardé comment les données s'affichent.
- **Apprentissage** : il faut se méfier de ce qu'on reçoit comme de ce qu'on affiche.

### Échange n° 6

- **Partie / niveau** : défi A, retour de prêt
- **Essai seul avant le prompt** : j'ai créé `retour.php` et noté ce qu'il devait faire.
- **Prompt envoyé** : « Comment fonctionne une transaction PDO lorsque plusieurs données doivent être mises à jour ensemble ? »
- **Réponse retenue** : `beginTransaction()`, `commit()` et `rollBack()`.
- **Réponse rejetée ou modifiée** : j'ai adapté les requêtes au retour d'un prêt.
- **Vérification effectuée** : j'ai contrôlé l'état du prêt et la disponibilité de l'équipement.
- **Apprentissage** : avec une transaction, tout passe ou rien ne change.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Erreur de connexion à SQLite | Mauvais chemin vers la base | Chemin corrigé dans `db.php` | Partir de `__DIR__` |
| Données non affichées | Résultat de la requête mal récupéré | Requête et `fetchAll()` revus | Tester la requête à part |
| Erreur à l'enregistrement | Champ obligatoire vide | Vérification ajoutée côté serveur | Contrôler avant d'insérer |
| Code HTML répété | En-tête et pied de page dans chaque page | Fichiers communs | Factoriser dès le début |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** : j'ai créé `retour.php`, qui met à jour le prêt et l'équipement dans une même transaction.
- **Résultat** (captures dans `journal/seance-02/captures/`) : la date de retour est enregistrée et l'équipement redevient disponible.
- **Limites constatées** : la date de retour est forcément celle du jour. Il manque encore la gestion des droits et la protection CSRF.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET passe les paramètres dans l'URL et sert à consulter, par exemple la fiche d'un équipement. POST envoie les données dans le corps de la requête et sert à modifier, par exemple enregistrer un prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Parce que le SQL et les données partent séparément : ce que tape l'utilisateur ne peut pas changer la requête.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Elle transforme des caractères comme `<` et `>` pour qu'ils s'affichent comme du texte. Ça évite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour qu'une actualisation de la page n'envoie pas le formulaire une deuxième fois.

**5. Différence entre `include` et `require`**

> Si le fichier manque, `include` prévient et continue, `require` arrête tout.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le SQL, la logique et le HTML sont mélangés dans le même fichier. Certaines opérations sont répétées d'une page à l'autre, ce qui complique les changements.

---

## 9. Bilan

- **Une notion maintenant claire** : se connecter à SQLite avec PDO et récupérer les données.
- **Une notion encore floue** : les transactions et la gestion des exceptions.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : le `rollBack()` dans `retour.php`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 20 %, surtout pour comprendre et corriger quelques bouts de code.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) : 1. SQL, vérifications et HTML dans la même page. 2. La lecture des équipements est répétée. 3. Les noms de fichiers sont écrits en dur dans les liens et les redirections.
- **Question à poser en début de séance 3** : comment mieux séparer la logique, les requêtes SQL et l'affichage ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
