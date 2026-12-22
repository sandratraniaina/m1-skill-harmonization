# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                                      |                                                           |
| ------------------------------------ | --------------------------------------------------------- |
| **Numéro ETU**                | 2468                                                      |
| **Nom et prénom**             | RAFANOMEZANTSOA Sandratriniaina                           |
| **Date**                       | 22/12/2026                                                |
| **Durée réelle**             |                                                           |
| **Dépôt public**             | https://github.com/sandratraniaina/m1-skill-harmonization |
| **Chemin de ce journal**       | `journal/seance-02/journal-seance-02.md`                |
| **Dernier commit**             |                                                           |
| **Système et version de PHP** | Manjaro Linux - PHP 8.5.13                                |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO         | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS             | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                    | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------------------------------------------------------------------------------------------ | ----------------------- | ----------------- |
| 15:30 | 1      | Completion des trous, test base de données                                                            |                         |                   |
| 15:43 | 2      | Dynamisation du listes des équipements, ajout badges par rapport à la statut                         |                         |                   |
| 16:05 | 3      | Dynamisation liste équipement, présélection, validation serveur, gestion des données, redirection. |                         |                   |
|       | 4      |                                                                                                        |                         |                   |
|       | 5      |                                                                                                        |                         |                   |
|       | 6      |                                                                                                        |                         |                   |
|       | 7      |                                                                                                        |                         |                   |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Pour la première lancement, il crée le fichier de base, les tables et insère les données or que pendand la deuxième lancement, il supprime les tables éxistantes, les recrée et reinsère les données; tout les données ajoutées seront donc supprimées.
> `PDO::ERRMODE_EXCEPTION` fait en sorte que PDO lève une vraie `exception` si une requête SQL échoue au lieu de ne rien faire.
>
> Le fichier `.sqlite` n'est pas versionné car il est listé dans `.gitignore` et c'est une base de donnée générée à l'éxecution donc on veut juste garder `schema.sql` et `init.php`.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :  **``<?= ... ?>``** est une form courte de ``<?php echo ... ?>`` mais la différence est que `` `<?= ... ?> `` est notamment utilisé sur du code HTML pour écrire du code plus courte et plus lisible tandis que `<?php echo ... ?>` est utilisé partout dans du code php.
>
> `(int)` devant `$eq['id']` car on veut s'assurer d'affier un nombre entier dans l'URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : La page se charge normalement après (F5).
>
> Sans redirection, après (F5), on retourne sur le formulaire avec une erreur disant que l'équipement est déjà `Prêté`

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :`55 Lignes` éttaient identiques entre mes pages avant factorisation.
>
> `include` emmet seulement un warning si le fichier demandé n'est pas trouvable tandis que `require` afficher une érreur et stope l'execution du code.
>
> Ce qui est fragile dans le partage de variables entre fichiers, c'est le risque de casser la page si on oublie d'initialiser les variable, le desordre d'inclusion ou même le rennomage des variables.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test                                                                                    | Résultat observé                                                                | Conforme au cahier des charges ? |
| --------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- | -------------------------------- |
| Formulaire vide                                                                         | Les erreurs concernant chaque champs sont affichées                              | Oui                              |
| E-mail invalide                                                                         | Une erreur affichant que l'email n'est pas valide                                 | Oui                              |
| Retour antérieur à la sortie                                                          | Affiche la liste des équipements et le status change                             | Oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                       | L'état change                                                                    | Oui                              |
| Actualisation (F5) après enregistrement                                                | Si pas de redirection, érreur disant que l'équipement n'est pas dispo (Prêté) | Oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Érreur disant que l'équipement n'est pas dispo (Prêté)                        | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT id, reference, designation, etat FROM equipements WHERE designation LIKE '%".$q."%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) :

  - Valeur saisie: Cam
  - Résultat: Caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :

  - Requête obtenue: `SELECT id, reference, designation, etat FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat affiché: Tout les équipement existant
  - Explication: Car on a concatené la recherche directement dans la requête alors `' OR '1'='1` n'est plus considérer comme texte mais fait partie de la requête SQL ce qui resulte toujours `true` sur la condition `WHERE` du coup retourn tous les lignes dans la table `equipements`.
- **Correction appliquée** (copiez la ligne de code) :

  ```php
  $q = trim((string) ($_GET['q'] ?? ''));
  $stmt = $pdo->prepare(
      'SELECT id, reference, designation, etat FROM equipements WHERE designation LIKE ? ORDER BY reference'
  );
  $stmt->execute(['%' . $q . '%']);
  $equipements = $stmt->fetchAll();
  ```
- **Résultat après correction** : Maintenant que `' OR '1'='1` est consideré comme texte dans la requête, les resultats retourné sont normal.

### Expérience B : faille XSS

- **Ligne de code sans échappement:**

```php
<?= $pret['emprunteur'] ?>
```

- **Valeur enregistrée** :

```html
<script>alert('XSS')</script>
```

- **Comportement observé dans la page** : Le nom n'est pas affiché mais par contre, on reçoit une alerte avec le texte `XSS`
- **Explication** : Le script est executé car il est interpreté en tant que script pas en tant que texte
- **Correction appliquée et résultat** :

```php
<?= e($pret['emprunteur']) ?>
```

Maintenant, le ``<script>`alert('XSS')`</script>`` est affiché directement dans la page, pas executé en tant que script.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : Logique POST et transactions PDO
- **Prompt envoyé** : Demande de mise en place de `formulaire.php`
- **Réponse retenue** (résumé) : Validation côté serveur (`trim`, `filter_var`, `DateTimeImmutable`, vérification de l'état en base), insertion + mise à jour `Prêté` dans une transaction PDO, et redirection `303 See Other` (PRG)
- **Réponse rejetée ou modifiée**, avec la raison : Alignement sur mon schéma (`date_retour_prevue` et `$_GET['equipement']`), filtrage du `<select>` sur `etat == 'Disponible'`, redirection vers `liste.php` (adaptée à l'étape en cours), ajout temporaire de `$e` dans le message d'erreur pour le debug local, et HTML/layout conservé dans le fichier (à refactoriser dans `inc/header.php` et `inc/footer.php` avant le rendu final)
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :Relecture du code et tests dans le navigateur (champs vides/invalides, création d'un prêt, `F5` , tentative de contournement d'état)
- **Apprentissage** (une phrase, avec vos mots) :Valider côté serveur, encapsuler l'écriture et le changement d'état dans une transaction PDO,

### Échange n° 2

- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt** : Lecture du cahier des charges : `$_GET['id']`, historique des prêts, code HTTP 404, bouton « Emprunter » conditionnel
- **Prompt envoyé** : Demande de mise en place de `detail.php`
- **Réponse retenue** : Validation stricte de l'ID entier positif, requêtes préparées (`equipements` et `prets` triés du plus récent au plus ancien), renvoi `404` si invalide ou absent,
- **Réponse rejetée ou modifiée** : Refus de la première proposition qui mélangeait `header.php`/`footer.php` dans des sorties anticipées ; alignement du HTML sur la maquette demandée et correction du lien cassé `formulaire.phpindex.php?ref=VP-001`, affichage conditionnel du bouton « Emprunter »
- **Vérification effectuée** : Relecture de la séparation logique/affichage et tests prévus dans le navigateur
- **Apprentissage** : Isoler la validation, le statut HTTP et les requêtes en tête de script évite les inclusions répétées et garde le rendu HTML lisible^^.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | -------------- | ---------- | ----------------- |
|                        |                |            |                   |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Rejet des requête non `POST`, validation de l'id et de la date, execution de la transaction, pour vérifier l'équipement et le prêt ouvert, bloquer un retour antérieur à `date_sortie`, clôturer `date_retour_effective`, repasser l'état à `Disponible` et rediriger en `303` vers `detail.php.`
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :
  - L'état de retour est forcée à "Disponible"

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

* `GET`: Transmet les paramètres sur l'URL et utilisé pour la recherche
* `POST`: Envoie les données dans le corps de la requête et utilisé pour la création de prêts et le retour

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

En utilisant requête préparée, les valeur fournies sont traitée comme texte ou donnée ce qui assure que la requête ne peut être modifiée.	

**3. Rôle de `htmlspecialchars`, et faille évitée**

``htmlspecialchars`` encode les charactères spéciaux avant l'affichage afin qu'ils soient traités comme texte.

Cela évite la faille `XSS` stockés (exemple: nom emprunteur)

**4. Pourquoi rediriger après un POST réussi ?**

On redirige après un POST réussi afind d'éviter le doublement d'enregistrement.

**5. Différence entre `include` et `require`**

`include` emmet seulement un warning si le fichier demandé n'est pas trouvable tandis que `require` afficher une érreur et stope l'execution du code.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

* La logique métier, le controle HTTP aisni que les rendu HTML sont tous dans un même fichier.
* Il n'y a pas de séparation de logique.

---

## 9. Bilan

- **Une notion maintenant claire** : Faille XSS, Requête preparée, gestion des requêtes
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le footer et header (balise separées)
  2. L'inclusion de l'header et footer
  3. Pas de separation des logiques
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées                   | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS             | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [X] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
