Salut tout le monde !
<?php 
    // Variables
    # En php pour déclarer une variable, on utilise le signe dollar ($) suivi du nom de la variable.
    $nom = "Dupont";

    // Pour afficher une variable, on utilise la fonction echo
    echo $nom;

    // Il est possible de faire des opérations avec des variables
    $note1 = 15;
    $note2 = 18;

    echo ($note1 + $note2) / 2; // Moyenne des notes
    // Cette ligne fait d'abord l'addition de $note1 et $note2, puis divise le résultat par 2 pour obtenir la moyenne.

    // addition de texte 
    $nom = "Doe";
    $prenom = "John";

    #  echo $prenom + $nom; // Affiche affiche une erreur car l'addition n'est pas possible avec des chaînes de caractères.

    // En PHP, pour concaténer (c'est-à-dire joindre) des chaînes de caractères, on utilise le point (.)
    echo $prenom . " " . $nom; // Affiche "John Doe"

    // Différence entre les guillemets doubles et simples
    // Avec des guillemets doubles, les variables sont interprétées, ils reconnaissent les caractères spéciaux comme \n (nouvelle ligne) ou \t (tabulation)
    echo $nom . "\n" . $prenom; // Affiche Dupont, puis une nouvelle ligne, puis John 

    // Avec des guillemets simples, les variables et les caractères spéciaux ne sont pas interprétées, tout est pris littéralement
    echo '$nom \n $prenom'; // Affiche $nom \n $prenom

    // Pour inclure des guillemets dans une chaîne de caractères, on peut utiliser le caractère d'échappement \
    echo "Il a dit : \"Bonjour tout le monde !\""; // Affiche Il a dit : "Bonjour tout le monde !"


    // Php est un langage faiblement typé, ce qui signifie que vous n'avez pas besoin de déclarer le type de variable avant de l'utiliser. Les types de variables sont déterminés automatiquement en fonction de la valeur qui leur est assignée.
    // Types de variables
    $entier = 42; // entier
    $decimal = 3.14; // nombre à virgule flottante
    $chaine = "Bonjour"; // chaîne de caractères
    $booleen = true; // booléen (true ou false) 
    $vide = null; // valeur nulle

    // Vous pouvez vérifier le type d'une variable en utilisant la fonction gettype()
    echo "\nTypes de variables : \n";
    echo gettype($entier); // Affiche "integer"

    // Vous pouvez également convertir une variable d'un type à un autre en utilisant des fonctions de conversion comme intval(), floatval(), strval(), etc.
    echo "\nConversion de types : \n";
    $chaine_nombre = "123";
    $nombre = intval($chaine_nombre); // Convertit la chaîne en entier
    echo gettype($nombre); // Affiche "integer"


    // Constantes
    // En PHP, une constante est une valeur qui ne peut pas être modifiée une fois définie. Les constantes sont utiles pour stocker des valeurs qui doivent rester les mêmes tout au long de l'exécution du script.
    echo "\nConstantes : \n";
    define("PI", 3.14159); // Déclare une constante nommée PI avec la valeur 3.14159
    echo PI . "\n"; // Affiche 3.14159

    // Les constantes sont généralement définies en utilisant des lettres majuscules par convention.
    
    // exercice :
    echo "\nExercice : \n";
    $nom = "Martin";
    $prenom = "Alice";
    $note1 = 10;
    $note2 = 14;

    echo 'Bonjour' . ' ' . $prenom . ' ' . $nom . "\n";
    echo 'Vos notes sont' . ' ' . $note1 . ' ' . 'et' . ' ' . $note2 . ' ' .'ce qui donne une moyenne de ' . (($note1 + $note2) / 2) . "\n";


    // Les tableaux
    echo "\nLes tableaux : \n";

    // les tableaux sont des structures de données qui permettent de stocker plusieurs valeurs dans une seule variable.

    // Déclaration d'un tableau
    $notes = [10, 20];

    // Accès aux éléments d'un tableau se fait en utilisant des indices, qui commencent à 0.
    echo $notes[1]; // Affiche 20

    // Vous pouvez aussi créer des tableaux en utilisant la fonction array()
    $note = array(10, 20, 15);

    // Ajouter des éléments à un tableau
    $note[] = 18; // Ajoute 18 à la fin du tableau

    // NB : Les tableaux en PHP peuvent contenir des types de données mixtes, c'est-à-dire que vous pouvez avoir des entiers, des chaînes de caractères, des booléens, etc., dans le même tableau.
    $tableau_mixte = [10, "Bonjour", true, 3.14];

    // les tableaux peuvent egalement contenire des tableaux
    $eleve = [ 'Jhon', 'Doe', [15, 18, 20] ]; // Le troisième élément est un tableau de notes
    echo $eleve[2]; // affiche la liste des notes
    echo $eleve[2][1]; // affiche la deuxième note (18)

    // Cette façon de faire est un peu complexe ainsi php propose les tableaux associatifs qui utilise des clés pour accéder aux valeurs.
    $eleve_assoc = [
        'prenom' => 'Jhon',
        'nom' => 'Doe',
        'notes' => [15, 18, 20]
    ];

    echo $eleve_assoc['prenom']; // Affiche 'Jhon'  
    echo $eleve_assoc['notes'][1]; // Affiche 18

    // Il est possible de modifier les éléments d'un tableau en utilisant leur indice ou clé.
    $eleve_assoc['prenom'] = 'Jean'; // Modifie le prénom

    $eleve_assoc['notes'][3] = 16; // Ajoute une nouvelle note

    echo "\n" . $eleve_assoc['nom'] . ' ' . $eleve_assoc['prenom'] . ' ' . 'a pour notes' . ' ' . implode(', ', $eleve_assoc['notes']); // Affiche les notes séparées par des virgules

    // La fonction implode() est utilisée pour joindre les éléments d'un tableau en une seule chaîne de caractères, en utilisant une virgule et un espace comme séparateur.

    // On peut egalement utiliser la fontion print_r() pour afficher le contenu d'un tableau de manière lisible.
    echo "\nContenu du tableau eleve_assoc : \n";
    print_r($eleve_assoc['notes']); // Affiche le contenu du tableau des notes

    $eleve_assoc['notes'][] = 16; // Ajoute une nouvelle note
    echo "\nContenu du tableau eleve_assoc après ajout d'une note : \n";
    print_r($eleve_assoc['notes']); // Affiche le contenu du tableau des notes

    // Les tableaux inbriqués sont un peu plus complexes, mais ils permettent de structurer les données de manière hiérarchique.
    $classe = [
        [
            'prenom' => 'Alice',
            'nom' => 'Martin',
            'notes' => [12, 15, 14]
        ],
        [
            'prenom' => 'Bob',
            'nom' => 'Durand',
            'notes' => [10, 11, 13]
        ]
    ];

    echo "\nContenu du tableau classe : \n";
    echo $classe[1]['notes'][1]; // Affiche 11
    print_r($classe); // Affiche le contenu du tableau classe


