<?php
// à utiliser avant d'afficher un texte, sinon on peut injecter du HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// champ de $_GET ou $_POST (vide s'il manque ou si c'est un tableau)
function champ(array $source, string $nom): string
{
    return isset($source[$nom]) && is_string($source[$nom]) ? trim($source[$nom]) : '';
}

// couleur de la pastille Bootstrap
function classe_etat(string $etat): string
{
    return ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'][$etat] ?? 'secondary';
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

// chemin demandé, sans les paramètres ni la barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return rtrim($chemin, '/') ?: '/';
}

// le gabarit est d'abord mis en tampon, puis placé dans la mise en page
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();

    // message de confirmation : on le lit puis on l'efface
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);

    require RACINE . '/templates/layout.php';
}

function message(string $texte): void
{
    $_SESSION['message'] = $texte;
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'explication' => $message], "Erreur $code");
    exit;
}
