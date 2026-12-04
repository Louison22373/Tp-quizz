<?php

session_start();

require_once('config/database.php');


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


if (
    !isset($_POST['quiz_id']) ||
    !isset($_POST['score'])
) {
    header('Location: accueil.php');
    exit;
}


$quiz_id = (int) $_POST['quiz_id'];
$score = (int) $_POST['score'];


$request = $db->prepare('
    SELECT id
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
    INSERT INTO scores (user_id, quiz_id, score)
    VALUES (?, ?, ?)
');

$request->execute([
    $_SESSION['user_id'],
    $quiz_id,
    $score
]);


header(
    'Location: resultat.php?quiz_id=' .
    $quiz_id .
    '&score=' .
    $score
);

exit;