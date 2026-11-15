<?php
declare(strict_types=1);
require_once __DIR__ . '/modele.php';
require_once __DIR__ . '/fonctions.php';
$notes = [new Etudiant('Ada', 17.5), new Etudiant('Alan', 14.0), new Etudiant('Grace', 9.5),
new Etudiant('Linus', 12.0), new Etudiant('Margaret', 6.5), new Etudiant('Leo', 11.2)];
echo moyenne([]);
?>

<!DOCTYPE html>

<html lang="fr">
    <head><meta charset="utf-8"><link rel="stylesheet" href="styles.css"><title>Notes</title></head>

    <body>
        <table>
            <?php foreach ($notes as $index => $etudiant) {
            $classe = "";
            if (!estAdmis($etudiant->note)) :
                $classe .= " class='red'";
            endif;
            echo "<tr".$classe."><th>".$etudiant->nom."</th>";
            echo "<th>".$etudiant->note."</th>";
            echo "<th>".$etudiant->mention()->value."</th></tr>";
            }
            ?>
        </table>
        <p>
            La moyenne est: <?= round(moyenne($notes),2) ?><br/>
            La note minimale est: <?= minEtu($notes) ?><br/>
            La note maximale est: <?= maxEtu($notes) ?><br/>
            Meilleur étudiant: <?= meilleurEtudiant($notes) ?? "Personne" ?><br>

        </p>
        <?php 
        try { 
            $etudiant->note = 20; 
        } 
        catch (Error $e) 
            {echo htmlspecialchars($e->getMessage()); 
            } 
        ?>
    </body>
</html>
