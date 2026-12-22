# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003163 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Professionnel (10.0.26200) |
| **Méthode d'installation** | PHP déjà présent avec XAMPP (`C:\xampp\php`) |
| **Durée de l'installation** | |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.2.12 (cli) (built: Oct 24 2023 21:15:15) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.2.12, Copyright (c) Zend Technologies
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.2.12 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui (port 8765)

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucun message ; `sqlite3` absent du premier test 2 | Extension non activée dans le `php.ini` de XAMPP | `;` retiré devant `extension=sqlite3`, puis test 2 relancé |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée : envoi du guide à Claude Code ; il m'a guide dans les etapes et rectifié surtout le format .md .
