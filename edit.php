<?php
require_once "db.php";

$msg = "";

// Vérifier si l'id est passé
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];

// Si le formulaire est soumis, mettre à jour le stagiaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE interns SET first_name=?, last_name=?, email=?, phone=?, track=?, level=?, start_date=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['track'],
        $_POST['level'],
        $_POST['start_date'] ?: null,
        $id
    ]);
    header("Location: admin.php?updated=1");
    exit;
}

// Récupérer les infos du stagiaire
$stmt = $pdo->prepare("SELECT * FROM interns WHERE id=?");
$stmt->execute([$id]);
$intern = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$intern) {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Stagiaire</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width:600px;">
        <div class="card-body">
            <h4 class="card-title text-center mb-4 text-primary">Modifier Stagiaire</h4>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="first_name" class="form-control" value="<?= $intern['first_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="last_name" class="form-control" value="<?= $intern['last_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $intern['email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-control" value="<?= $intern['phone'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Filière</label>
                    <input type="text" name="track" class="form-control" value="<?= $intern['track'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Niveau</label>
                    <input type="text" name="level" class="form-control" value="<?= $intern['level'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date de début</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $intern['start_date'] ?>">
                </div>

                <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
                <a href="admin.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
