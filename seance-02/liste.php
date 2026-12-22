<!DOCTYPE html>
<html lang="fr">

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
              <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">
    <div class="page-header d-flex justify-content-between align-items-center">
      <h1 class="h2 mb-0">Équipements</h1>
      <a class="btn btn-primary" href="formulaire.php">Emprunter</a>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th scope="col">Référence</th>
            <th scope="col">Désignation</th>
            <th scope="col">État</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>VP-001</td>
            <td>Vidéoprojecteur</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?ref=VP-001">Voir</a></td>
          </tr>
          <tr>
            <td>PC-014</td>
            <td>Ordinateur portable</td>
            <td><span class="badge text-bg-warning">Prêté</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?ref=PC-014">Voir</a></td>
          </tr>
          <tr>
            <td>CAM-003</td>
            <td>Caméra HD</td>
            <td><span class="badge text-bg-danger">En panne</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?ref=CAM-003">Voir</a></td>
          </tr>
          <tr>
            <td>AUD-007</td>
            <td>Micro sans fil</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?ref=AUD-007">Voir</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="border-top mt-5 py-4 text-center text-muted small">
    <div class="container">© 2026 ITUniversity</div>
  </footer>

  <script src="script/theme-toggler.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>