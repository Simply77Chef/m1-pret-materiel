<?php
// seul fichier PHP visible depuis le navigateur
require __DIR__ . '/../src/config.php';
require RACINE . '/src/db.php';
require RACINE . '/src/helpers.php';
require RACINE . '/src/router.php';
require RACINE . '/src/actions.php';

session_start();

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), require RACINE . '/src/routes.php');
