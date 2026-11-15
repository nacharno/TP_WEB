<?php
declare(strict_types=1);

enum Filiere : string {
    case INFO = "INFO";
    case MATH = "MATH";
    case PHYS = "PHYS";
    case AUTRE = "AUTRE";
}

enum Langage : string {
    case Python = "Python";
    case C = "C++";
    case Scheme = "Scheme";
    case Java = "Java";
    case Rust = "Rust";
}

function moyenne(array $notes): float
{
    if ($notes === []) {
        return 0.0;
    }
    $somme = 0;
    foreach ($notes as $etu) {
        $somme += $etu->note;
    }
    return $somme / count($notes);
}

function estAdmis(float $note, float $seuil = 10.0) : bool
{
    return $note >= $seuil;
}

function minEtu($notes) : float
{
    $result = $notes[0]->note;
    foreach ($notes as $etu) {
        if ($etu->note < $result) {
            $result = $etu->note;
        }   
    }   
    return $result;
}

function maxEtu($notes) : float
{
    $result = $notes[0]->note;
    foreach ($notes as $etu) {
        if ($etu->note > $result) {
            $result = $etu->note;
        }
    }
    return $result;
}

function meilleurEtudiant(array $notes) :?string
{
    if ($notes === []) {
        return null;
    }
    $noteMax = maxEtu($notes);
    foreach ($notes as $etu) {
        if ($etu->note === $noteMax) {
            return $etu->nom;
        }
    }
    return null;
}

function nomValide($nom) : string
{
    $len = strlen($nom);
    if ($nom === "") {
        return "Le nom est obligatoire";
    }
    if ($len <= 1) {
        return "Nom trop cours";
    }
    if ($len > 50) {
        return "Nom trop long";
    }
    return "✅";
}

function mailValide($mail) :string
{
    if (filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        return "✅";
    }
    if ($mail === "") {
        return "Le mail est obligatoire";
    }
    return "Email non valide";
}

function ageValide($age) :string
{
    if ($age === "") {
        return "✅";
    }
    if (($age >= 16) and ($age <= 99)) {
        return "✅";
    }
    return "L'age doit être entre 16 et 99";
}

function filiereValide($filiere) :string
{
    $h = Filiere::tryFrom($filiere) ?? "";
    if ($h !==  "") {
        return "✅";
    }
    return "La filière doit être parmi la liste";
}

function langageValide($langages) :string
{
    if (is_array($langages)) {
        foreach ($langages as $lang) {
            $h = Langage::tryFrom($lang) ?? "";
            if ($h ===  "") {
                return "Un langage non autorisé a été sélectionné";
            }
        }
        return "✅";
    }
    return "Sélectionnez au moins un langage";
}

function echappe($texte) :string {
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>