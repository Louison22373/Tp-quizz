<?php

$host = 'localhost';
$dbname = 'quiz_game';
$username = 'root';
$password = '';

try {

    $db = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die('Erreur de connexion à la base de données : ' . $e->getMessage());

}