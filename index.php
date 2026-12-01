<?php
require 'config.php';

// Ajout d'une tache
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['titre'] ?? ''))) {
    $titre = trim($_POST['titre']);
    $stmt = $pdo->prepare('INSERT INTO taches (titre) VALUES (:titre)');
    $stmt->execute(['titre' => $titre]);
    header('Location: index.php');
    exit;
}

// Basculer l'etat termine / non termine
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $stmt = $pdo->prepare('UPDATE taches SET termine = 1 - termine WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}

// Supprimer une tache
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM taches WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}

$taches = $pdo->query('SELECT * FROM taches ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestionnaire de taches</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 40px; }
    .container { max-width: 600px; margin: auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
    h1 { margin-top: 0; color: #222; }
    form { display: flex; gap: 8px; margin-bottom: 20px; }
    input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
    button { padding: 10px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    button:hover { background: #1d4ed8; }
    ul { list-style: none; padding: 0; margin: 0; }
    li { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee; }
    .done { text-decoration: line-through; color: #888; }
    .actions a { margin-left: 10px; text-decoration: none; font-size: 14px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Liste de taches</h1>

    <form method="POST" id="taskForm">
      <input type="text" name="titre" id="titreInput" placeholder="Nouvelle tache..." required>
      <button type="submit">Ajouter</button>
    </form>

    <ul id="taskList">
      <?php foreach ($taches as $tache): ?>
        <li>
          <span class="<?= $tache['termine'] ? 'done' : '' ?>">
            <?= htmlspecialchars($tache['titre']) ?>
          </span>
          <span class="actions">
            <a href="?toggle=<?= (int) $tache['id'] ?>"><?= $tache['termine'] ? 'Rouvrir' : 'Valider' ?></a>
            <a href="?delete=<?= (int) $tache['id'] ?>" class="delete-link" style="color:#dc2626;">Supprimer</a>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <script>
    document.getElementById('taskForm').addEventListener('submit', function (e) {
      const input = document.getElementById('titreInput');
      if (input.value.trim().length < 2) {
        e.preventDefault();
        alert('Veuillez saisir au moins 2 caracteres.');
      }
    });

    document.querySelectorAll('.delete-link').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (!confirm('Supprimer cette tache ?')) {
          e.preventDefault();
        }
      });
    });
  </script>
</body>
</html>