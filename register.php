<?php
require 'config.php';
session_start();

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifier si l'email existe déjà
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $message = "❌ Cet email est déjà utilisé. Veuillez vous connecter.";
    } else {
        // Insérer le nouvel utilisateur
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$full_name, $email, $password]);
        $message = "✅ Inscription réussie ! <a href='login.php'>Connectez-vous</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - DevTrail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Inscription</h2>
    <?php if ($message): ?>
        <p style="color:<?= strpos($message, 'réussie') !== false ? 'green' : 'red' ?>;">
            <?= $message ?>
        </p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Nom complet" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Mot de passe" required><br><br>
        <button type="submit" class="btn">S'inscrire</button>
    </form>
</div>
</body>
</html>
