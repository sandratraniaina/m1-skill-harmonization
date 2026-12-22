<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query(
  "SELECT id, reference, designation, etat FROM equipements ORDER BY reference"
)->fetchAll();

$errors = [];
$selectedId = isset($_GET['equipement_id']) ? (int) $_GET['equipement_id'] : 0;
$values = [
  'emprunteur'    => '',
  'email'         => '',
  'equipement_id' => $selectedId,
  'date_sortie'   => date('Y-m-d'),
  'date_retour_prevue'   => '',
  'remarques'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $values['emprunteur']    = trim((string) ($_POST['emprunteur'] ?? ''));
  $values['email']         = trim((string) ($_POST['email'] ?? ''));
  $values['equipement_id'] = (int) ($_POST['equipement_id'] ?? 0);
  $values['date_sortie']   = trim((string) ($_POST['date_sortie'] ?? ''));
  $values['date_retour_prevue']   = trim((string) ($_POST['date_retour_prevue'] ?? ''));
  $values['remarques']     = trim((string) ($_POST['remarques'] ?? ''));

  if ($values['emprunteur'] === '') {
    $errors[] = "Le nom de l'emprunteur est obligatoire.";
  }
  if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'adresse e-mail n'est pas valide.";
  }

  $dSortie = DateTimeImmutable::createFromFormat('Y-m-d', $values['date_sortie']);
  $dRetour = DateTimeImmutable::createFromFormat('Y-m-d', $values['date_retour_prevue']);
  if (!$dSortie || $dSortie->format('Y-m-d') !== $values['date_sortie']) {
    $errors[] = "La date de sortie est invalide.";
  }
  if (!$dRetour || $dRetour->format('Y-m-d') !== $values['date_retour_prevue']) {
    $errors[] = "La date de retour prévue est invalide.";
  }
  if ($dSortie && $dRetour && $dRetour < $dSortie) {
    $errors[] = "La date de retour prévue doit être postérieure ou égale à la date de sortie.";
  }

  $stmtEq = $pdo->prepare('SELECT id, etat FROM equipements WHERE id = ?');
  $stmtEq->execute([$values['equipement_id']]);
  $eq = $stmtEq->fetch();

  if (!$eq) {
    $errors[] = "L'équipement sélectionné est introuvable.";
  } elseif ($eq['etat'] !== 'Disponible') {
    $errors[] = "Cet équipement n'est pas disponible (état actuel : " . $eq['etat'] . ").";
  }

  if (!$errors) {
    try {
      $pdo->beginTransaction();

      $stmtInsert = $pdo->prepare(
        'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
      );
      $stmtInsert->execute([
        $values['equipement_id'],
        $values['emprunteur'],
        $values['email'],
        $values['date_sortie'],
        $values['date_retour_prevue'],
        $values['remarques'] !== '' ? $values['remarques'] : null,
      ]);

      $stmtUpdate = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
      $stmtUpdate->execute([$values['equipement_id']]);

      $pdo->commit();

      header('Location: detail.php?id=' . $values['equipement_id'] . '&created=1', true, 303);
      exit;
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) {
        $pdo->rollBack();
      }
      $errors[] = "Erreur lors de l'enregistrement du prêt: " . $e;
    }
  }
}

$pageTitle = 'Nouveau prêt | Prêt de matériel';
$activePage = 'formulaire';
?>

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
              <a class="nav-link" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">
    <h1 class="h2 page-header">Nouveau prêt</h1>

    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post" class="row g-3">
      <div class="col-12">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control"
          value="<?= e($values['emprunteur']) ?>" required>
      </div>

      <div class="col-12">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control"
          value="<?= e($values['email']) ?>" required>
      </div>

      <div class="col-12">
        <label for="equipement_id" class="form-label">Équipement</label>
        <select id="equipement_id" name="equipement_id" class="form-select">
          <?php foreach ($equipements as $eq): ?>
            <?php if ($eq['etat'] == 'Disponible') { ?>
              <?php $id = (int) $eq['id']; ?>
              <option value="<?= $id ?>" <?= $values['equipement_id'] === $id ? ' selected' : '' ?>>
                <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?> (<?= e($eq['etat']) ?>)
              </option>
            <?php } ?>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" class="form-control"
          value="<?= e($values['date_sortie']) ?>" required>
      </div>

      <div class="col-md-6">
        <label for="date_retour_prevue" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour_prevue" name="date_retour_prevue" class="form-control"
          value="<?= e($values['date_retour_prevue']) ?>" required>
      </div>

      <div class="col-12">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($values['remarques']) ?></textarea>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
      </div>
    </form>
  </main>

  <footer class="border-top mt-5 py-4 text-center text-muted small">
    <div class="container">© 2026 ITUniversity</div>
  </footer>

  <script src="script/theme-toggler.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>