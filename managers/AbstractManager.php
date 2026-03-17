<?php

abstract class AbstractManager
{
    protected PDO $db;

    public function __construct()
    {
        $host = "localhost";
        $dbName = "houssounihalifa_translate_blog";
        $username = "root";
        $password = ""; // À vérifier (souvent vide sur Windows/XAMPP, 'root' sur Mac/MAMP)

        $this->db = new PDO(
            "mysql:host=$host;dbname=$dbName;charset=utf8",
            $username,
            $password
        );
    }
}