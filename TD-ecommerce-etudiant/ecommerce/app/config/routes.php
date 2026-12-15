<?php

use App\Controllers\ProduitController;

$produitController = new ProduitController();

Flight::route('/', [$produitController, 'index']);
Flight::route('/produit/@id:[0-9]+', [$produitController, 'show']);