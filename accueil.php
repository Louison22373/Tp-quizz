<?php

session_start();

require_once('config/database.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Récupérer les quiz
$request = $db->prepare('
    SELECT id, title, description
    FROM quizzes
    ORDER BY id ASC
');

$request->execute();

$quizzes = $request->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Accueil - Quiz Game</title>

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

        <section class="welcome">

            <h2>
                Bienvenue <?= htmlspecialchars($_SESSION['username']) ?> 
            </h2>

            <p>
                Choisis un quiz et teste tes connaissances !
            </p>

        </section>


        <section class="quiz-list">

            <?php foreach ($quizzes as $quiz): ?>

                <article class="quiz-card">

                    <h3>
                        <?= htmlspecialchars($quiz['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($quiz['description']) ?>
                    </p>

                    <a
                        href="quiz.php?id=<?= $quiz['id'] ?>"
                        class="btn"
                    >
                        Jouer 
                    </a>

                </article>

            <?php endforeach; ?>

        </section>


        <section class="ranking-link">

            <a href="classement.php" class="btn secondary">
                 Voir les classements
            </a>

        </section>

    </main>

</body>

</html>