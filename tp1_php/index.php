<?php
declare(strict_types=1);

$prenom = "Nathan";
$date = date('d/m/Y');
$langages = ['Python','C++','Java'];



?>

<!DOCTYPE html>

<html lang="fr">
    <head><meta charset="utf-8"><title>Index</title></head>

<body>

    <h1>Bonjour <?= $prenom ?> ! </h1>

    <p>Aujourd'hui c'est le <?= $date ?>.<br/>
    Vos langages préférés sont:<br/>
    <ul>
    <?php foreach ($langages as $index => $langage) {
        echo "<li>".$langage."</li>";
    }
    ?>
    </ul>
    </p>


</body>

</html>