# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003163 |
| **Nom et prénom** | RAMAHERY JAONA Fitiavana |
| **Date** | 23/12/2026 |
| **Durée réelle** | 1h30 |
| **Dépôt public** | https://github.com/Simply77Chef/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 23h20 22/12/2026 |
| **Système et version de PHP** | Windows 11 Professionnel, PHP 8.2.12 (XAMPP) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☑ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (ob_start) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

Les trois défauts repérés à la fin de la séance 2 :

1. Le SQL, les vérifications et le HTML étaient mélangés dans les mêmes fichiers.
2. Je relisais les équipements à plusieurs endroits avec presque le même code.
3. Les noms de fichiers étaient écrits en dur dans les liens et les redirections.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Création de `public/index.php`, `config.php` et `db.php` | Ne pas ouvrir la connexion plusieurs fois | Une variable `static` dans `connecter()` |
| | 2 | Table des routes et routeur | Faire la différence entre 404 et 405 | Vérifier le chemin, puis la méthode |
| | 3 | Actions, gabarits et fonction `vue()` | Mettre un gabarit dans la mise en page | `ob_start()` puis `ob_get_clean()` |
| | 4 | Test des neuf requêtes | Vérifier ce que répond le routeur | Comparer avec les résultats attendus |
| | 5 | Essai avec la base SQLite dans `public/` | Voir ce que ça entraîne | Remettre la base hors du dossier public |
| | 6 | Défi B : message de confirmation | L'afficher une seule fois | Le retirer de la session après lecture |

