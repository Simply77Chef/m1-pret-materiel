<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$page = 'index';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="h3">Accueil</h1>
    <p>Gestion du prêt de matériel de l'ITUniversity.</p>
    <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
<?php require __DIR__ . '/inc/footer.php'; ?>
