<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/shop.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$pdo->exec('PRAGMA foreign_keys = OFF');
$tables = [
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


echo "Base créée avec succès : database/shop.db\n";