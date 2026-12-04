<?php

session_start();

require_once('config/database.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (
    !isset($_GET['quiz_id']) ||
    !isset($_GET['score'])
) {
    header('Location: accueil.php');
    exit;
}


$quiz_id = (int) $_GET['quiz_id'];
$score = (int) $_GET['score'];


$request = $db->prepare('
    SELECT id, title
    FROM quizzes
    WHERE id = ?
');

$request->execute([$quiz_id]);

$quiz = $request->fetch();


if (!$quiz) {
    header('Location: accueil.php');
    exit;
}


$request = $db->prepare('
    SELECT COUNT(*) AS total
    FROM questions
    WHERE quiz_id = ?
');

$request->execute([$quiz_id]);

$result = $request->fetch();

$total_questions = $result['total'];

$request = $db->prepare('
    SELECT
        users.username,
        MAX(scores.score) AS best_score
    FROM scores
    INNER JOIN users
        ON scores.user_id = users.id
    WHERE scores.quiz_id = ?
    GROUP BY users.id, users.username
    ORDER BY best_score DESC
    LIMIT 10
');

$request->execute([$quiz_id]);

$graphScores = $request->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Résultat - Quiz Game</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>

        <div class="header-container">

            <h1>Quiz Game</h1>

            <div class="user-area">

                <span>
                     <?= htmlspecialchars($_SESSION['username']) ?>
                </span>

                <a href="deconnexion.php">
                    Déconnexion
                </a>

            </div>

        </div>

    </header>


    <main class="container">

        <section class="result-card">

            <p>Quiz terminé !</p>

            <h2>
                <?= htmlspecialchars($quiz['title']) ?>
            </h2>

            <p>
                Bravo <?= htmlspecialchars($_SESSION['username']) ?> !
            </p>


            <div class="score">

                <span>
                    <?= $score ?>
                </span>

                <span>
                    / <?= $total_questions ?>
                </span>

            </div>


            <?php

            $percentage = 0;

            if ($total_questions > 0) {
                $percentage = ($score / $total_questions) * 100;
            }

            ?>


            <p>

                <?php if ($percentage === 100): ?>

                     Score parfait !

                <?php elseif ($percentage >= 70): ?>

                    Excellent score !

                <?php elseif ($percentage >= 50): ?>

                     Pas mal !

                <?php else: ?>

                     Tu peux faire mieux !

                <?php endif; ?>

            </p>

            <section class="chart-section">

    <h3>Classement des joueurs</h3>

    <div class="chart">

        <?php foreach ($graphScores as $player): ?>

            <div class="bar-container">

                <div
                    class="bar"
                    style="height: <?= ($player['best_score'] / $total_questions) * 100 ?>%;"
                >
                    <span class="bar-score">
                        <?= $player['best_score'] ?>
                    </span>
                </div>

                <span class="bar-name">
                    <?= htmlspecialchars($player['username']) ?>
                </span>

            </div>

        <?php endforeach; ?>

    </div>

</section>


            <div class="result-actions">

                <a
                    href="quiz.php?id=<?= $quiz_id ?>"
                    class="btn"
                >
                     Rejouer
                </a>

                <a
                    href="accueil.php"
                    class="btn secondary"
                >
                     Autres quiz
                </a>

                <a
                    href="classement.php"
                    class="btn secondary"
                >
                     Classement
                </a>

            </div>

        </section>

    </main>

</body>

</html>