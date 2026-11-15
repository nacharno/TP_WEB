<?php
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

$prenom = 'Ada';

$annee = (int) date('Y');

$nom = 'Ada';
$age = 36;
$taille = 1.68;
$actif = true;
$rien = null;

echo "Bonjour $nom, vous avez $age ans.\n";
echo 'Bonjour $nom';
var_dump($age, $taille, $actif);

$langages = ['PHP', 'JavaScript', 'Python'];
$etudiant = ['nom' => 'Ada', 'note' => 17.5];
$langages[] = 'Rust';
echo $etudiant['nom'];

foreach ($langages as $index => $langage) {
    echo "$index : $langage\n";
}

foreach ($etudiant as $cle => $valeur) {
    echo "$cle = $valeur\n";
}

$notes = [12, 15, 9, 18];
echo count($notes);
echo "\n";
echo array_sum($notes) / count($notes);
echo implode(', ', $notes);
var_dump(in_array(15, $notes, true));
$doubles = array_map(fn(int $n): int => $n * 2, $notes);
echo implode(' ', $doubles);

function moyenne(array $notes): float
{
if ($notes === []) {
    return 0.0;
}
return array_sum($notes) / count($notes);
}
echo "\n";
echo moyenne($doubles);

?>

<!DOCTYPE html>

<html lang="fr">
    <head><meta charset="utf-8"><title>Bonjour PHP</title></head>

<body>

    <h1>Bonjour <?= $prenom ?> ! </h1>

    <p>Nous sommes en <?= $annee ?>.</p>

</body>

</html>