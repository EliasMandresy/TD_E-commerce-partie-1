<?php

Flight::route('/', function () {
    
    LayoutController::page('home', [
        'titre' => 'Accueil',
        'categories' => $cats 
    ]);
});

?>