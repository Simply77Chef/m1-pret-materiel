<p><a href="<?= url('/equipements') ?>">← Retour à la liste</a></p>

<article class="card mb-4">
  <div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h1 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
      <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </div>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary mt-3" href="<?= url('/prets/nouveau') ?>?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
    <?php endif; ?>
  </div>
</article>

<section>
  <h2 class="h5">Historique des prêts</h2>
  <?php if (!$prets): ?>
    <p>Aucun prêt.</p>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($prets as $pret): ?>
        <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
          <span>
            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?> (prévu)
            <?php if ($pret['date_retour_effective']): ?>
              · rendu le <?= e($pret['date_retour_effective']) ?>
            <?php endif; ?>
          </span>
          <?php if (!$pret['date_retour_effective']): ?>
            <form action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post">
              <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
