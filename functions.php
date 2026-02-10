<?php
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

function demander_un_creneau ($phrase = 'Veuillez un créneau : ') {
    echo "$phrase\n";
    while (true) {
        $ouverture = (int) readline("Heure d'ouverture : ");
        if ($ouverture >= 0 && $ouverture <= 23 ){
            break;
        }
    } 
    while (true) {
        
    $fermeture = (int) readline("Heure de fermeture : ");
        if ($fermeture >= 0 && $fermeture <= 23 && $fermeture > $ouverture) {
            break;
        }
    }
    return [$ouverture, $fermeture];
}

function demander_un_creneaux ($phrase = "Entrez vos créneaux : ") {
    
}