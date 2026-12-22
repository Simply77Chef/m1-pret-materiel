<?php
require __DIR__ . '/inc/db.php';

// on modifie la base, donc seulement en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}

$pdo = connecter();
$id = filter_var(champ($_POST, 'pret'), FILTER_VALIDATE_INT);

$requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
$requete->execute([$id]);
$equipement = $requete->fetchColumn();

if ($equipement === false) {
    http_response_code(404);
    exit('Aucun prêt en cours avec cet identifiant');
}

// les deux mises à jour ensemble, ou aucune
$pdo->beginTransaction();
try {
    $maj = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $maj->execute([date('Y-m-d'), $id]);
    $maj = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $maj->execute([$equipement]);
    $pdo->commit();
} catch (PDOException $erreur) {
    $pdo->rollBack();
    throw $erreur;
}

header('Location: detail.php?id=' . (int) $equipement);
exit;
