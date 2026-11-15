<?php
declare(strict_types=1);
require_once __DIR__ . '/fonctions.php';
session_start();
$messageNom = nomValide($_GET['nom'] ?? "");
$messageMail = mailValide($_GET['mail'] ?? "");
$messageAge = ageValide($_GET['age'] ?? "");
$messageFiliere = filiereValide($_GET['filiere'] ?? "");
$messageLangage = langageValide($_GET['langages'] ?? "");
$messageMessage = $_GET['message'] ?? "";
$messageReglement = "✅";
$messageInscription = "";
$reafficheFiliere = "";
if ($messageFiliere == "✅") {
    $reafficheFiliere = $_GET['filiere'];
}
$pythonChecked = FALSE;
$schemeChecked = FALSE;
$cChecked = FALSE;
$javaChecked = FALSE;
$rustChecked = FALSE;
if ($messageLangage == "✅") {
    $langages = $_GET['langages'];
    foreach ($langages as $lang) {
        $l = Langage::tryFrom($lang) ?? "";
        switch ($l) {
            case Langage::Python : $pythonChecked = TRUE; break;
            case Langage::C : $cChecked = TRUE; break;
            case Langage::Scheme : $schemeChecked = TRUE; break;
            case Langage::Java : $javaChecked = TRUE; break;
            case Langage::Rust : $rustChecked = TRUE; break;
            default: break;
        }
    }
}
if ($_SESSION["Inscrit"]) {
    $messageInscription = "Vous êtes déjà inscrit";
}
elseif (($messageAge === $messageFiliere) and ($messageNom === $messageAge) and ($messageFiliere === $messageLangage) and ($messageReglement === $messageLangage) and ($messageAge === "✅")) {
    $messageInscription = "Inscription réussie";
    $_SESSION["Inscrit"] = true;
    $_SESSION["Nom"] = echappe($_GET['nom']);
    $_SESSION["Mail"] = echappe($_GET['mail']);
    $_SESSION["Age"] = echappe($_GET['nom'] ?? "");
    $_SESSION["Filiere"] = $_GET['filiere'];
    $_SESSION["Langages"] = $_GET['langages'];
    $_SESSION["Message"] = echappe($_GET['message'] ?? "");
}

?>

<!DOCTYPE html>
<html lang="fr">
    <head><meta charset="utf-8"><link rel="stylesheet" href="styles.css"><title>Inscription Hackathon</title></head>
    <body>
        <form method="get" id="formulaire_instcription" >
            Nom:<input type="text" placeholder="Nom" name="nom" required value=<?= echappe($_GET['nom'] ?? "") ?> >
            <span class='red'><?= $messageNom ?></span>
            <br/>
            Mail:<input type="text" placeholder="Mail" name="mail" required value=<?= echappe($_GET['mail'] ?? "") ?> >
            <span class='red'><?= $messageMail ?></span>
            <br/>
            Age:<input type="number" name="age" value=<?= echappe($_GET['age'] ?? "") ?> >
            <span class='red'><?= $messageAge ?></span>
            <br/>
            Filière:<select name="filiere" >
                <option value="vide" <?= $reafficheFiliere === "" ? "selected" : "" ?>></option>
                <option value="INFO" <?= $reafficheFiliere === "INFO" ? "selected" : "" ?>>Info</option>
                <option value="MATH" <?= $reafficheFiliere === "MATH" ? "selected" : "" ?>>Math</option>
                <option value="PHYS" <?= $reafficheFiliere === "PHYS" ? "selected" : "" ?>>Phys</option>
                <option value="AUTRE" <?= $reafficheFiliere === "AUTRE" ? "selected" : "" ?>>Autre</option>
            </select>
            <span class='red'><?= $messageFiliere ?></span>
            <br/>
            Langages maîtrisés:
            <input id="lang1" type="checkbox" name="langages[]" value="Python" <?= $pythonChecked ? "checked" : ""?> >
            <label for="lang1">Python</label>
            <input id="lang2" type="checkbox" name="langages[]" value="C++" <?= $cChecked ? "checked" : ""?> >
            <label for="lang2">C++</label>
            <input id="lang3" type="checkbox" name="langages[]" value="Scheme" <?= $schemeChecked ? "checked" : ""?> >
            <label for="lang3">Scheme</label>
            <input id="lang4" type="checkbox" name="langages[]" value="Java" <?= $javaChecked ? "checked" : ""?> >
            <label for="lang4">Java</label>
            <input id="lang5" type="checkbox" name="langages[]" value="Rust" <?= $rustChecked ? "checked" : ""?> >
            <label for="lang5">Rust</label>
            <span class='red'><?= $messageLangage ?></span>
            <br/>
            Message:
            <textarea name="message" maxlength="300" placeholder="Message" ><?= echappe($messageMessage) ?></textarea>
            <br/>
            Reglement:
            <input id="regl" type="checkbox" name="reglement" value="Valide" required <?= $messageReglement==="✅" ? "checked" : ""?>>
            <label for="regl">Lu et approuvé</label>
            <?= $messageReglement ?>
            <br/>
            <input type="submit" value="S'inscrire" >
        </form>
        <br/>
        <?= $messageInscription ?>
    </body>
</html>