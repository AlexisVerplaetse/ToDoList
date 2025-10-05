<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>To Do List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Feuille de style principale (vérifier que le dossier 'autre' existe) -->
    <link rel="stylesheet" href="../autre/style.css">
</head>

<body>
    <div class="container">
        <h1>Ma ToDoList</h1>
        
        <!-- Formulaire d'ajout de tâche. Méthode GET ou POST sont acceptées par le contrôleur -->
        <form id="todo-form" method="get" action="../Controleur/todolist.php">
            <input type="text" id="todo-input" name="title" placeholder="Ajouter une tâche..." required>
            <button type="submit" class="add-btn">Ajouter</button>
        </form>

        <?php
        // Affiche uniquement les tâches depuis la base de données.
        $tasks = [];
        $db_ok = false;
        $cooPath = __DIR__ . '/../Modele/coo.php';
        if (file_exists($cooPath)) {
            require_once $cooPath; // définit $pdo ou $pdo = null
        }

        if (isset($pdo) && $pdo instanceof PDO) {
            try {
                $stmt = $pdo->query('SELECT id, title, status, created_at FROM task ORDER BY id DESC');
                $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $db_ok = true;
            } catch (PDOException $e) {
                error_log('DB select failed in view: ' . $e->getMessage());
                $tasks = [];
                $db_ok = false;
            }
        }

        if (!$db_ok) {
            // Si la base n'est pas disponible, n'affiche aucune tâche — message simple.
            echo '<p class="small-muted" style="text-align:center;color:#c00">Base de données indisponible — aucune tâche affichée.</p>';
            $tasks = [];
        }
        ?>

        <ul id="todo-list">
            <?php if (empty($tasks)): ?>
                <li class="empty">Aucune tâche pour le moment.</li>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <li class="<?php echo !empty($task['status']) ? 'completed' : ''; ?>">
                        <?php echo htmlspecialchars($task['title']); ?>
                        <a href="../Controleur/todolist.php?action=delete&id=<?php echo urlencode($task['id']); ?>" style="margin-left:10px;color:#c00">[Supprimer]</a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>

    </div>
</body>
</html>