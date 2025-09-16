<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';      
$dbname = 'qcm';     
$username = 'root';      
$password = '';          

// Options PDO pour gérer les erreurs et le charset
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Active les exceptions en cas d'erreur
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Retourne les résultats sous forme de tableau associatif
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4', // Définit l'encodage UTF-8
];

// Connexion à la base
try {
    // Création de la connexion PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password, $options);
    // echo "Connexion à la base de données réussie !";
} catch (PDOException $e) {
    // En cas d'échec, afficher un message d'erreur (NE PAS FAIRE EN PRODUCTION)
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}


?>