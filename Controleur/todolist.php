<?php
// Contrôleur minimal pour ajouter une tâche.
// Utilise POST (le formulaire de la vue envoie en POST) et insert en base si possible.

require_once __DIR__ . '/../Modele/coo.php';
session_start();

// Récupère avec la methode get
$title = $_GET['title'] ?? null;

// Gère l'action de suppression envoyée par GET, ex: ?action=delete&id=123
$action = $_GET['action'] ?? null;
if ($action === 'delete') {
    $id = $_GET['id'] ?? null;
    if ($id !== null && $id !== '') {
        if (isset($pdo) && $pdo instanceof PDO) {
            try {
                $stmt = $pdo->prepare('DELETE FROM task WHERE id = :id');
                $stmt->execute([':id' => $id]);
            } catch (PDOException $e) {
                error_log('DB delete failed: ' . $e->getMessage());
                // Si DB échoue, enlever en session au moins
                $_SESSION['tasks'] = array_values(array_filter($_SESSION['tasks'] ?? [], function($t) use ($id) {
                    return (string)$t['id'] !== (string)$id;
                }));
            }
        } else {
            // Pas de DB : suppression en session
            $_SESSION['tasks'] = array_values(array_filter($_SESSION['tasks'] ?? [], function($t) use ($id) {
                return (string)$t['id'] !== (string)$id;
            }));
        }
    }
    // Redirection après suppression
    header('Location: ../Vue/index.php');
    exit;
}

//envoyer dans la base de donnée
if ($title && $pdo) {
    $stmt = $pdo->prepare("INSERT INTO task (title) VALUES (:title)");
    $stmt->execute(['title' => $title]);
}
// Redirige vers la page principale pour éviter la resoumission du formulaire
header('Location: ../Vue/index.php');
exit;