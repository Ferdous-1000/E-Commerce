<?php
/*
 * Base Controller
 * Loads the models and renders views cleanly
 */
class Controller {
    // Load Model File and Instantiate it
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    // Load View File, injecting the data array safely
    public function view($view, $data = []) {
        // Look if structural file template exists
        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            // Render a fallback error message if view path is invalid
            require_once '../app/views/errors/404.php';
        }
    }
}