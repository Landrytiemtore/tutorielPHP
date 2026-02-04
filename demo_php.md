
---

# Cours de PHP : Les Fondamentaux

Salut tout le monde !

```php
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

    // Les op
?>

```

---