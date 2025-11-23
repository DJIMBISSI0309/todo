
<?php
 

define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todolist');
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');


$pdo = new PDO(
    "mysql:host=".DB_HOST.";dbname=".DB_NAME.";port=".DB_PORT,
    DB_USER,
    DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$action = $_POST['action'] ?? null;

if ($action === 'new') {
    $taches = $_POST['title'] ?? '';
    if (!empty($taches)) {
        $stmt = $pdo->prepare("INSERT INTO todo (title) VALUES (?)");
        $stmt->execute([$taches]);
    }
    header("Location: index.php");
    exit;
}


if ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    $stmt = $pdo->prepare("DELETE FROM todo WHERE id=?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// Toggle (= changer done true/false)
if ($action === 'toggle') {
    $id = $_POST['id'] ?? 0;
    $stmt = $pdo->prepare("UPDATE todo SET done = NOT done WHERE id=?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}



$stmt = $pdo->query("SELECT * FROM todo ORDER BY created_at DESC");
$taches = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Todolist</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Todolist</a>
    </div>
</nav>

<div class="container">

    <!-- Formulaire d'ajout -->
    <!-- <div class="card mb-3"> -->
        <!-- <div class="card-header">Ajouter une tâche</div> -->
        <div class="">
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="title" class="form-control" placeholder="Task Title">
                    <!-- <input type="hidden" name="action" value="new"> -->
                    <button  type ="submit" name="action" value="new"class="btn btn-primary ms-3">Add</button>
                </div>
            </form>
        <!-- </div> -->
    </div>

    <!-- Liste des tâches -->
    <div class=" mt-2">
        <!-- <div class="card-header">Liste des tâches</div> -->
        <ul class="list-group">

            <?php foreach ($taches as $t): ?>
                <?php if ($t->done): ?>
                <li class="list-group-item list-group-item-success d-flex justify-content-between align-items-center">
                 <?php else: ?>
                     <li class="list-group-item list-group-item-warning d-flex justify-content-between align-items-center">
                     <?php endif; ?>
                     <div >
                        
                       
                            <span class=" "><?= htmlspecialchars($t->title) ?></span>
                       
                    </div>

                    <div>
                        <!-- Toggle -->
                        <form method="POST" style="display:inline-block">
                            <input type="hidden" name="id" value="<?= $t->id ?>">
                            <!-- <input type="hidden" name="action" value="toggle"> -->
                            <?php if ($t->done): ?>

                            <button type="submit" name="action" value="toggle" class="btn btn-primary btn-sm">Undo</button>
                            <?php else: ?>
                               <button class="btn btn-primary btn-sm" name="action" value="toggle">Done</button>
                               <?php endif ?>  
                        </form>

                        <!-- Delete -->
                        <form method="POST" style="display:inline-block">
                            <input type="hidden" name="id" value="<?= $t->id ?>">
                          
                            <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm">X</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>

        </ul>
    </div>

</div>

</body>
</html>