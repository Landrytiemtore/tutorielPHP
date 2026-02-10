<?php



// Exercie
/*
 while(true) {
    $mot = readline("Entrer un mot pour vérifier s'il est un palyndrome : ");
    if ($mot === "") {
        die("Fin du programme. \n");
    } else {
        $mot = strtolower($mot);
        $mot_reverse = strrev($mot);
        if ($mot === $mot_reverse) {
            echo "L'inverse de $mot est $mot_reverse donc c'est un palyndrome \n";
        } else {
            echo "Le mot $mot n'est pas un palyndrome \n";
        }
    }
 } 

 // EXERCICE 

 // Liste de gros mots à censurer
 $gros_mots = ['merde', 'con'];

 // Demander une phrase à l'utilisateur
 $phrase = readline("Entrez une phrase : ");

 // Parcourir la liste des gros mots
 foreach ($gros_mots as $gros_mot) {
    // Créer une chaîne de caractères composée d'étoiles de la même longueur que le gros mot
    $replace = str_repeat('*', strlen($gros_mot));
    // Remplacer le gros mot dans la phrase par les étoiles
    $phrase = str_replace($gros_mot, $replace, $phrase);
 }
// Afficher la phrase censurée
 echo $phrase; 

 // Corriger

$insultes = ['merde', 'con'];
$asterisques = [];



foreach ($insultes as $insulte) {
    // Calcule du nombre *
    $censure_len = (strlen($insulte) - 1);
    // On récupère la première lettre
    $lettre = substr($insulte, 0, 1);
    // Remplacement les lettres par des *
    $asterisques [] = $lettre . str_repeat('*', $censure_len);
}

// Récupère l'entrer du user
$phrase = readline("Entrez une phrase : ");
// Remplace les lettre par des *
$phrase = str_replace($insultes, $asterisques, $phrase);
// Afiiche des phrase censuré
echo $phrase;


function Bonjour($nom) {
    echo "Bonjour, $nom !\n";
}

Bonjour("Alice");

function addition($a, $b) {
    return $a + $b; // Cette ligne dit à la fonction de retourner la somme de $a et $b en sortie lorsque la fonction est appelée.
}

// Pour utiliser la fonction addition, vous pouvez faire :
$resultat = addition(5, 3); // Appelle la fonction addition avec les arguments 5 et 3, et stocke le résultat dans la variable $resultat
echo $resultat; // Affiche 8

function saluer($nom = null) {
        // La fonction prend un paramètre optionnel $nom, qui peut être null si aucun nom n'est fourni lors de l'appel de la fonction.
    if ($nom === null) {
        // Si aucun nom n'est fourni, on affiche un message générique
        echo "Bonjour, invité !\n";
    } else {
        // Si un nom est fourni, on l'utilise dans le message de salutation
        echo "Bonjour, $nom !\n";
    }
} */

// EXERCICE

function repondre_oui_non ($phrase = '-') {
    while (true) {
        $reponse = readline($phrase . " Oui(o)/non(n)?" . ' ');
        $reponse = strtolower($reponse);
        if ($reponse === 'o') {
            return true;
        } elseif ($reponse === 'n') {
            return false;
        } else {
            echo "Veuillez entrer 'o' pour oui ou 'n' pour non.\n";
        }
    }
}

repondre_oui_non();