<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Plateforme d'inscription pour stagiaire</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="min-vh-100">

<!-- IMAGE FLOUTÉE -->
<div class="position-fixed top-0 start-0 w-100 h-100"
     style="background: url('assets/images/bg.jpg') center/cover no-repeat;
            filter: blur(6px);
            transform: scale(1.1);
            z-index: -2;">
</div>

<!-- OVERLAY SOMBRE -->
<div class="position-fixed top-0 start-0 w-100 h-100 bg-dark opacity-50"
     style="z-index: -1;">
</div>

<!-- CONTENU -->
<div class="min-vh-100 d-flex align-items-center justify-content-center text-white text-center">
  <div>
    <h1 class="display-4 fw-bold mb-4">
      Plateforme d'inscription pour stagiaire
    </h1>

    <a href="register.php" class="btn btn-primary btn-lg rounded-pill px-5">
      S'inscrire
    </a>
  </div>
</div>

</body>
</html>
