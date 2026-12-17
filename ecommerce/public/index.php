<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
require __DIR__ . '/../app/controllers/LayoutController.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::route('/', function () {
    $nouveautes = [];
    foreach (liste_categories() as $c) {
        $nouveautes[$c['id']] = derniers_produits($c['id'], 3);
    }
    LayoutController::page('home', ['titre' => 'Accueil', 'nouveautes' => $nouveautes]);
});

Flight::route('/produits', function () {
    LayoutController::page('produits', [
        'titre' => 'Tous les produits',
        'produits' => tous_les_produits(),
        'active' => null,
    ]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $noms = array_column(liste_categories(), 'nom', 'id');
    if (!isset($noms[$id])) {
        Flight::notFound();
        return;
    }
    LayoutController::page('produits', [
        'titre' => $noms[$id],
        'produits' => produits_par_categorie((int) $id),
        'active' => (int) $id,
    ]);
});
Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    LayoutController::page('fiche', [
        'titre' => $produit['nom'],
        'produit' => $produit,
        'autres' => produits_similaires((int) $id, (int) $produit['categorie_id'], 3),
    ]);
});
Flight::start();
