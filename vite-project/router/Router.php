<?php

class Router {

    public static function resolver() {
        $URI = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

        $routes = require  '../router/route.web.php';

        if (array_key_exists($URI, $routes)) {
            $viewFile = $routes[$URI]['view'];

            if (file_exists($viewFile)) {
                require $viewFile;
            } else {
                echo "Vue introuvable : $viewFile";
            }
        } else {
            http_response_code(404);
            echo "404 - Page non trouvée";
        }
    }

}
