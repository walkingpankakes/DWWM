<?php
// Dans Docker Compose, le nom du service "db" sert d'hote reseau interne
$host = 'db';
$db   = 'taches_db';
$user = 'app_user';
$pass = 'MotDePasseApp123!';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Erreur de connexion MySQL : ' . htmlspecialchars($e->getMessage()));
}