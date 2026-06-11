<?php

$livres = [
    [
        "titre" => "Le Petit Prince",
        "auteur" => "Antoine de Saint-Exupéry",
        "disponible" => true
    ],
    [
        "titre" => "L'Étranger",
        "auteur" => "Albert Camus",
        "disponible" => false
    ]
];

$choix = 0;

while ($choix != 5) {

    echo "\n MENU \n";
    echo "1. Afficher tous les livres\n";
    echo "2. Afficher les livres disponibles\n";
    echo "3. Compter les livres\n";
    echo "4. Ajouter un livre\n";
    echo "5. Quitter\n";

    $choix = readline("Votre choix : ");

    switch ($choix) {

        case 1:
            foreach ($livres as $livre) {
                echo $livre["titre"] . " - " . $livre["auteur"] . "\n";
            }
            break;

        case 2:
            foreach ($livres as $livre) {
                if ($livre["disponible"]) {
                    echo $livre["titre"] . " - " . $livre["auteur"] . "\n";
                }
            }
            break;

        case 3:
            echo "Nombre total de livres : " . count($livres) . "\n";
            break;

        case 4:
            $titre = readline("Titre : ");
            $auteur = readline("Auteur : ");

            $livres[] = [
                "titre" => $titre,
                "auteur" => $auteur,
                "disponible" => true
            ];

            echo "Livre ajouté.\n";
            break;

        case 5:
            echo "Au revoir !";
            break;

        default:
            echo "Choix invalide.\n";
    }
}
?>