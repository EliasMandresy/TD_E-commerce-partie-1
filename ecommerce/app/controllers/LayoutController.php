<?php

class LayoutController
{
    public static function page(string $vue, array $donnees = []): void
    {
        $donnees['categories'] = liste_categories();

        Flight::render('partials/header', $donnees, 'header');
        Flight::render('partials/footer', $donnees, 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
    }
}
