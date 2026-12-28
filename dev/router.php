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

// Site Kpsens : mêmes règles que kpsens/.htaccess
$kpsens = ['association', 'activites', 'realisations', 'boite-a-outils', 'mentions', 'blog'];

if (preg_match('#^/kpsens/([a-z-]+)$#', $path, $m) && in_array($m[1], $kpsens, true)) {
    chdir($root . '/kpsens');
    require $root . '/kpsens/' . $m[1] . '.php';
    return true;
}

if (preg_match('#^/kpsens/blog/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    chdir($root . '/kpsens');
    require $root . '/kpsens/article.php';
    return true;
}

// Fichier existant (html, php, css, images…) : PHP le sert lui-même.
return false;
