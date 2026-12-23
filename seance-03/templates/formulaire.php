<h1 class="h3 mb-3">Nouveau prêt</h1>

<?php if ($erreurs): ?>
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form class="row g-3" action="<?= url('/prets/nouveau') ?>" method="post">
  <div class="col-12">
    <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
    <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($saisie['emprunteur']) ?>" required>
  </div>
  <div class="col-12">
    <label class="form-label" for="email">E-mail</label>
    <input class="form-control" type="email" id="email" name="email" value="<?= e($saisie['email']) ?>" required>
  </div>
  <div class="col-12">
    <label class="form-label" for="equipement">Équipement</label>
    <select class="form-select" id="equipement" name="equipement">
      <?php foreach ($disponibles as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>"<?= $saisie['equipement'] === (string) $eq['id'] ? ' selected' : '' ?>><?= e($eq['reference'] . ' · ' . $eq['designation']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="date_sortie">Date de sortie</label>
    <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($saisie['date_sortie']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="date_retour">Retour prévu</label>
    <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($saisie['date_retour']) ?>" required>
  </div>
  <div class="col-12">
    <label class="form-label" for="remarques">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
  </div>
</form>
