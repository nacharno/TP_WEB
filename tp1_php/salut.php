<?php
declare(strict_types=1);
$prenom = $_GET['prenom'] ?? "";
$message = "";
if ($prenom === "") {
    $message = "";
} else {
    $message = "Bonjour ".htmlspecialchars($prenom, ENT_QUOTES |
ENT_SUBSTITUTE, 'UTF-8')." !";
}

$nom = $_POST['nom'] ?? "";
$message2 = "";
if ($nom === "") {
    $message2 = "";
} else {
    $message2 = "Bonjour ".htmlspecialchars($nom, ENT_QUOTES |
ENT_SUBSTITUTE, 'UTF-8')." !";
}

?>

<!DOCTYPE html>

<html lang="fr">
    <head><meta charset="utf-8"><link rel="stylesheet" href="styles.css"><title>Salut</title></head>
    <body>
        <form method="get" id="formulaire_get" >
            <input type="text"  placeholder="Prénom" name="prenom" >
        </form>
        <p>
        <?= $message ?>
        </p>

        <form method="post" id="formulaire_post" >
            <input type="text"  placeholder="Nom" name="nom" >
        </form>
        <p>
        <?= $message2 ?>
        </p>
    </body>
</html>