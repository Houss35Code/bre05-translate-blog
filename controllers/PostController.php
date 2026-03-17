<?php

class PostController extends AbstractController
{
    public function list(): void
    {
        $manager = new PostManager();
        $posts = $manager->findAll();
        
        $this->render("posts", [
            "posts" => $posts
        ]);
    }
}