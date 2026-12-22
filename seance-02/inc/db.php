<?php
// le fichier SQLite et la couleur de la pastille pour chaque état
const DB_FILE = __DIR__ . '/../data/pret.sqlite';
const COULEURS = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

date_default_timezone_set('Indian/Antananarivo');

function connecter(): PDO
{
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// à utiliser avant d'afficher un texte, sinon on peut injecter du HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// récupère un champ de $_GET ou $_POST (vide s'il manque ou si c'est un tableau)
function champ(array $source, string $nom): string
{
    return isset($source[$nom]) && is_string($source[$nom]) ? trim($source[$nom]) : '';
}
