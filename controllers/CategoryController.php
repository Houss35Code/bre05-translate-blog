<?php

class CategoryController extends AbstractController
{
    public function list(): void
    {
        // 1. On appelle le manager
        $manager = new CategoryManager();
        
        // 2. On récupère toutes les catégories (traduites selon la session)
        $categories = $manager->findAll();
        
        // 3. On envoie au template pour le var_dump
        $this->render("categories", [
            "categories" => $categories
        ]);
    }
}