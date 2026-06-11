<?php

$etudiants = [
    ["nom" => "Ali", "note" => 12],
    ["nom" => "Fatou", "note" => 15],
    ["nom" => "Moussa", "note" => 8],
    ["nom" => "Awa", "note" => 18],
    ["nom" => "Omar", "note" => 10]
];

foreach ($etudiants as $etudiant) {
    echo $etudiant["nom"] . " : " . $etudiant["note"] . "<br>";
}

$somme = 0;

foreach ($etudiants as $etudiant) {
    $somme += $etudiant["note"];
}

$moyenne = $somme / count($etudiants);

echo "Moyenne : " . $moyenne . "<br>";

$meilleur = $etudiants[0];

foreach ($etudiants as $etudiant) {
    if ($etudiant["note"] > $meilleur["note"]) {
        $meilleur = $etudiant;
    }
}

echo "Meilleure note : " . $meilleur["nom"] . " (" . $meilleur["note"] . ")<br>";

echo "Étudiants admis : <br>";

foreach ($etudiants as $etudiant) {
    if ($etudiant["note"] >= 10) {
        echo $etudiant["nom"] . " : " . $etudiant["note"] . "<br>";
    }
}

?>