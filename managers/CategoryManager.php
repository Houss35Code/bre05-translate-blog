<?php

class CategoryManager extends AbstractManager
{
    public function findAll(): array
    {
        $lang = $_SESSION['lang'] ?? 'fr';
        $categories = [];

        // On utilise l'alias "AS" pour que l'objet PHP reçoive toujours "title"
        $query = $this->db->prepare("
            SELECT id, title_$lang AS title, description_$lang AS description 
            FROM categories
        ");
        $query->execute();
        $data = $query->fetchAll(PDO::FETCH_ASSOC);

        foreach ($data as $row) {
            $category = new Category($row['title'], $row['description']);
            $category->setId($row['id']);
            $categories[] = $category;
        }

        return $categories;
    }
}