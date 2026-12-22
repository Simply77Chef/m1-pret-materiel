<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$post = $_SERVER['REQUEST_METHOD'] === 'POST';

// on garde ce qui a été tapé pour le réafficher en cas d'erreur
$saisie = [];
foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $nom) {
    $saisie[$nom] = champ($_POST, $nom);
}
if (!$post) {
    $saisie['equipement'] = champ($_GET, 'equipement');
}

// refuse aussi les dates qui n'existent pas (31 février...)
function dateValide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

if ($post) {
    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }
    if (!dateValide($saisie['date_sortie'])) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!dateValide($saisie['date_retour'])) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    // en AAAA-MM-JJ on peut comparer les dates comme du texte
    if (dateValide($saisie['date_sortie']) && dateValide($saisie['date_retour']) && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$saisie['equipement']]);
    if (!$requete->fetch()) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    if (!$erreurs) {
        $pdo->beginTransaction();
        try {
            // le WHERE sur l'état empêche de prêter deux fois le même matériel
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([$saisie['equipement']]);

            if ($maj->rowCount() === 1) {
                $ajout = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
                $ajout->execute([
                    $saisie['equipement'],
                    $saisie['emprunteur'],
                    $saisie['email'],
                    $saisie['date_sortie'],
                    $saisie['date_retour'],
                    $saisie['remarques'] === '' ? null : $saisie['remarques'],
                ]);
                $pdo->commit();
                header('Location: detail.php?id=' . (int) $saisie['equipement']);
                exit;
            }

            $pdo->rollBack();
            $erreurs[] = "L'équipement choisi n'est pas disponible.";
        } catch (PDOException $erreur) {
            $pdo->rollBack();
            throw $erreur;
        }
    }
}

$disponibles = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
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

    <form class="row g-3" action="formulaire.php" method="post">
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
<?php require __DIR__ . '/inc/footer.php'; ?>
