<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../../../backend/config/db.php';


// RECUPERER LE QUIZ CONCERNE VIA SON ID  
$id_du_quiz = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM quiz WHERE quiz_id = ?");
$stmt->execute([$id_du_quiz]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    echo "<p>Quiz introuvable ❌</p>";
    exit;
}

$donnees_du_quiz = json_decode($result['quiz_donnees_JSON'], true);



?>
