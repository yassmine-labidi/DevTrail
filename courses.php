<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Charger les cours depuis la base de données
$stmt = $pdo->query("SELECT * FROM courses");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Cours - DevTrail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Bienvenue, <?= htmlspecialchars($_SESSION['full_name']) ?></h2>
    <h3>Choisissez un cours :</h3>
    <ul>
        <?php foreach ($courses as $course): ?>
            <li>
                <a class="btn" href="course.php?id=<?= $course['id'] ?>">
                    <?= htmlspecialchars($course['name']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <br>
    <a href="logout.php" class="btn" style="background: #ccc; color: black;">Se déconnecter</a>
</div>
</body>
</html>
