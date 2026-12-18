<?php

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');

// À vous de jouer : le jeu se construit ici.
$nb_allumettes;

for($nb_allumettes = 1; $nb_allumettes < 22; $nb_allumettes++) {
    echo $nb_allumettes . " ";
}

//demander au joueur le nombre d'alumette qu'il souhaite enlever
function demander_joueur($nb_allumettes) {
    echo "il y à $nb_allumettes allumettes";

    $choix = 0;

    while($choix < 1 || $choix > 3 || $choix > $nb_allumettes) {

    }
}

function nombreAlumettes($nb_allumettes) {
    
    
    $allumettes = 0;

}


echo $page->render();
