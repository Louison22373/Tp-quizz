<?php

session_start();

require_once('config/database.php');


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$request = $db->prepare('
    SELECT id, title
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Classements - Quiz Game</title>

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

        <section class="ranking-header">

            <a href="accueil.php">
                ← Retour aux quiz
            </a>

            <h2>
                 Classements
            </h2>

            <p>
                Découvre les meilleurs scores des joueurs.
            </p>

        </section>


        <?php foreach ($quizzes as $quiz): ?>

            <?php

            $request = $db->prepare('
                SELECT
                    users.username,
                    MAX(scores.score) AS best_score
                FROM scores
                INNER JOIN users
                    ON scores.user_id = users.id
                WHERE scores.quiz_id = ?
                GROUP BY users.id, users.username
                ORDER BY best_score DESC, users.username ASC
            ');

            $request->execute([$quiz['id']]);

            $rankings = $request->fetchAll();


            $questionRequest = $db->prepare('
                SELECT COUNT(*) AS total
                FROM questions
                WHERE quiz_id = ?
            ');

            $questionRequest->execute([$quiz['id']]);

            $questionResult = $questionRequest->fetch();

            $totalQuestions = $questionResult['total'];

            ?>

            <section class="ranking-card">

                <h3>
                    <?= htmlspecialchars($quiz['title']) ?>
                </h3>


                <?php if (empty($rankings)): ?>

                    <p class="no-score">
                        Aucun joueur n'a encore joué à ce quiz.
                    </p>

                <?php else: ?>

                    <div class="table-container">

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        #
                                    </th>

                                    <th>
                                        Joueur
                                    </th>

                                    <th>
                                        Meilleur score
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($rankings as $index => $player): ?>

                                    <tr>

                                        <td>

                                            <?php if ($index === 0): ?>

                                                

                                            <?php elseif ($index === 1): ?>

                                                

                                            <?php elseif ($index === 2): ?>

                                                

                                            <?php else: ?>

                                                <?= $index + 1 ?>

                                            <?php endif; ?>

                                        </td>


                                        <td>
                                            <?= htmlspecialchars($player['username']) ?>
                                        </td>


                                        <td>
                                            <?= $player['best_score'] ?>
                                            / <?= $totalQuestions ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </section>

        <?php endforeach; ?>

    </main>

</body>

</html>