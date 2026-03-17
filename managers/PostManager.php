<?php

class PostManager extends AbstractManager
{
    public function findAll(): array
    {
        $lang = $_SESSION['lang'] ?? 'fr';
        $posts = [];

        // La requête avec jointure pour récupérer l'article ET sa catégorie
        $query = $this->db->prepare("
            SELECT 
                p.id AS post_id, 
                p.title_$lang AS post_title, 
                p.excerpt_$lang AS post_excerpt, 
                p.content_$lang AS post_content,
                c.id AS cat_id, 
                c.title_$lang AS cat_title, 
                c.description_$lang AS cat_description
            FROM posts p
            JOIN categories c ON p.category_id = c.id
        ");
        
        $query->execute();
        $data = $query->fetchAll(PDO::FETCH_ASSOC);

        foreach ($data as $row) {
            // Création de l'objet Category pour l'article
            $category = new Category($row['cat_title'], $row['cat_description']);
            $category->setId($row['cat_id']);

            // Création de l'objet Post (on lui passe l'objet Category)
            $post = new Post(
                $row['post_title'], 
                $row['post_excerpt'], 
                $row['post_content'], 
                $category
            );
            $post->setId($row['post_id']);

            $posts[] = $post;
        }

        return $posts;
    }
}