<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');

// À vous de jouer : le jeu se construit ici.
$nb_allumettes;

for($nb_allumettes = 1; $nb_allumettes < 22; $nb_allumettes++) {
    $nb_allumettes;
}

//demander au joueur le nombre d'alumette qu'il souhaite enlever

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $choix = filter_input(INPUT_POST, 'choix', FILTER_VALIDATE_INT);
    $postRemaining = filter_input(INPUT_POST, 'postRemaining', FILTER_VALIDATE_INT);

    if($choix === null || $choix === false || $choix < 1 || $choix > 3 || $choix > $nb_allumettes) {
        echo "choix invalide";
    } 
    elseif ($postRemaining === null || $postRemaining === false) {
        echo "choix invalide";
    }
    else {
        $allumettes = $postRemaining - $choix;

        $message = "vous avez retire $allumettes nb allumettes";
    }

}   




$html = <<<HTML
    <h1>Le jeu des allumettes</h1>

HTML;

$page->addContent($html);  

echo $page->render();
