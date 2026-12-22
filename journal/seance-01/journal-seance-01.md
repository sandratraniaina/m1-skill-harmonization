# Journal de la séance 1 : HTML, CSS et Bootstrap

|                                |                                            |
| ------------------------------ | ------------------------------------------ |
| **Numéro ETU**          | 2468                                       |
| **Nom et prénom**       | RAFANOMEZANTSOA Sandratriniaina            |
| **Date**                 | 21/12/2026                                 |
| **Durée réelle**       |                                            |
| **Dépôt public**       |                                            |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit**       |                                            |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML                      | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap                     | ☐ | ☒ | ☐ | ☐ |
| Tests responsive                     | ☐ | ☐ | ☐ | ☒ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                                                                     | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------- | ----------------- |
| 10:03 | 1      | Complétion des trous du fichier HTMl initiale, ajout de 3 autres équipement, validation du code HTML                                                 |                         |                   |
| 10:10 | 2      | Complétion des trous et des options d'équipement, test de validation de champs, test du focus de label                                                |                         |                   |
| 10:45 | 3      | Ajout de bootstrap dans les pages, amelioration du style de navigation, tableau et formulaire, mise en page des contenus                                |                         |                   |
| 11:15 | 4      | Capture de chaque breakpoint et rangement des images, correction du tableu sur mobile.                                                                  |                         |                   |
| 11:20 | 5      | Creation du page detail avec l'historique des prêts.                                                                                                   |                         |                   |
| 11:30 | 6      | Ajout du bouton, ajout d'attribut `data-bs-theme` sur le document, écriture du script de changement de theme en remplaçant la valeur de l'attribut. |                         |                   |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` sert á indiquer au navigateur mobile comment adapter la largeur du viewport à celle de l'appareil pour l'affichage de la page afin d'éviter la réduction du contenu que les navigateurs mobile affichent par défaut comme une page conçue pour un écran d'ordinateur.
>
> On sépare `thead` et `tbody` afin d'améliorer l'accessibilité et la lisibilité du DOM.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La différence entre `id` et `name` est que `id` est un identifiant unique dans tout le document HTML qui est utile au CSS, au JS et á l'attribut `for` du balise `label` tandis que `name` est un clé envoyée dans la requêtte HTTP lors de la soummission de formulaire. Dans ce cas, c'est `name`  qui servira à PHP car cela determine les clés du tableau `$_POST`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie à partir de `767px` et moins. C'est la classe `navbar-expand-md` qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, Niveau 2
- **Essai seul avant le prompt** (durée, résultat) : Lu le code Bootstrap et repéré des classes inconnues sans en maîtriser l'effet exact.
- **Prompt envoyé** : Demande de definition des classes inconnues comme `navbar-brand`, `bg-body-tertiary`, ...
- **Réponse retenue** (résumé) : Definition des classes inconnues
- **Réponse rejetée ou modifiée**, avec la raison : Aucune
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Lecture des documentations, tester dans devtools
- **Apprentissage** (une phrase, avec vos mots) : Utilisation et distinction des composants et classes Bootstrap.

---

## 4. Erreurs et corrections

| Symptôme ou message         | Cause trouvée                                    | Correction                                                                                                        | Comment l'éviter                                              |
| ---------------------------- | ------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------- |
| Le tableau déborde à 368px | Largeur du tableau supérieure au viewport mobile | `table-responsive` et `text-nowrap` sur les pastilles/actions (scroll interne si l'écran reste trop étroit) | Tester systématiquement à 360 px dans DevTools le responsive |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Ajout du bouton, ajout d'attribut `data-bs-theme` sur le document, écriture du script de changement de theme en remplaçant la valeur de l'attribut.
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                    | Bootstrap | Tailwind |
| ------------------------------------------- | --------- | -------- |
| Nombre de classes sur la page liste         |           |          |
| Lisibilité du HTML                         |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation                |           |          |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

* `header`: entête de la page
* `main`: contenu principal de la page
* `footer`: pied de la page
* `nav`: bloc de liens de navigations principaux

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

On associe `label` et champ avec `for` et `id` pour l'accessibilité et l'ergonomie.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

**4. Différence entre `container` et `container-fluid`**

La différence entre `container` et `container-fluid` est que la largeur est fixée au differents breakpoint avec `container` tandis que avec `container-fluid`, la largeur s'adapte au différent largeur par rapport à la taille du navigateur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

Le priorité depend de l'ordre de l'inclusion du style.css et bootrsapt dand le document. C'est à dire, il suit le règle de la cascade, ce qui est inclus dernier est appliqué.

**6. Intérêt et coût d'un framework CSS**

Les intérêts d'un framework CSS sont son gain de temps, le grille et la responsivité plus rapide.

Les coûts c'est que il y a des poids supplémentaire, on doit apprendre beaucoup de classe ainsi que la personnalisation devient plus difficile.

---

## 7. Bilan

- **Une notion maintenant claire** : Grille bootstrap
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML                      | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☒ |
| Grille Bootstrap                     | ☐ | ☐ | ☒ | ☐ |
| Tests responsive                     | ☐ | ☐ | ☐ | ☒ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [X] Tag `seance-01` créé et poussé
