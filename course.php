<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Cours introuvable.";
    exit();
}

$course_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    echo "Cours non valide.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($course['name']) ?> - DevTrail</title>
    <link rel="stylesheet" href="style.css">
    <style>
        iframe {
            width: 100%;
            max-width: 720px;
            height: 400px;
            border-radius: 12px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Cours : <?= htmlspecialchars($course['name']) ?></h2>
    <p><?= htmlspecialchars($course['description']) ?></p>

    <iframe src="<?= $course['video_url'] ?>" frameborder="0" allowfullscreen></iframe>

    <br><br>
    <a href="quiz.php?course_id=<?= $course['id'] ?>" class="btn">Passer le quiz</a>
</div>
</body>
</html>
