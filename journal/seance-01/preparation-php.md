# Préparation de la séance 2 : installation de PHP

|                                                       |                                                          |
| ----------------------------------------------------- | -------------------------------------------------------- |
| **Numéro ETU**                                 | 2468                                                     |
| **Système** (Windows, macOS, Linux et version) | Manjaro Linux                                            |
| **Méthode d'installation**                     | Package manager pacman:`sudo pacman -S php php-sqlite` |
| **Durée de l'installation**                    | 15min                                                    |

## Résultats des tests

**Test 1, `php -v` :**

```bash
(base) [sandratra@sandratra m1-skill-harmonization]$ php -v
PHP 8.5.13 (cli) (built: Nov 19 2026 14:21:43) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.5.13, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.13, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```bash
(base) [sandratra@sandratra m1-skill-harmonization]$ php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```bash
(base) [sandratra@sandratra test-php]$ php test.php
PHP 8.5.13 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
| ---------------------- | -------------- | ------------------- |
|                        |                |                     |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :
