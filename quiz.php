<?php
require 'config.php';
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : null;
$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

if (!$course_id) {
    echo "Cours introuvable.";
    exit();
}
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>✅ Données reçues</h3>";
    

    $score = 0;
    $total = 0;

    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question_') === 0) {
            $question_id = str_replace('question_', '', $key);

            // Récupérer la bonne réponse
            $stmt = $pdo->prepare("SELECT correct_answer FROM questions WHERE id = ?");
            $stmt->execute([$question_id]);
            $question = $stmt->fetch();

            if ($question && $value == $question['correct_answer']) {
                $score++;
            }
            $total++;
        }
    }

    $passed = $score >= 5 ? 1 : 0;

    // Enregistrer le résultat
    $stmt = $pdo->prepare("INSERT INTO results (user_id, course_id, score, passed) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $course_id, $score, $passed]);

    if ($passed) {
        echo "<h2 style='color:green;'>Bravo ! Vous avez réussi le quiz avec $score / $total 🎉</h2>";
        echo "<a href='certificate.php?course_id=$course_id'>🎉Télécharger le certificat</a><br>";
    } else {
        echo "<h2 style='color:red;'>Résultat : $score / $total ❌</h2>";
        echo "<p>Vous devez avoir au moins 5 bonnes réponses pour obtenir le certificat.</p>";
        echo "<a href='quiz.php?course_id=$course_id'>Réessayer le quiz</a><br>";
    }

    echo "<a href='courses.php'>⬅ Retour aux cours</a>";
    exit();
}

// Récupérer les questions de ce cours (10 max)
$stmt = $pdo->prepare("SELECT * FROM questions WHERE course_id = ? LIMIT 10");
$stmt->execute([$course_id]);
$questions = $stmt->fetchAll();




if (!$questions) {
    echo "Aucune question disponible pour ce cours.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Quiz - DevTrail</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .question {
            margin-bottom: 25px;
            padding: 15px;
            background: #fff0f5;
            border-radius: 10px;
            box-shadow: 0 0 5px #ccc;
        }
        .question h4 {
            margin-bottom: 10px;
        }
        .btn {
            padding: 10px 20px;
            background: #ff69b4;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn:hover {
            background: #ff1493;
        }
    </style>
</head>
<body>


    <div class="container">
        <h2>Quiz (10 questions)</h2>
    
        <form method="POST">
        <?php 
        
        foreach ($questions as $q) {
            echo "<div style='margin-bottom: 20px; padding: 10px; border: 1px solid #ccc; border-radius: 10px;'>";
            
            
            echo "<strong>A:</strong> {$q['option_a']}<br>";
            echo "<strong>B:</strong> {$q['option_b']}<br>";
            echo "<strong>C:</strong> {$q['option_c']}<br>";
            echo "<strong>D:</strong> {$q['option_d']}<br>";
            echo "</div>";
        }
        ?>
        
        <?php
        foreach ($questions as $q): 
    
    $id = (int) $q['id'];
    $text = htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8');
    $a = htmlspecialchars($q['option_a'], ENT_QUOTES, 'UTF-8');
    $b = htmlspecialchars($q['option_b'], ENT_QUOTES, 'UTF-8');
    $c = htmlspecialchars($q['option_c'], ENT_QUOTES, 'UTF-8');
    $d = htmlspecialchars($q['option_d'], ENT_QUOTES, 'UTF-8');
    ?>
    <?php try { ?>
    <div class="question">
        <h4><?= $text ?></h4>
        <label><input type="radio" name="question_<?= $id ?>" value="a" required> <?= $a ?></label><br>
        <label><input type="radio" name="question_<?= $id ?>" value="b"> <?= $b ?></label><br>
        <label><input type="radio" name="question_<?= $id ?>" value="c"> <?= $c ?></label><br>
        <label><input type="radio" name="question_<?= $id ?>" value="d"> <?= $d ?></label>
    </div>
    <?php } catch (Exception $e) { echo "⚠ Erreur sur la question ID {$q['id']}: " . $e->getMessage(); } ?>
<?php endforeach; ?>


            <button type="submit" class="btn" name="submit">Soumettre</button>
        </form>
    </div>
</body>
</html>
