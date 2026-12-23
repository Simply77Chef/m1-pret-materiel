<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = champ($_GET, 'q');

    if ($q === '') {
        $equipements = connecter()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    } else {
        $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
        $requete->execute(['%' . $q . '%']);
        $equipements = $requete->fetchAll();
    }

    vue('liste', ['q' => $q, 'equipements' => $equipements], 'Équipements');
}

function action_detail(int $id): void
{
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);

    vue('detail', ['equipement' => $equipement, 'prets' => $requete->fetchAll()], $equipement['reference']);
}

function saisie_pret(array $source): array
{
    $saisie = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $nom) {
        $saisie[$nom] = champ($source, $nom);
    }
    return $saisie;
}

// sert à l'affichage normal et au réaffichage après une erreur
function afficher_formulaire(array $saisie, array $erreurs = []): void
{
    $disponibles = connecter()->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    vue('formulaire', ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => $disponibles], 'Nouveau prêt');
}

function action_formulaire(): void
{
    // /prets/nouveau?equipement=3 présélectionne le matériel
    afficher_formulaire(saisie_pret(['equipement' => champ($_GET, 'equipement')]));
}

// refuse aussi les dates qui n'existent pas (31 février...)
function date_valide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

function erreurs_pret(array $saisie): array
{
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }
    if (!date_valide($saisie['date_sortie'])) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!date_valide($saisie['date_retour'])) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if (date_valide($saisie['date_sortie']) && date_valide($saisie['date_retour']) && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $requete = connecter()->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$saisie['equipement']]);
    if (!$requete->fetch()) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    return $erreurs;
}

function action_enregistrer(): void
{
    $saisie = saisie_pret($_POST);
    $erreurs = erreurs_pret($saisie);

    if ($erreurs) {
        afficher_formulaire($saisie, $erreurs);
        return;
    }

    $pdo = connecter();
    $pdo->beginTransaction();
    try {
        // le WHERE sur l'état empêche de prêter deux fois le même matériel
        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $maj->execute([$saisie['equipement']]);

        if ($maj->rowCount() !== 1) {
            $pdo->rollBack();
            afficher_formulaire($saisie, ["L'équipement choisi n'est pas disponible."]);
            return;
        }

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
    } catch (PDOException $erreur) {
        $pdo->rollBack();
        throw $erreur;
    }

    message('Prêt enregistré');
    rediriger('/equipements/' . (int) $saisie['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
    $requete->execute([$id]);
    $equipement = $requete->fetchColumn();

    if ($equipement === false) {
        erreur(404, 'Aucun prêt en cours avec cet identifiant.');
    }

    // les deux mises à jour ensemble, ou aucune
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?')->execute([date('Y-m-d'), $id]);
        $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([$equipement]);
        $pdo->commit();
    } catch (PDOException $erreur) {
        $pdo->rollBack();
        throw $erreur;
    }

    message('Retour enregistré');
    rediriger('/equipements/' . (int) $equipement);
}
