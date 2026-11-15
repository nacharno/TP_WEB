<?php
declare(strict_types=1);
function h(string $texte): string
{
return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function champ(string $cle): string
{
$valeur = $_POST[$cle] ?? '';
return is_string($valeur) ? trim($valeur) : '';
}
$erreurs = [];
$message = null;
$nom
= '';
$email = '';
$age
= '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nom
= champ('nom');
$email = champ('email');
$age
= champ('age');
if ($nom === '') {
$erreurs['nom'] = 'Le nom est obligatoire.';
} elseif (mb_strlen($nom) > 50) {
$erreurs['nom'] = 'Le nom ne doit pas dépasser 50 caractères.';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
$erreurs['email'] = 'Adresse e-mail invalide.';
}
$ageValide = filter_var($age, FILTER_VALIDATE_INT, [
'options' => ['min_range' => 16, 'max_range' => 99],
]);
if ($ageValide === false) {
$erreurs['age'] = 'L\'âge doit être un entier entre 16 et 99.';
}if ($erreurs === []) {
// Données valides : on peut les traiter (la base de données viendra à la séance suivante).
$message = 'Merci ' . $nom . ' !';
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Inscription</title></head>
<body>
<?php if ($message !== null): ?>
<p><?= h($message) ?></p>
<?php endif; ?>
<form method="post" action="inscription.php" novalidate>
<p>
<label>Nom <input type="text" name="nom" value="<?= h($nom) ?>"></label>
<?php if (isset($erreurs['nom'])): ?>
<span style="color:#b00"><?= h($erreurs['nom']) ?></span>
<?php endif; ?>
</p>
<!-- idem pour email et age -->
<button type="submit">S'inscrire</button>
</form>
</body>
</html>