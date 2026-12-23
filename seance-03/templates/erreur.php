<h1 class="h3">Erreur <?= (int) $code ?></h1>
<p class="alert alert-danger"><?= e($explication) ?></p>
<a href="<?= url('/equipements') ?>">← Retour à la liste</a>
