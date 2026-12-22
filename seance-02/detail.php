<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="css/style.css" rel="stylesheet">

</head>

<body class="d-flex flex-column min-vh-100">
  <header class="sticky-top">
    <nav class="navbar navbar-expand-md bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal"
          aria-controls="navPrincipal" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipal">
          <ul class="navbar-nav ms-auto gap-md-2">
            <li>
              <button id="theme-switch" type="button" class="btn btn-outline-secondary">
                <i id="theme-icon" class="bi bi-sun-fill" aria-hidden="true"></i>
              </button>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="liste.phpindex.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.phpindex.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">
    <div class="mb-3">
      <a href="liste.php" class="link-secondary text-decoration-none">← Retour à la liste</a>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
          <h1 class="h4 mb-0">VP-001 · Vidéoprojecteur</h1>
          <span class="badge text-bg-success">Disponible</span>
        </div>

        <p class="text-muted mb-3">Salle B12 · acheté en 2023</p>

        <a href="formulaire.phpindex.php?ref=VP-001" class="btn btn-primary">Emprunter</a>
      </div>
    </div>

    <section aria-labelledby="titre-historique">
      <h2 id="titre-historique" class="h5 mb-2">Historique des prêts</h2>
      <ul class="list-unstyled mb-0">
        <li>• Rakoto · 12/11 → 14/11</li>
        <li>• Rasoa · 03/11 → 05/11</li>
      </ul>
    </section>
  </main>

  <footer class="border-top mt-5 py-4 text-center text-muted small">
    <div class="container">© 2026 ITUniversity</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script/theme-toggler.js"></script>
</body>

</html>