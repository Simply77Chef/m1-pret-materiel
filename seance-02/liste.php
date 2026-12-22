<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = champ($_GET, 'q');

// sans recherche on affiche tout, sinon on filtre sur la désignation
if ($q === '') {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
} else {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(['%' . $q . '%']);
    $equipements = $requete->fetchAll();
}

$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="h3 mb-3">Équipements</h1>

    <form class="row g-2 mb-3" action="liste.php" method="get" role="search">
      <div class="col">
        <label class="visually-hidden" for="q">Désignation</label>
        <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
      </div>
      <div class="col-auto">
        <button class="btn btn-primary" type="submit">Rechercher</button>
      </div>
    </form>

    <?php if (!$equipements): ?>
      <p class="alert alert-info">Aucun équipement</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm table-striped table-hover align-middle small">
          <thead>
            <tr>
              <th scope="col">Référence</th>
              <th scope="col">Désignation</th>
              <th scope="col">État</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge text-bg-<?= COULEURS[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
