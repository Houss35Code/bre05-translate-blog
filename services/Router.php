<?php

class Router
{
    public function handleRequest(array $get): void
    {
        // ÉTAPE 3.1 : Logique des routes
        if (isset($get['route']) && $get['route'] === 'posts') {
            $controller = new PostController();
            $controller->list();
        } 
        elseif (isset($get['route']) && $get['route'] === 'categories') {
            $controller = new CategoryController();
            $controller->list();
        } 
        else {
            // Route par défaut (Page des catégories)
            $controller = new CategoryController();
            $controller->list();
        }
    }
}