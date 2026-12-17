<?php
function tous_les_produits(): array
{
    return Flight::db()->query('SELECT * FROM produit ORDER BY id')->fetchAll();
}

function produits_par_categorie(int $idCategorie): array
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}

function derniers_produits(int $idCategorie, int $limite): array
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $st->execute([$idCategorie, $limite]);
    return $st->fetchAll();
}