// Les cconditions en php
echo "\nLes conditions : \n";

$note = 4;

if ($note >= 10) {
    echo "Bravo vous avez la moyenne !\n";
} else {
    echo "Dommage, vous n'avez pas la moyenne.\n";
}

// La fonction readline() permet de lire une entrée utilisateur depuis la console
$age = readline("Quel âge avez-vous ? ");
if ($age < 18) {
    echo "Vous êtes mineur.\n";
} elseif ($age >= 18 && $age < 65) {
    echo "Vous êtes majeur.\n";
} else {
    echo "Vous êtes senior.\n";
}

// La différence entre == et ===
// le == vérifie uniquement l'égalité de deux valeurs,
// le === vérifie non seulement légalité des valeurs, mais aussi si les valeurs sont de même types.

// Pour utliser le === il faut pas oublié de convertir les types de variables si nécessaire, sinon la comparaison peut échouer même si les valeurs sont égales.
$nombre = "10"; // chaîne de caractères
if ($nombre == 10) {
    echo "Les valeurs sont égales avec ==.\n"; // Ceci sera affiché
} else {
    echo "Les valeurs ne sont pas égales avec ==.\n";
}

if ($nombre === 10) {
    echo "Les valeurs et les types sont égaux avec ===.\n";
} else {
    echo "Les valeurs ou les types ne sont pas égaux avec ===.\n"; // Ceci sera affiché
}

