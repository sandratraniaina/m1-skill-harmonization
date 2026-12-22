<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$badges = [
  'Disponible' => 'text-bg-success',
  'Prêté'      => 'text-bg-warning',
  'En panne'   => 'text-bg-danger',
];

$q = trim((string) ($_GET['q'] ?? ''));
$stmt = $pdo->prepare(
  'SELECT id, reference, designation, etat FROM equipements WHERE designation LIKE ? ORDER BY reference'
);
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();


require __DIR__ . '/inc/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
  <h1 class="h2 mb-0">Équipements</h1>
  <a class="btn btn-primary" href="formulaire.php">Emprunter</a>
</div>

<div class="table-responsive">
  <form method="get" class="mb-3"><input type="search" name="q" value="<?= e($q) ?>"></form>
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
      <?php if (!empty($equipements)): ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge <?= $badges[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="4" class="text-center text-body-secondary py-4">
            Aucun équipement .
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>