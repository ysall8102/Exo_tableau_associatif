<?php

$personnes = [
    [
        "nom" => "Ali",
        "age" => 25
    ],
    [
        "nom" => "Fatou",
        "age" => 22
    ],
    [
        "nom" => "Moussa",
        "age" => 30
    ]
];

foreach ($personnes as $personne) {
    echo $personne["nom"] . "<br>";
}

$plusAgee = $personnes[0];

foreach ($personnes as $personne) {
    if ($personne["age"] > $plusAgee["age"]) {
        $plusAgee = $personne;
    }
}

echo "Personne la plus âgée : " . $plusAgee["nom"] . "<br>";

echo "Nombre de personnes : " . count($personnes);

?>