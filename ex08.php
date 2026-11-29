<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche étudiant</title>
</head>
<body>

<h1>Fiche étudiant</h1>

<?php
$nom = "Gou";
$prenom = "Abdo";
$filiere = "Informatique";
$annee = 2;
$age = 19;

echo "<ul>";
echo "<li>Nom : $nom</li>";
echo "<li>Prénom : $prenom</li>";
echo "<li>Filière : $filiere</li>";
echo "<li>Année : $annee</li>";
echo "</ul>";

echo "Je m'appelle $prenom $nom, j'ai $age ans, je suis en $annee" .
     "e année de la filière $filiere.";
?>

</body>
</html>           