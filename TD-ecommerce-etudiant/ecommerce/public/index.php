<?php
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';
Flight::set('flight.views.path', $config['views_path']);
Flight::set('project.public_path', $config['public_path']);

function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

Flight::register('db', 'PDO', [$config['db_dsn']], static function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

require_once __DIR__ . '/../app/models/produit.php';
require_once __DIR__ . '/../app/Controllers/ProduitController.php';
require_once __DIR__ . '/../app/config/routes.php';

Flight::start();
