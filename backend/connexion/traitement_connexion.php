<?php
session_start();
require_once __DIR__ . '/../config/db.php';


$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Récupération et nettoyage des données
    $email = htmlspecialchars(stripslashes(trim($_POST["email"] ?? "")));
    $mdp = trim($_POST["mdp"] ?? "");

    // Validation des différents champs
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = "Veuillez entrer un email valide.";
    if (strlen($mdp) < 8) $erreurs['mdp'] = "Le mot de passe doit contenir au moins 8 caractères.";

    // Traitement si aucune erreur enregistrée (Tableau d'erreur vide) 
    try {
        if (empty($erreurs)) {
            $recuperation = $pdo->prepare("SELECT * FROM utilisateurs WHERE utilisateurs_email = :email");
            $recuperation->execute([
                ':email' => $email
            ]);
            $result = $recuperation->fetch(PDO::FETCH_ASSOC);

            if ($result && password_verify($mdp, $result['utilisateurs_mdp'])) {
                $_SESSION['userConnected_id'] = $result['utilisateurs_id'];
                $_SESSION['userConnected_fn'] = $result['utilisateurs_fn'];

                if ($result['utilisateurs_fn'] === 'recruteur') {
                    header("location: ../../hr_space/dashboard/php/hrboard.php");
                    exit();
                } else {
                    header("Location: ../../user_space/dashboard/php/userboard.php");
                    exit();
                }
            } else {
                $erreurs['global'] = "Adresse e-mail ou mot de passe incorrect. Veuillez réessayer";
            }
        }
    } catch (PDOException $e) {
            die("Erreur lors de la vérification des différents champs " . $e->getMessage());
    }

}

?>