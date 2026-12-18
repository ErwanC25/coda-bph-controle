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
$message = '';
$remaning = 21;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $take = filter_input(INPUT_POST, 'take', FILTER_VALIDATE_INT);
    $postRemaining = filter_input(INPUT_POST, 'postRemaining', FILTER_VALIDATE_INT);

    if($take === 0 || $take === false)
}   




$html = <<<HTML
    <h1>Le jeu des allumettes</h1>

HTML;

$page->addContent($html);  

echo $page->render();
