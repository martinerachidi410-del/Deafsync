<?php
session_start();

$msg = "";

// IDENTIFIANTS FIXES
$ADMIN_EMAIL = "admin@deafsync.com";
$ADMIN_PASSWORD = "Admin12";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // REGLE DU MOT DE PASSE
    if (!preg_match('/^[A-Z][a-z0-9]{5,}$/', $password)) {
        $msg = '<div class="alert alert-warning">
                  Le mot de passe doit commencer par une majuscule et contenir des minuscules et chiffres (min 6 caractères).
                </div>';
    }
    else if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASSWORD) {

        $_SESSION['admin'] = true;
        header("Location: admin.php?login=success");
        exit;

    } else {
        $msg = '<div class="alert alert-danger">
                  Email ou mot de passe incorrect.
                </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
  <div class="col-md-4">

    <div class="card shadow">
      <div class="card-body">
        <h4 class="text-center mb-4">Connexion Administrateur</h4>

        <?= $msg ?>

        <form method="POST">
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            Connexion
          </button>
        </form>

      </div>
    </div>

  </div>
</div>

</body>
</html>
