<?php
namespace App\Controllers;

use Flight;

class ProduitController
{
    public function index(): void
    {
        page('home', ['titre' => 'Accueil']);
    }

    public function show(string $id): void
    {
        $produit = \fiche_produit((int) $id);
        if ($produit === null) {
            Flight::notFound();
            return;
        }

        $photo = basename((string) ($produit['photo'] ?? ''));
        $cheminPhoto = rtrim(Flight::get('project.public_path'), DIRECTORY_SEPARATOR)
            . '/assets/images/' . $photo;
        $imagesParCategorie = [
            1 => 'men-01.jpg',
            2 => 'women-01.jpg',
            3 => 'kid-01.jpg',
        ];
        $photoParDefaut = $imagesParCategorie[(int) $produit['categorie_id']] ?? 'single-product-01.jpg';
        $produit['photo_url'] = $photo !== '' && is_file($cheminPhoto)
            ? '/assets/images/' . rawurlencode($photo)
            : '/assets/images/' . $photoParDefaut;

        page('fiche', [
            'titre' => $produit['nom'],
            'produit' => $produit,
        ]);
    }
}
