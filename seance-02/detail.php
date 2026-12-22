<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
// l'id vient de l'URL, on vérifie que c'est bien un nombre
$id = filter_var(champ($_GET, 'id'), FILTER_VALIDATE_INT);

$equipement = false;
if ($id !== false) {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();
}

// les prêts de cet équipement, le plus récent en premier
$prets = [];
if ($equipement) {
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
} else {
    http_response_code(404);
}

$titre = $equipement ? $equipement['reference'] : 'Introuvable';
$page = 'detail';
require __DIR__ . '/inc/header.php';
?>
    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
      <p class="alert alert-danger">Équipement introuvable.</p>
    <?php else: ?>
      <article class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h1 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
            <span class="badge text-bg-<?= COULEURS[$equipement['etat']] ?>"><?= e($equipement['etat']) ?></span>
          </div>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary mt-3" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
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
                  <form action="retour.php" method="post">
                    <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                    <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
                  </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
