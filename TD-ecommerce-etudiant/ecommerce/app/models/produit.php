<?php

function fiche_produit(int $id): ?array
{
    $requete = Flight::db()->prepare(
        'SELECT id, nom, prix, description, note, photo, categorie_id
         FROM produit
         WHERE id = :id'
    );
    $requete->execute(['id' => $id]);

    $produit = $requete->fetch();

    return $produit === false ? null : $produit;
}
