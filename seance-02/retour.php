<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: liste.php', true, 303);
  exit;
}

$pdo = connecter();

$equipementId = filter_var(
  $_POST['equipement_id'] ?? '',
  FILTER_VALIDATE_INT,
  ['options' => ['min_range' => 1]]
);

$rawDateRetour = trim((string) ($_POST['date_retour_effective'] ?? date('Y-m-d')));
$parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $rawDateRetour);
$dateValid = $parsedDate && $parsedDate->format('Y-m-d') === $rawDateRetour;

$etatRetour = 'Disponible';
$statusCode = 200;
$errorMessage = null;
$backHref = 'liste.php';
$backLabel = '← Retour à la liste';

if ($equipementId === false) {
  $statusCode = 400;
  $errorMessage = "Identifiant d'équipement invalide pour le retour.";
} elseif (!$dateValid) {
  $statusCode = 400;
  $errorMessage = "La date de retour effective est invalide.";
  $backHref = 'detail.php?id=' . $equipementId;
  $backLabel = '← Retour au détail';
} else {
  $backHref = 'detail.php?id=' . $equipementId;
  $backLabel = '← Retour au détail';

  try {
    $pdo->beginTransaction();

    $stmtEq = $pdo->prepare('SELECT id, etat FROM equipements WHERE id = ?');
    $stmtEq->execute([$equipementId]);
    $eq = $stmtEq->fetch();

    if (!$eq) {
      $pdo->rollBack();
      $statusCode = 404;
      $errorMessage = 'Équipement introuvable.';
      $backHref = 'liste.php';
      $backLabel = '← Retour à la liste';
    } else {
      $stmtPret = $pdo->prepare(
        'SELECT id, date_sortie FROM prets
         WHERE equipement_id = ? AND date_retour_effective IS NULL
         ORDER BY id DESC LIMIT 1'
      );
      $stmtPret->execute([$equipementId]);
      $pretOuvert = $stmtPret->fetch();

      if (!$pretOuvert) {
        $pdo->rollBack();
        $statusCode = 409;
        $errorMessage = "Aucun prêt en cours à clôturer pour cet équipement.";
      } else {
        $dateSortie = DateTimeImmutable::createFromFormat('Y-m-d', (string) $pretOuvert['date_sortie']);
        if ($dateSortie && $parsedDate < $dateSortie) {
          $pdo->rollBack();
          $statusCode = 400;
          $errorMessage = "La date de retour effective ne peut pas être antérieure à la date de sortie (" . $pretOuvert['date_sortie'] . ").";
        } else {
          $stmtUpdatePret = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = ? WHERE id = ?'
          );
          $stmtUpdatePret->execute([$rawDateRetour, (int) $pretOuvert['id']]);

          $stmtUpdateEq = $pdo->prepare(
            'UPDATE equipements SET etat = ? WHERE id = ?'
          );
          $stmtUpdateEq->execute([$etatRetour, $equipementId]);

          $pdo->commit();

          header('Location: detail.php?id=' . $equipementId . '&returned=1', true, 303);
          exit;
        }
      }
    }
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }
    $statusCode = 500;
    $errorMessage = "Impossible d'enregistrer le retour : " . $e->getMessage();
  }
}

http_response_code($statusCode);
$pageTitle = 'Retour de prêt | Prêt de matériel';
$activePage = 'liste';
require __DIR__ . '/inc/header.php';
?>

<div class="alert alert-danger" role="alert">
  <?= e($errorMessage) ?>
</div>
<a class="btn btn-outline-secondary" href="<?= e($backHref) ?>"><?= e($backLabel) ?></a>

<?php require __DIR__ . '/inc/footer.php'; ?>