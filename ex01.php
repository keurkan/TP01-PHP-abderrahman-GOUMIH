<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 — Serveur vs Navigateur</title>
</head>
<body>
    <h1>Exercice 1 — Serveur vs Navigateur</h1>

    <?php
    echo "<h2>Exécution des langages</h2>";
    echo "<ul>";
    echo "<li><strong>PHP</strong> : exécuté sur le <strong>serveur</strong></li>";
    echo "<li><strong>HTML</strong> : interprété dans le <strong>navigateur</strong></li>";
    echo "<li><strong>CSS</strong> : interprété dans le <strong>navigateur</strong></li>";
    echo "<li><strong>JavaScript</strong> : interprété dans le <strong>navigateur</strong></li>";
    echo "</ul>";

    echo "<h2>Pourquoi passer par localhost ?</h2>";
    echo "<p>Un fichier PHP doit être interprété par un serveur web (comme Apache dans XAMPP) avant d'être envoyé au navigateur sous forme de HTML. Si on ouvre directement le fichier sans passer par <code>localhost</code>, le navigateur ne peut pas exécuter le code PHP.</p>";
    ?>
</body>
</html>
