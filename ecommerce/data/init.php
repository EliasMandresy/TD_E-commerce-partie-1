<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/shop.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$pdo->exec('PRAGMA foreign_keys = OFF');
$tables = [
    'produit',
    'categorie',
];
foreach ($tables as $t) {
    $pdo->exec("DROP TABLE IF EXISTS $t");
}
$pdo->exec('PRAGMA foreign_keys = ON');


$pdo->exec('CREATE TABLE categorie ( 
id          INTEGER PRIMARY KEY AUTOINCREMENT, 
nom         TEXT NOT NULL, 
description TEXT, 
image       TEXT 
)');

$st = $pdo->prepare('INSERT INTO categorie (nom, description, image) VALUES  (?,?,?)');
$st->execute(['Femmes', 'Des détails soignés, du jour au soir.', 'women-01.jpg']);
$st->execute(['Hommes', 'Des basiques solides et quelques audaces.', 'men-02.jpg']);
$st->execute(['Enfants', 'Confortable, résistant, prêt pour la récré.', 'kid-01.jpg']);
$st->execute(['Accessoires', 'Sacs, casquettes et petits détails.', 'baner-right-image-04.jpg']);

$pdo->exec('CREATE TABLE produit (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nom          TEXT NOT NULL,
  prix         REAL,
  description  TEXT,
  photo        TEXT,
  categorie_id INTEGER REFERENCES categorie(id)
)');

$produits = [
    ['New Green Jacket', 75, 'Veste verte, coupe droite.', 'women-01.jpg', 1],
    ['Classic Dress', 45, 'Robe simple, du jour au soir.', 'women-02.jpg', 1],
    ['Spring Collection', 130, 'Ensemble de printemps.', 'women-03.jpg', 1],
    ['Classic Spring', 120, 'Tenue de printemps.', 'men-01.jpg', 2],
    ['Air Force 1 X', 90, 'Basket basse blanche, talon et semelle noirs.', 'men-02.jpg', 2],
    ["Love Nana '20", 150, 'Sweat à capuche.', 'men-03.jpg', 2],
    ['School Collection', 80, "Tenue d'école.", 'kid-01.jpg', 3],
    ['Summer Cap', 12, "Casquette d'été.", 'kid-02.jpg', 3],
    ['Classic Kid', 30, 'Tenue enfant, résistante.', 'kid-03.jpg', 3],
];

$st = $pdo->prepare('INSERT INTO produit (nom, prix, description, photo, categorie_id) VALUES (?,?,?,?,?)');
foreach ($produits as [$nom, $prix, $desc, $image, $cat]) {
    $st->execute([$nom, $prix, $desc, 'assets/images/' . $image, $cat]);
}

echo "Base créée avec succès : database/shop.db\n";
