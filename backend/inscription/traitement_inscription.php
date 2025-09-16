<?php
session_start();
require_once __DIR__ . '../../config/db.php';


$erreurs = [];
function clean_champ($data): string
{
    return htmlspecialchars(stripslashes(trim($data)));
}

// Traitement si le formulaire est envoyé via "POST"
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Récupération et nettoyage des champs
    $nom_utilisateur = clean_champ($_POST['nom_utilisateur'] ?? "");
    $email = clean_champ($_POST['email'] ?? "");
    $fonction = clean_champ($_POST['fonction'] ?? "");
    $mdp = trim($_POST['mdp'] ?? "");
    $confirm_mdp = trim($_POST['confirm_mdp'] ?? "");

    // Vérification si l'email existe déjà
    if (empty($erreurs)) {
        $isEmailTaken = $pdo->prepare("SELECT utilisateurs_id FROM utilisateurs WHERE utilisateurs_email = ?");
        $isEmailTaken->execute([$email]);
        if ($isEmailTaken->fetch()) {
            $erreurs['email'] = "Cet email est déjà utilisé.";
        }
    }

    // Validation des différents champs
    if (empty($nom_utilisateur)) $erreurs['nom_utilisateur'] = "Le nom d'utilisateur est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = "Veuillez entrer un email valide.";
    if (empty($fonction)) {
        $erreurs['fonction'] = "la fonction est obligatoire.";
    } else {
        $valeurs_attendues = ['recruteur', 'candidat'];
        if (!in_array($fonction, $valeurs_attendues)) $erreurs['fonction'] = "la valeur n'est pas autorisée";
    }
    if (empty($mdp)) {
        $erreurs['mdp'] = "Le mot de passe est obligatoire.";
    } else {
        if (strlen($mdp) < 8) {
            $erreurs['mdp'] = "Le mot de passe doit contenir au moins 8 caractères.";
        } elseif (!preg_match('/[A-Z]/', $mdp)) {
            $erreurs['mdp'] = "Le mot de passe doit contenir au moins une lettre majuscule.";
        } elseif (!preg_match('/[a-z]/', $mdp)) {
            $erreurs['mdp'] = "Le mot de passe doit contenir au moins une lettre minuscule.";
        } elseif (!preg_match('/[0-9]/', $mdp)) {
            $erreurs['mdp'] = "Le mot de passe doit contenir au moins un chiffre.";
        } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $mdp)) {
            $erreurs['mdp'] = "Le mot de passe doit contenir au moins un caractère spécial.";
        }
    }
    if ($mdp !== $confirm_mdp) $erreurs['confirm_mdp'] = "Les mots de passe ne correspondent pas.";

    // Traitement si aucune erreur enregistrée (Tableau d'erreur vide) 
    try {
        if (empty($erreurs)) {
            $mdp_hasher = password_hash($mdp, PASSWORD_DEFAULT);

            $insertion = $pdo->prepare("INSERT INTO utilisateurs (utilisateurs_nom, utilisateurs_email, utilisateurs_fn, utilisateurs_mdp) VALUES (:nom, :email, :fn, :mdp)");
            $insertion->execute([
                ':nom'=>$nom_utilisateur,
                ':email'=>$email,
                ':fn'=>$fonction,
                ':mdp'=>$mdp_hasher
            ]);
            if ($insertion->RowCount() > 0) {
                header("location: ../../connexion/php/connexion.php");
            }
        }
    } catch (PDOException $e) {
            die("Erreur lors de l'enregistrement en base de données : " . $e->getMessage());
    }

}

?>