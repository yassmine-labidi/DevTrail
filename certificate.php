<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : null;


// Vérifier si l'utilisateur a réussi
$stmt = $pdo->prepare("SELECT score FROM results WHERE user_id = ? AND course_id = ? AND passed = 1 ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id, $course_id]);
$result = $stmt->fetch();

if (!$result) {
    echo "<p style='color: red;'>Aucun certificat disponible. Vous devez réussir le quiz pour l’obtenir.</p>";
    echo "<a href='courses.php' class='btn'>Retour</a>";
    exit();
}

// Récupérer le nom du cours
$stmt = $pdo->prepare("SELECT name FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();
$course_name = $course ? $course['name'] : 'Cours inconnu';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Certificat - DevTrail</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .certificate {
            background: #fff0f5;
            padding: 50px;
            border: 6px solid #ff80ab;
            border-radius: 20px;
            text-align: center;
            max-width: 800px;
            margin: 50px auto;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .certificate h1 {
            color: #ff4081;
            font-size: 36px;
        }
        .certificate p {
            font-size: 18px;
            margin: 20px 0;
        }
        .logo {
            width: 100px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <img src="DevTrail_logo.jpeg" alt="DevTrail Logo" class="logo">
        <h1>Certificat de réussite</h1>
        <p>Ce certificat est décerné à :</p>
        <h2><?= htmlspecialchars($full_name) ?></h2>
        <p>Pour avoir complété avec succès le cours :</p>
        <h3><?= htmlspecialchars($course_name) ?></h3>
        <p>Félicitations pour vos efforts et votre engagement !</p>
        <hr>
        <p><strong>DevTrail - Plateforme d'apprentissage en ligne</strong></p>
    </div>
</body>
</html>
