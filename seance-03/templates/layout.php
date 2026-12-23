<?php
$chemin = chemin_courant();
$liens = ['/equipements' => 'Équipements', '/prets/nouveau' => 'Nouveau prêt'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"<?= $chemin === '/' ? ' aria-current="page"' : '' ?>><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <?php foreach ($liens as $adresse => $libelle): ?>
              <?php $actif = str_starts_with($chemin, $adresse); // /equipements/3 reste dans « Équipements » ?>
              <li class="nav-item">
                <a class="nav-link<?= $actif ? ' active' : '' ?>"<?= $actif ? ' aria-current="page"' : '' ?> href="<?= url($adresse) ?>"><?= e($libelle) ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <?php if ($message): ?>
      <p class="alert alert-success" role="status"><?= e($message) ?></p>
    <?php endif; ?>
<?= $contenu ?>
  </main>

  <footer class="container border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
