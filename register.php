<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inscription Stagiaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php
require_once "db.php";


$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO interns 
    (first_name,last_name,email,phone,track,level,start_date)
    VALUES(?,?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['track'],
        $_POST['level'],
        $_POST['start_date'] ?: null
    ]);

    $msg = $ok ? '<div class="alert alert-success">Inscription réussie !</div>'
               : '<div class="alert alert-danger">Erreur lors de l\'inscription.</div>';
}
?>


<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-body">
            <?= $msg ?>

          <h3 class="card-title text-center mb-4">Inscription Stagiaire</h3>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Prénom</label>
              <input type="text" name="first_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Nom</label>
              <input type="text" name="last_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Téléphone</label>
              <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Filière</label>
              <input type="text" name="track" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Niveau</label>
              <input type="text" name="level" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Date de début</label>
              <input type="date" name="start_date" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
