<?php
require_once "db.php";
session_start();
$msg = "";

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// SUPPRESSION
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM interns WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?success=1");
    exit;
}

// MESSAGE
if (isset($_GET['success'])) {
    $msg = '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Stagiaire supprimé avec succès.
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

// RECHERCHE
$search = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $stmt = $pdo->prepare("SELECT * FROM interns 
                           WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR track LIKE ?
                           ORDER BY id DESC");
    $stmt->execute([
        "%$search%", "%$search%", "%$search%", "%$search%"
    ]);
} else {
    $stmt = $pdo->query("SELECT * FROM interns ORDER BY id DESC");
}

$interns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-4">

  <!-- TITRE -->
  <h1 class="text-center fw-bold text-primary mb-4">ADMINISTRATEUR</h1>

  <?= $msg ?>

  <!-- LIGNE TOTAL + BOUTONS -->
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">

    <!-- Total stagiaires -->
    <span class="badge bg-primary fs-6">
      Total stagiaires : <?= count($interns) ?>
    </span>

    <!-- Boutons Ajouter et Déconnexion -->
    <div>
      <a href="register.php" class="btn btn-success btn-sm me-2">
        <i class="bi bi-plus-circle"></i> Ajouter
      </a>

      <a href="login.php" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
    </div>

  </div>

  <!-- BARRE DE RECHERCHE -->
  <form method="GET" class="row g-2 mb-4">
    <div class="col-md-9">
      <input type="text" name="search" class="form-control"
             placeholder="Rechercher par nom, email ou filière"
             value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3 d-grid">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-search"></i> Rechercher
      </button>
    </div>
  </form>

  <!-- TABLEAU DES STAGIAIRES -->
  <div class="card shadow">
    <div class="card-body table-responsive">

      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Filière</th>
            <th>Niveau</th>
            <th>Date début</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
        <?php $count = 1; ?>
        <?php foreach ($interns as $i): ?>
          <tr>
            <td><?= $count ?></td>
            <td><?= $i['first_name']." ".$i['last_name'] ?></td>
            <td><?= $i['email'] ?></td>
            <td><span class="badge bg-info text-dark"><?= $i['track'] ?></span></td>
            <td><?= $i['level'] ?></td>
            <td><?= $i['start_date'] ?></td>
            <td>
              <a href="edit.php?id=<?= $i['id'] ?>" class="btn btn-warning btn-sm me-1">
                <i class="bi bi-pencil"></i> Modifier
              </a>
              <a href="admin.php?delete=<?= $i['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Supprimer ce stagiaire ?');">
                <i class="bi bi-trash"></i> Supprimer
              </a>
            </td>
          </tr>
        <?php $count++; endforeach; ?>
        </tbody>
      </table>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
