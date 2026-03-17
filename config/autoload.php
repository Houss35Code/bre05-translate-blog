<?php
/**
 * Système d'autoloading simple
 */
spl_autoload_register(function($className) {
    // Liste des dossiers où chercher les classes
    $folders = [
        "controllers",
        "managers",
        "models",
        "services"
    ];

    foreach ($folders as $folder) {
        $file = $folder . "/" . $className . ".php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});