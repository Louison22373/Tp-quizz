<?php

session_start();

require_once('config/database.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: accueil.php');
    exit;
}

$quiz_id = (int) $_GET['id'];


$request = $db->prepare('
    SELECT id, title, description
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
    SELECT id, question
    FROM questions
    WHERE quiz_id = ?
    ORDER BY RAND()
    LIMIT 10
');

$request->execute([$quiz_id]);

$questions = $request->fetchAll();


if (empty($questions)) {
    die('Ce quiz ne contient aucune question.');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($quiz['title']) ?> - Quiz Game
    </title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>

        <div class="header-container">

            <h1> Quiz Game</h1>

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

        <section class="quiz-header">

            <a href="accueil.php">
                ← Retour aux quiz
            </a>

            <h2>
                <?= htmlspecialchars($quiz['title']) ?>
            </h2>

            <p>
                <?= htmlspecialchars($quiz['description']) ?>
            </p>

        </section>


        <section class="question-list">

            <?php foreach ($questions as $index => $question): ?>

                <?php

                $request = $db->prepare('
                    SELECT id, answer, is_correct
                    FROM answers
                    WHERE question_id = ?
                    ORDER BY RAND()
                ');

                $request->execute([$question['id']]);

                $answers = $request->fetchAll();

                ?>

                <article class="question-card">

                    <p class="question-number">
    Question <?= $index + 1 ?> / <?= count($questions) ?>
</p>

<div class="timer">
     <span class="timer-value">10</span> secondes
</div>

<h3>
    <?= htmlspecialchars($question['question']) ?>
</h3>


                    <div class="answers">

                        <?php foreach ($answers as $answer): ?>

                            <button
                                type="button"
                                class="answer"
                                data-correct="<?= $answer['is_correct'] ?>"
                            >

                                <?= htmlspecialchars($answer['answer']) ?>

                            </button>

                        <?php endforeach; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </section>

    </main>

    <script>
    const quizId = <?= $quiz_id ?>;
</script>

<script src="js/quiz.js"></script>

</body>

</html>