# TP N°1 — Introduction à PHP

Ce dépôt contient les 8 exercices du **TP N°1** de Programmation Web 2 (`ex01.php` à `ex08.php`), ainsi que les réponses aux questions des exercices 1, 3 et 6.

## Liste des fichiers

- `ex01.php` — Langages côté serveur vs navigateur & rôle de `localhost`
- `ex02.php` — Premier programme PHP avec `<?php ... ?>` et `echo`
- `ex03.php` — Intégration de PHP dans une page HTML (`<h1>`)
- `ex04.php` — Affichage sur plusieurs lignes avec `echo` et `<br>`
- `ex05.php` — Variables (`$nom`, `$age`, `$ville`) et interpolation dans une chaîne
- `ex06.php` — Types de données avec `echo` et `var_dump()`
- `ex07.php` — Calcul arithmétique (`$prixUnitaire * $quantite`)
- `ex08.php` — Page HTML « Fiche étudiant » générée avec PHP (`<ul>` + présentation)

---

## Réponses aux questions

### Exercice 1

1. **Serveur ou navigateur ?**
   - **PHP** : exécuté **sur le serveur**.
   - **HTML** : interprété **dans le navigateur**.
   - **CSS** : interprété **dans le navigateur**.
   - **JavaScript** : interprété **dans le navigateur**.

2. **Pourquoi faut-il passer par `localhost` pour voir le résultat d'un script PHP ?**
   Parce que le navigateur ne sait pas exécuter du code PHP. Il faut passer par un serveur web local (Apache via XAMPP sur `localhost`) qui exécute le script PHP et renvoie le résultat en HTML au navigateur.

### Exercice 3

**Voit-on les instructions PHP dans le code source de la page dans le navigateur ?**
**Non.** Le code PHP est exécuté sur le serveur avant l'envoi de la page. Le navigateur ne reçoit que le code HTML généré (par exemple `Ce texte est généré par PHP.`), jamais les balises `<?php ... ?>`.

### Exercice 6

**Que remarque-t-on lorsqu'on affiche directement `$disponible` (`true`) avec `echo` ?**
- `echo true;` affiche **`1`** (et `echo false;` n'affiche **rien**, une chaîne vide).
- En revanche, `var_dump($disponible)` affiche clairement le type et la valeur : **`bool(true)`** (ou `bool(false)`).
