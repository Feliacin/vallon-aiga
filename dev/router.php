<?php
// Routeur pour le serveur PHP intégré (développement local uniquement).
// Reproduit les règles de réécriture du .htaccess, que `php -S` ne lit pas.
// Lancement depuis la racine du projet :  php -S localhost:8000 dev/router.php

$routes = [
    '/ethique'    => 'ethics.php',
    '/evenements' => 'events.php',
    '/accueil'    => 'home.php',
    '/mentions'   => 'legal.php',
    '/adherer'    => 'membership.php',
    '/services'   => 'services.php',
    '/alentours'  => 'surroundings.php',
];

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = dirname(__DIR__);

if (isset($routes[$path])) {
    chdir($root);
    require $root . '/' . $routes[$path];
    return true;
}

// Fichier existant (html, php, css, images…) : PHP le sert lui-même.
return false;
