<?php
// coo.php - Connexion à la base de données

$host = 'localhost';
$dbname = 'todolist';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Active le mode exception pour les erreurs PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Ne pas arrêter l'exécution si la connexion échoue.
    // On consigne l'erreur dans le journal et on laisse $pdo à null.
    error_log('Erreur de connexion à la base de données : ' . $e->getMessage());
    $pdo = null;
}
?>