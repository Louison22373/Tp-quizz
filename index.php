<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: connexion.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quiz</title>

    <link rel="stylesheet" href="css/style.css">
    
</head>

<body>

    <div class="page">

        <header class="navbar">

            <div class="logo">
                <span></span>
                <strong>QUIZ</strong>
            </div>

            <div class="user-area">
                <span>
                    Bonjour, <?= htmlspecialchars($_SESSION['username']) ?> 
                </span>

                <a href="deconnexion.php">
                    Déconnexion
                </a>
            </div>

        </header>


        <main class="home">

            <section class="hero">

                <div class="hero-badge">
                     Prêt à relever le défi ?
                </div>

                <h1>
                    Teste tes connaissances
                </h1>

                <p>
                    Choisis une catégorie, réponds aux questions
                    et découvre jusqu'où vont tes connaissances.
                </p>

            </section>


            <section class="categories">

                <h2>Choisis ton quiz</h2>

                <div class="category-grid">

                    <a href="quiz.php" class="category-card">

                        <div class="category-icon">
                            
                        </div>

                        <div class="category-content">

                            <h3>Culture générale</h3>

                            <p>
                                Histoire, géographie, sciences,
                                culture et bien plus encore.
                            </p>

                            <span class="play">
                                Commencer →
                            </span>

                        </div>

                    </a>


                    <a href="quiz.php" class="category-card">

                        <div class="category-icon">
                            
                        </div>

                        <div class="category-content">

                            <h3>Quiz surprise</h3>

                            <p>
                                Des questions variées pour
                                tester tes connaissances.
                            </p>

                            <span class="play">
                                Commencer →
                            </span>

                        </div>

                    </a>

                </div>

            </section>

        </main>


        <footer>
            <p>© 2026 Quiz</p>
        </footer>

    </div>

</body>
</html>