$nombre = (int) $nombre; // Convertit la chaîne en entier
if ($nombre === 10) {
    echo "Les valeurs et les types sont égaux avec === après conversion.\n"; // Ceci sera affiché
} else {
    echo "Les valeurs ou les types ne sont pas égaux avec === après conversion.\n";
}

// Les opérateurs logiques
// && (et), || (ou), ! (non), < (inférieur à), > (supérieur à), <= (inférieur ou égal à), >= (supérieur ou égal à), != (différent de)

// Une autre façon d'écrire les conditions avec switch case
$action = readline("Entrez une action (1:attaquer, 2:defendre, 3:neutre) : ");

switch ($action) {
    case "1":
        echo "L'action attaquer a été choisie.\n";
        break;
    case "2":
        echo "L'action defendre a été choisie.\n";
        break;
    case "3":
        echo "L'action neutre a été choisie.\n";
        break;
    default:
        echo "Action non reconnue.\n";
}

// Les opérateurs logiques permettent de combiner plusieurs conditions dans une instruction if ou switch pour créer des logiques plus complexes.

// Les opérateurs logiques sont && (et), || (ou), ! (non), < (inférieur à), > (supérieur à), <= (inférieur ou égal à), >= (supérieur ou égal à), != (différent de)

// Vrai && Vrai = Vrai
// Vrai && Faux = Faux
// Faux && Vrai = Faux
// Faux && Faux = Faux

// Vrai || Vrai = Vrai
// Vrai || Faux = Vrai
// Faux || Vrai = Vrai
// Faux || Faux = Faux

// Demmande à l'utilisateur d'entrer une heure de la journée (entre 0 et 23) 
$heure = readline("Entrez une heure (0-23) : ");

$heure = (int) $heure; // Convertit l'entrée en entier

if ((9 <= $heure && $heure <=12) || (14 <= $heure && $heure <= 17)) {
        echo "Le magasin doit être ouvert.\n";
} else {
        echo "Le magasin doit être fermé.\n";
}


// Les boucles en php
echo "\nLes boucles : \n";

// En PHP on a trois types de boucles principales : la boucle for, la boucle while et la boucle foreach.

// La boucle while s'exécute tant qu'une condition est vraie. Elle est généralement utilisée lorsque le nombre d'itérations n'est pas connu à l'avance.
$valeur = null;

// Cette boucle while continue de s'exécuter tant que l'utilisateur entrera une valeure autre que 10
while ($valeur !== 10) {
    readline("Entrez la valeur 10 pour arrêter la boucle : ");
    $valeur = (int) $valeur; // Convertit l'entrée en entier
}
// Cette ligne si la condition de la boucle devient fausse
echo "Vous avez entré 10, la boucle est terminée.\n";

// Le mot clé break permet de sortir d'une boucle même si la condition n'est pas remplie.

// La boucle for est utilisée lorsque le nombre d'itérations est connu à l'avance. Elle se compose de trois parties : l'initialisation, la condition et l'incrémentation.

// Cette condition s'exécute tant que la valeur de $i n'atteint pas 10
for ($i = 0; $i < 10; $i++) {
    echo "Itération numéro : " . $i . "\n";
}

// le symbole $i++ est une abréviation pour $i = $i + 1, ce qui signifie que la valeur de $i est augmentée de 1 à chaque itération de la boucle.
// il possible d'utiliser $i-- pour décrémenter la valeur de $i de 1 à chaque itération.
// On peut aussi faire des incrémentations de plus de 1 en faisant $i = $i + 2 ou $i += 2 qui incrément la valeur de $i de 2 à chaque itérations

// La boucle foreach est spécialement conçue pour parcourir les éléments d'un tableau en php. Elle fait des itérations automatiquement sur chaque élément du tableau sans avoir besoin d'indices explicites.
$notes = [10, 15, 16];

for ($i = 0; $i < count($notes); $i++) {
    echo "Note numéro : " . $i . " = " . $notes[$i] . "\n";
}
// La fonction count() retourne le nombre d'éléments dans un tableau.

// On peut réécrire la boucle précédente en utilisant foreach
foreach ($notes as $index => $note) {
    echo "Note numéro : " . $index . " = " . $note . "\n";
}

// Il est possible d'utiliser foreach pour afficher la clé et la valeur d'un tableau associatif
$eleve = [
    'CM2' => 'Jean',
    '6ème' => 'Marie',
    'CM1' => 'Pierre',
];

