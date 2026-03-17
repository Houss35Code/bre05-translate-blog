<?php
session_start();

// On écoute le clic sur le sélecteur de langue
if (isset($_GET['lang'])) {
    if ($_GET['lang'] === 'fr' || $_GET['lang'] === 'en') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

// Langue par défaut
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr';
}

require_once "config/autoload.php";

$router = new Router();
$router->handleRequest($_GET);