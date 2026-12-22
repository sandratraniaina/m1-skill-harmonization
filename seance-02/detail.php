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
require __DIR__ . '/inc/header.php';
?>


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

  <?php if ($etat === 'Disponible'): ?>
    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
  <?php elseif ($etat === 'Prêté'): ?>
    <form action="retour.php" method="post" class="d-flex flex-wrap gap-2 align-items-center">
      <input type="hidden" name="equipement_id" value="<?= (int) $equipement['id'] ?>">
      <label for="date_retour_effective" class="visually-hidden">Date de retour</label>
      <input type="date" id="date_retour_effective" name="date_retour_effective"
        class="form-control form-control-sm w-auto" value="<?= e(date('Y-m-d')) ?>" required>
      <button type="submit" class="btn btn-success btn-sm">Enregistrer le retour</button>
    </form>
  <?php endif; ?>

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

<?php require __DIR__ . '/inc/footer.php'; ?>