<?php

session_start();

require_once('config/database.php');

if (isset($_SESSION['user_id'])) {
    header('Location: accueil.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);

    if (empty($username)) {

        $error = 'Veuillez entrer un pseudo.';

    } else {

        $request = $db->prepare('
            SELECT id, username
            FROM users
            WHERE username = ?
        ');

        $request->execute([$username]);

        $user = $request->fetch();

        if ($user) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

        } else {

            $request = $db->prepare('
                INSERT INTO users (username)
                VALUES (?)
            ');

            $request->execute([$username]);

            $_SESSION['user_id'] = $db->lastInsertId();
            $_SESSION['username'] = $username;
        }

        header('Location: accueil.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - Quiz Game</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <main>

        <h1> Quiz Game</h1>

        <p>Entre ton pseudo pour commencer !</p>

        <?php if ($error): ?>

            <p>
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form method="POST">

            <label for="username">
                Ton pseudo
            </label>

            <input
                type="text"
                id="username"
                name="username"
                maxlength="50"
                required
            >

            <button type="submit">
                Jouer 
            </button>

        </form>

    </main>

</body>

</html>