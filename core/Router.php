<?php
/*
 * Core App Router Class
 * Parses URLs & loads controllers/methods
 * URL FORMAT - /controller/method/params (e.g., /products/show/5)
 */
class Router {
    protected $currentController = 'PagesController'; // Default controller if no URL is provided
    protected $currentMethod = 'index';               // Default action method
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // 1. Look in controllers folder for the first segment of the URL
        if (isset($url[0]) && file_exists('../app/controllers/' . ucwords($url[0]) . 'Controller.php')) {
            $this->currentController = ucwords($url[0]) . 'Controller';
            unset($url[0]);
        }

        // 2. Require and instantiate the targeted controller class
        require_once '../app/controllers/' . $this->currentController . '.php';
        $this->currentController = new $this->currentController;

        // 3. Look at the second segment of the URL for a matching method name
        if (isset($url[1])) {
            if (method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // 4. Gather any remaining URL fragments as parameters
        $this->params = $url ? array_values($url) : [];

        // 5. Fire the controller method while passing the parameters array cleanly
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    // Helper to sanitize, strip trailing slashes, and explode the URL string into an array
    public function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}