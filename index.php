<?php

// Exercice 1.1 – Message simple

// $saluer = fn() => "Bonjour et bienvenue";
// echo $saluer() . "<br>";
// echo $saluer();

function saluer() {
    echo "Bonjour et bienvenue <br>";
}

saluer();
saluer();

echo "<br>";
echo "<br>";

// Exercice 1.2 – Ligne séparatrice

// $ligne = fn() => "----------------";
// echo $ligne();

function ligne() {
    echo "---------------- <br>";
}

ligne();
echo "Bienvenue <br>";
ligne();

// Exercice 2.1 – Bonjour personnalisé
$prenom = "Clyde";

function direBonjour($prenom) {
    echo "Bonjour, $prenom";
}

direBonjour($prenom);

echo "<br>";
echo "<br>";

// Exercice 2.2 – Multiplication
$a = 3;
$b = 4;

function multiplier($a, $b) {
    $result = $a * $b;
    echo "Le produit de $a et de $b est : $result";
}

multiplier($a, $b);

echo "<br>";
echo "<br>";

// Exercice 3.1 – Calcul du carré
$nombre = 9;

function carre($nombre) {
    echo sqrt($nombre);
}

carre($nombre);

echo "<br>";
echo "<br>";

// Exercice 3.2 – Année de naissance
$age = 20;
date("Y");

function anneeNaissance($age) {
    $result = date("Y") - $age;
    return "année de naissance estimée : $result";
}

echo anneeNaissance($age);

echo "<br>";
echo "<br>";

// Exercice 4.1 – Majeur ou mineur
$age = 18;

function estMajeur($age) {
    if($age >= 18) {
        return "Vous êtes majeur. ";
    }
    else {
        return "Vous êtes mineur.";
    }
}

echo estMajeur($age);

echo "<br>";
echo "<br>";

// Exercice 4.2 – Nombre pair
$nombre = 3;

function estPair($nombre) {
    if($nombre % 2 === 0) {
        echo "Le nombre est pair <br>";
        return "true";
    }
    else {
        echo "Le nombre est impair <br>";
        return "false";
    }
}

echo estPair($nombre);

echo "<br>";
echo "<br>";

// Exercice 5.1 – Générateur de phrase complète
$prenom = "Alain";
$nom = "Dupont";
$age = 32;

function presentation($prenom, $nom, $age) {
    echo "Je m'appelle " . $prenom . " " . $nom . " et j'ai " . $age . " ans";
}

presentation($prenom, $nom, $age);

echo "<br>";
echo "<br>";

// Exercice 5.2 – Calculatrice simple
$operation = "+,-,*,/";
$a = 7;
$b = 6;

function calculer($a, $b, $operation) {
    $calcule = $a / $b;
    echo $a . " " . $operation . " " . $b . " = " . $calcule;
}

calculer($a, $b, $operation);

echo "<br>";
echo "<br>";

// Exercice 5.3 – Génération de lignes numérotées
$n = 3;

function afficherLignes($n) {
    for($i = 1; $i <= $n; $i++) {
        echo "Ligne " . $i . "<br>";
    }
}

afficherLignes($n);