foreach ($eleve as $classe => $nom) {
    echo "L'élève en " . $classe . " s'appelle " . $nom . "\n";
}

# EXERCICE 
/* ON demande à l'utilisateur d'entrer les horaires d'ouverture et de fermeture d'un magasin
 On demande ensuite à l'utilisateur d'entrer une heure de la journée et on lui dira si le magasin est ouvert ou fermé à cette heure.
 */

 $heure_ouverture = readline("Entrez l'heure d'ouverture de votre magasin :");
 $heure_fermeture = readline("Entrer l'heure de fermeture de votre magasin :");
 $heure_ouverture = (int) $heure_ouverture; // Convertion de l'entrée en entier
 $heure_fermeture = (int) $heure_fermeture; // Convertion de l'entrée en entier

 $heure_actuelle = readline("Entrez l'heure actuelle : ");
 $heure_actuelle = (int) $heure_actuelle; // Convertion de l'entrée en entier

 if ($heure_ouverture  < $heure_actuelle && $heure_actuelle < $heure_fermeture) {
    echo "Le magasin est ouvert. \n";
} else {
    echo 'Le magasin est fermé. \n';
}

// Correction de l'exercice :

// On initilise le tableau
$creneaux = [];

while (true) {
    // On demande les heure d'ouverture et de fermeture du magasin
    $heure_ouverture = (int) readline("Entrez l'heure d'ouverture de votre magasin : ");
    $heure_fermeture = (int) readline("Entrez l'heure de fermeture de votre magasin : ");

    // On vérifie si l'heure d'ouverture est supérieur à l'heur de fermeture
    if ( $heure_ouverture >= $heure_fermeture) {
        // On affiche ce message si l'heure d'ouverture est supérieure où egale à l'heure de fermeture
        echo "Entrer non valide car l'heure d'ouverture ($heure_ouverture) est supérieure à l'heure de ferméture ($heure_fermeture).";
    } else {
        // Si l'heure d'ouvertur est inférieure à l'heure de fermeture on ajoute les heure aux créneau
        $creneaux [] = [$heure_ouverture, $heure_fermeture];
        
        // On demande si le user veur$t ajouter d'autres heures
        $action = readline("Voulez-vous entrer un nouveau créneau (O/N)?");
        // Si il ne veut pas ajouter d'autres heure
        if (strtoupper($action) == 'N') {
            // On sort de la boucle
            break;
        }
     }
}

$heure = (int) readline("Entrer l'heure actuelle : ");

foreach ($creneaux as $creneau) {
    if ($heure > $creneau[0] || $heure < $creneau[1]) {
        echo "Le magasin est ouvert à $heure h. \n";
    } else {
        echo "Le magasin sera fermé à $heure h. \n";
    }
}

//  Les fonctions en php
echo "\nLes fonctions : \n";

// Les fonctions sont des blocs de code réutilisables qui effectuent une tâche spécifique. Elles permettent de structurer le code et d'éviter les répétitions.

// Les fonctions internées sont des fonctions prédéfinies par PHP que vous pouvez utiliser directement dans votre code, comme echo(), print_r(), count(), etc.
// exemple de fonction interne
// La fonction count() retourne le nombre d'éléments dans un tableau : nb_elements = count($tableau);
// La fonction print_r() affiche le contenu d'une variable de manière lisible : print_r($variable);
// La fonction var_dump() affiche des informations détaillées sur une variable, y compris son type et sa valeur : var_dump($variable);
// La fonction reverse() retourne une chaîne de caractères inversée : $chaine_inversee = strrev($chaine);
// La fonction strlen() retourne la longueur d'une chaîne de caractères : $longueur = strlen($chaine);
// La fonction array_push() ajoute un ou plusieurs éléments à la fin d'un tableau : array_push($tableau, $element1, $element2, ...);
// La fonction array_pop() supprime et retourne le dernier élément d'un tableau : $dernier_element = array_pop($tableau);
// La fonction array_shift() supprime et retourne le premier élément d'un tableau : $premier_element = array_shift($tableau);
// La fonction array_unshift() ajoute un ou plusieurs éléments au début d'un tableau : array_unshift($tableau, $element1, $element2, ...);
// La fonction sort() trie les éléments d'un tableau dans l'ordre croissant : sort($tableau);
// La fonction die() affiche un message et termine l'exécution du script : die("Message d'erreur");

