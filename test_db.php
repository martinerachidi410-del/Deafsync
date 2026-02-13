<?php
$host = "localhost";
$db   = "stage_test";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion OK à la base de données !";
} catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
}
