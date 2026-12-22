<?php
// chaque page doit définir $titre et $page avant d'inclure ce fichier
$liens = ['liste' => 'Équipements', 'formulaire' => 'Nouveau prêt'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="index.php"<?= $page === 'index' ? ' aria-current="page"' : '' ?>>Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <?php foreach ($liens as $cle => $libelle): ?>
              <li class="nav-item">
                <a class="nav-link<?= $page === $cle ? ' active' : '' ?>"<?= $page === $cle ? ' aria-current="page"' : '' ?> href="<?= $cle ?>.php"><?= e($libelle) ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
