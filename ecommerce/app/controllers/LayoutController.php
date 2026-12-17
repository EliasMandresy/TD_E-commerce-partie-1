<?php

class LayoutController
{
    public static function page(string $vue, array $donnees = []): void
    {
        Flight::render('partials/header', $donnees, 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', [
            'titre' => $donnees['titre'] ?? 'Hexashop'
        ]);
    }
}