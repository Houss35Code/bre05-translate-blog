<?php

abstract class AbstractController
{
    /**
     * Affiche un template et lui passe des données
     */
    protected function render(string $template, array $data = []): void
    {
        extract($data);
        
        // Au lieu d'inclure juste le template, on inclut le layout 
        // qui se chargera d'inclure le $template à l'intérieur
        require_once "templates/layout.phtml";
    }
}