// Pour connaitre la liste complète des fonctions internes de PHP, vous pouvez consulter la documentation officielle de PHP à l'adresse suivante : https://www.php.net/manual/fr/funcref.php

// EXERCICE

// Vérifions si une entrer est un palyndrome
$mot = strtolower(readline("Entrer le mot à vérifier : "));
// On inverse l'ordre des lettres du mot 
$mot_reverse = strrev($mot);

if ($mot === $mot_reverse) {
    echo "L'inverse de $mot est $mot_reverse donc c'est un palyndrome \n";
} else {
    echo "Le mot $mot n'est pas un palyndrome \n";
}

// EXERCICE

$notes = [10, 12, 15];

// Calcule de la moyenne
// round : arrondie la moyenne
// array_sum : additionne tout les valeurs du tableau
$moyenne = round(array_sum($notes) / count($notes), 2);
echo "\n moyenne = $moyenne \n";

// EXERCICE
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


// CORRIGER EXERCICE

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



// EN plus des fonctions par defaut de php, vous pouvez aussi créer vos propres fonctions pour organiser votre code et le rendre plus réutilisable. Les fonctions personnalisées sont définies par l'utilisateur et peuvent être appelées à tout moment dans le script.

/* Pour définir une fonction personnalisée, vous utilisez le mot-clé function suivi du nom de la fonction et de parenthèses. Vous pouvez également spécifier des paramètres entre les parenthèses pour permettre à la fonction de recevoir des valeurs d'entrée. 
Le code à exécuter lorsque la fonction est appelée est placé entre des accolades {}.
*/

# exemple de fonction personnalisée

// Cette à pour nom Bonjour et prend en paramètre une variable $nom qui représente le nom de la personne à saluer.
function Bonjour($nom) {
    // Cette ligne affiche un message de salutation en utilisant la variable $nom pour personnaliser le message.
    echo "Bonjour, $nom !\n";
}

// Pour appeler la fonction, vous utilisez son nom suivi de parenthèses, en passant les arguments nécessaires si la fonction en attend.
Bonjour("Alice"); // Affiche "Bonjour, Alice !"

// Il est possible de stocker le résultat d'une fonction dans une variable si la fonction retourne une valeur à l'aide du mot-clé return. Par exemple :
// Cette fonction addition prend deux paramètres $a et $b, effectue l'addition de ces deux nombres et retourne le résultat.
function addition($a, $b) {
    return $a + $b; // Cette ligne dit à la fonction de retourner la somme de $a et $b en sortie lorsque la fonction est appelée.
}

// Pour utiliser la fonction addition, vous pouvez faire :
$resultat = addition(5, 3); // Appelle la fonction addition avec les arguments 5 et 3, et stocke le résultat dans la variable $resultat
echo $resultat; // Affiche 8

// Il est possible de définir des valeurs par défaut pour les paramètres d'une fonction en utilisant la syntaxe suivante : function nom_fonction($parametre = valeur_par_defaut) { ... }
// Par exemple :
function saluer($nom = "inconnu") {
    echo "Bonjour, $nom !\n";
}

saluer(); // Affiche "Bonjour, inconnu !" ci aucune valeur n'est passée en argument
saluer("Alice"); // Affiche "Bonjour, Alice !"

function salut($nom = null) {
        // La fonction prend un paramètre optionnel $nom, qui peut être null si aucun nom n'est fourni lors de l'appel de la fonction.
    if ($nom === null) {
        // Si aucun nom n'est fourni, on affiche un message générique
        echo "Bonjour, invité !\n";
    } else {
        // Si un nom est fourni, on l'utilise dans le message de salutation
        echo "Bonjour, $nom !\n";
    }
}

//Les variables définies à l'intérieur d'une fonction sont locales à cette fonction et ne sont pas accessibles en dehors de celle-ci. 
// De même, les variables définies en dehors d'une fonction ne sont pas accessibles à l'intérieur de celle-ci, 
// sauf si elles sont passées en tant que paramètres ou déclarées comme globales.

// Pour définir une variable globale à l'intérieur d'une fonction, vous pouvez utiliser le mot-clé global suivi du nom de la variable. Par exemple :