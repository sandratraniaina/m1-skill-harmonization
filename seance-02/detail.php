<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$rawId = $_GET['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$errorMessage = null;
$equipement = null;
$prets = [];
$etat = '';
$badgeClass = 'text-bg-secondary';
$pageTitle = 'Équipement introuvable | Prêt de matériel';

$badges = [
  'Disponible' => 'text-bg-success',
  'Prêté'      => 'text-bg-warning',
  'En panne'   => 'text-bg-danger',
];

if ($id === false) {
  http_response_code(404);
  $errorMessage = "Identifiant d'équipement invalide.";
} else {
  $stmtEq = $pdo->prepare(
    'SELECT id, reference, designation, etat FROM equipements WHERE id = ?'
  );
  $stmtEq->execute([$id]);
  $equipement = $stmtEq->fetch();

  if (!$equipement) {
    http_response_code(404);
    $errorMessage = "Aucun équipement trouvé.";
  } else {
    $stmtPrets = $pdo->prepare(
      'SELECT emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques
             FROM prets
             WHERE equipement_id = ?
             ORDER BY date_sortie DESC, id DESC'
    );
    $stmtPrets->execute([$id]);
    $prets = $stmtPrets->fetchAll();

    $etat = (string) $equipement['etat'];
    $badgeClass = $badges[$etat] ?? 'text-bg-secondary';
    $pageTitle = e($equipement['reference']) . ' | Prêt de matériel';
  }
}

$activePage = 'liste';
?>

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
    <div class="mb-3">
      <a href="liste.php" class="link-secondary text-decoration-none">← Retour à la liste</a>
    </div>

    <?php if ($errorMessage !== null): ?>
      <div class="alert alert-danger" role="alert">
        <?= e($errorMessage) ?>
      </div>
    <?php else: ?>
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
            <h1 class="h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
            <span class="badge <?= e($badgeClass) ?>"><?= e($etat) ?></span>
          </div>

          <p class="text-muted mb-3">Salle B12 · acheté en 2023</p>

          <?php if ($etat === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <section aria-labelledby="titre-historique">
        <h2 id="titre-historique" class="h5 mb-2">Historique des prêts</h2>
        <?php if (!$prets): ?>
          <p class="text-muted mb-0">Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
          <ul class="list-unstyled mb-0">
            <?php foreach ($prets as $pret): ?>
              <li>
                • <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                <?php if (!empty($pret['date_retour_effective'])): ?>
                  (retour effectif : <?= e($pret['date_retour_effective']) ?>)
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>

  <footer class="border-top mt-5 py-4 text-center text-muted small">
    <div class="container">© 2026 ITUniversity</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script/theme-toggler.js"></script>
</body>

</html>