Partie 1.1, ce que j'observe : l'URI et le chemin changent avec l'adresse tapée, les paramètres n'apparaissent que s'il y en a dans l'URL, et la méthode reste GET.

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : sans `rtrim`, ce sont deux chemins différents. Avec `rtrim`, le `/` final disparaît et les deux mènent à la route `/equipements`. On met `public/` en racine pour que le navigateur ne puisse pas atteindre les fichiers internes du projet.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` découpe un tableau et passe chaque élément comme un argument. 404 veut dire que l'adresse n'existe pas, 405 qu'elle existe mais pas avec cette méthode. En convertissant dans le routeur, les actions reçoivent directement des entiers.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul, `public/index.php`. Avant, chaque page avait sa connexion à la base, son en-tête et son pied de page. Maintenant tout ça est écrit une fois, dans `index.php` et `layout.php`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : ils restent hors du dossier public. Le serveur ne doit exposer que ce dont le navigateur a besoin.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, accueil | Oui |
| `GET /equipements/` | 200, liste | Oui |
| `GET /equipements/3?q=x` | 200, fiche RP-003 | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable. » | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » | Oui |
| `POST /equipements` | 405 | Oui |
| `GET /prets/3/retour` | 405 | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 404, « Aucun prêt en cours » | Oui |
| `GET /index.php` | 404, « Page introuvable. » | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : 200, le fichier de 20 480 octets se télécharge, avec les adresses e-mail dedans.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois.
- **Explication du risque** : il suffit de connaître l'adresse du fichier pour récupérer toutes les données.
- **Règle d'architecture retenue** : dans `public/`, seulement le point d'entrée et les fichiers statiques nécessaires.

L'essai a été fait sur une copie du projet.

---

## 5. Journal IA

L'IA a écrit environ 50 % du code. Les échanges ci-dessous indiquent ce que j'en ai repris.

### Échange n° 1

- **Partie / niveau** : Partie 1, organisation du projet et connexion à SQLite.
- **Essai seul avant le prompt** (durée, résultat) : Lecture de l'énoncé et création de l'arborescence du projet. 10 min.
- **Prompt envoyé** : « Comment organiser les fichiers `index.php`, `config.php` et `db.php` pour centraliser le démarrage de mon application PHP ? »
- **Réponse retenue** (résumé) : L'IA a expliqué le rôle de chaque fichier et fourni le code de connexion avec une variable `static`, que j'ai repris.
- **Réponse rejetée ou modifiée**, avec la raison : Adaptation des chemins et des noms de fichiers à mon projet.
- **Vérification effectuée** (documentation, test, relecture du code) : Vérification de l'arborescence et du démarrage de l'application.
- **Apprentissage** (une phrase, avec vos mots) : Compréhension du fonctionnement d'un point d'entrée unique et de la réutilisation d'une connexion.

### Échange n° 2

- **Partie / niveau** : Partie 2, table des routes et routeur.
- **Essai seul avant le prompt** (durée, résultat) : Identification des routes nécessaires à l'application. 10 min.
- **Prompt envoyé** : « Comment utiliser une expression régulière pour reconnaître les routes contenant un identifiant et distinguer les erreurs 404 et 405 ? »
- **Réponse retenue** (résumé) : L'IA a fourni le code qui compare les chemins et les méthodes HTTP et récupère les paramètres, que j'ai repris.
- **Réponse rejetée ou modifiée**, avec la raison : Adaptation des expressions régulières aux routes de mon application.
- **Vérification effectuée** (documentation, test, relecture du code) : Test des différentes routes avec des méthodes et des identifiants différents.
- **Apprentissage** (une phrase, avec vos mots) : Compréhension du rôle du routeur dans le traitement des requêtes HTTP.

### Échange n° 3

- **Partie / niveau** : Partie 3, actions et gabarits.
- **Essai seul avant le prompt** (durée, résultat) : Séparation des fichiers contenant la logique et ceux contenant le HTML. 5 min.
- **Prompt envoyé** : « Comment utiliser `ob_start()` et `ob_get_clean()` dans une fonction `vue()` pour intégrer un gabarit dans un layout ? »
- **Réponse retenue** (résumé) : L'IA a expliqué la mise en tampon et fourni le code de la fonction `vue()`, que j'ai repris.
- **Réponse rejetée ou modifiée**, avec la raison : Adaptation de l'exemple aux chemins de mes gabarits.
- **Vérification effectuée** (documentation, test, relecture du code) : Vérification de l'affichage des pages avec un en-tête et un pied de page communs.
- **Apprentissage** (une phrase, avec vos mots) : Compréhension de la récupération du contenu HTML avant son insertion dans la mise en page.

### Échange n° 4

- **Partie / niveau** : Partie 5, exposition des fichiers.
- **Essai seul avant le prompt** (durée, résultat) : Observation du comportement du serveur avec la base dans le dossier public. 10 min.
- **Prompt envoyé** : « Pourquoi faut-il placer la base SQLite et les fichiers de configuration en dehors du dossier public ? »
- **Réponse retenue** (résumé) : Explication de la différence entre les fichiers accessibles depuis le navigateur et les fichiers internes du serveur.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune.
- **Vérification effectuée** (documentation, test, relecture du code) : Comparaison des réponses HTTP avant et après le déplacement de la base.
- **Apprentissage** (une phrase, avec vos mots) : Compréhension de l'importance de limiter les fichiers exposés par le serveur.

### Échange n° 5

- **Partie / niveau** : Défi B, message de confirmation.
- **Essai seul avant le prompt** (durée, résultat) : Recherche d'un moyen de conserver un message après une redirection. 5 min.
- **Prompt envoyé** : « Comment afficher un message de confirmation une seule fois après une redirection en PHP avec une session ? »
- **Réponse retenue** (résumé) : L'IA a expliqué le stockage temporaire du message dans `$_SESSION` et fourni le code, que j'ai repris.
- **Réponse rejetée ou modifiée**, avec la raison : Adaptation du code à la fonction `vue()`.
- **Vérification effectuée** (documentation, test, relecture du code) : Enregistrement d'un prêt et actualisation de la page de confirmation.
- **Apprentissage** (une phrase, avec vos mots) : Compréhension du principe des messages temporaires en session.

### Échange n° 6

- **Partie / niveau** : rédaction du journal.
- **Essai seul avant le prompt** (durée, résultat) : j'avais déjà un brouillon du journal. 5 min.
- **Prompt envoyé** : « corrige si ce document est non conforme au modele , corrige le format et surtout les tableaux et cases.
- **Réponse retenue** (résumé) : reformulation du journal et remise dans l'ordre du modèle.
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** (documentation, test, relecture du code) : 
- **Apprentissage** (une phrase, avec vos mots) :

---

## 6. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucune erreur PHP pendant les tests | — | — | — |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation.
- **Démarche suivie** : je range le message dans la session avant de rediriger, puis `vue()` le lit et le supprime.
- **Résultat** (captures dans `journal/seance-03/captures/`) : « Prêt enregistré » s'affiche une fois et disparaît quand on actualise.
- **Limites constatées** : un seul message à la fois, et la protection CSRF reste à faire.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout.**

> Le point d'entrée unique est un fichier qui reçoit les requêtes HTTP et dirige chacune d'elles vers le traitement correspondant. Il permet de centraliser les opérations communes et d'éviter certaines répétitions présentes dans les anciennes pages PHP.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le dossier `public/` contient uniquement les fichiers qui doivent être accessibles depuis le navigateur. Les autres fichiers, comme la configuration et la base de données, restent internes à l'application.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient le chemin demandé ainsi que les éventuels paramètres de l'URL. La fonction `parse_url()` avec la constante `PHP_URL_PATH` permet de récupérer uniquement le chemin.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> L'erreur 404 indique que la ressource demandée n'a pas été trouvée. L'erreur 405 indique que la méthode HTTP utilisée n'est pas autorisée pour la route demandée.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` démarre la mise en tampon de la sortie. `ob_get_clean()` récupère le contenu du tampon et le ferme. Cela permet d'insérer le contenu d'un gabarit dans une mise en page commune.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les actions sont encore des fonctions globales. Les requêtes SQL sont toujours dans les actions, ce qui mélange l'accès aux données et la logique métier.

---

## 9. Bilan

- **Une notion maintenant claire** : le fonctionnement d'un routeur et le rôle du point d'entrée unique.
- **Une notion encore floue** : la mise en tampon avec `ob_start()` et `ob_get_clean()`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `src/router.php`, ligne 18, l'appel `$action(...array_map('intval', $trouve));`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 50 % du code, plus des explications techniques et la reformulation de ce journal.
- **Trois limites de mon code actuel** (pour la séance 4) : 1. Les actions sont des fonctions globales. 2. Les requêtes SQL sont écrites directement dans les actions. 3. Le code n'est pas encore orienté objet.
- **Question à poser en début de séance 4** : comment ranger les actions et les requêtes SQL dans des classes pour mieux séparer les rôles ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (ob_start) | ☐ | ☑ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
