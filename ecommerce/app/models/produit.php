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
function fiche_produit(int $id): ?array
{
    $st = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p
         JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function produits_similaires(int $id, int $categorieId, int $limite): array
{
    $st = Flight::db()->prepare(
        'SELECT * FROM produit WHERE id != ?
         ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?'
    );
    $st->execute([$id, $categorieId, $limite]);
    return $st->fetchAll();
}

