<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../../../backend/config/db.php';

// TRAITEMENT DE LA MODALE DE CREATION DE QUIZ
$erreur = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $quizName = htmlspecialchars(stripslashes(trim($_POST['quiz_name'] ?? '')));
    $duration = intval($_POST['duration'] ?? 0);
    $deadline = $_POST['deadline'] ?? '';
    $questionsCount = intval($_POST['questionsCount'] ?? 0);

    // validation des champs du formulaire visible en html
    if (empty($quizName)) $erreur[] = "Le nom du test est obligatoire.";
    if (empty($duration)) {
        $erreur[] = "la durée du test est obligatoire";
    } elseif ($duration > 120) {
        $erreur[] = "la durée maximale d'un test est de 120 minutes";
    }
    if (empty($deadline)) {
        $erreur[] = "la date d'échéance est obligatoire";
    } elseif ($deadline < date('Y-m-d')) {
        $erreur[] = "la date d'échéance ne peut être dans le passé";
    }

    // je déclare ma variable globale (nom, durée et questions)
    $quiz = [
        "name" => $quizName,
        "duration" => $duration,
        "questions" => []
    ];

    // Je boucle pour récupérer toutes les questions ainsi que leurdifférente proposition de réponse depouis le formulaire du javascript et je valide les champs
    for ($i = 1; $i <= $questionsCount; $i++) {
        $questionText = htmlspecialchars(stripslashes(trim($_POST["question_$i"] ?? '')));
        $options = [];

        $j = 1;
        while (isset($_POST["option_{$i}_{$j}"])) {
            $options[] = [
                "text" => htmlspecialchars(stripslashes(trim($_POST["option_{$i}_{$j}"]))),
                "correct" => isset($_POST["correct_{$i}_{$j}"])
            ];
            $j++;
        }

        if (empty($questionText)) $erreur[] = "l'énoncé de la question est obligatoire";
        if (count($options) < 2) $erreur[] = "La question $i doit avoir au moins deux option.";

        $quiz["questions"][] = [
            "text" => $questionText,
            "options" => $options
        ];
    }

    if (empty($erreur)) {
        // Convertir en JSON
        $quizJson = json_encode($quiz, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // Sauvegarde en base (exemple MySQL)
        $stmt = $pdo->prepare("INSERT INTO quiz (quiz_name, quiz_duration, quiz_deadline, quiz_donnees_JSON) VALUES (:quiz_name, :quiz_duration, :quiz_deadline, :quiz_donnees_JSON)");
        $stmt->execute([
            ':quiz_name' => $quizName,
            ':quiz_duration' => $duration,
            ':quiz_deadline' => $deadline,
            ':quiz_donnees_JSON' => $quizJson
        ]);
    
        if ($stmt->rowCount() > 0) {
            header("location: test.php");
            exit;
            } else {
                $erreur[] = "Erreur lors de l'enregistrement en base de données.";
        }
    }

}




// RECUPERATION DES DIFFERENTES INFOS DES QUIZ A AFFICHER SUR LA PAGE DE CREATION DE QUIZ 
$stmt = $pdo->query("SELECT * FROM quiz ORDER BY quiz_created_at DESC");
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>
