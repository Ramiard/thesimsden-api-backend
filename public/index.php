<?php
// Load the Composer autoloader (to load classes without needing alot of REQUIRE_ONCE)
require_once __DIR__ . "/../vendor/autoload.php";

header("Content-Type: application/json; charset=UTF-8");
// Get the request and parse the URI and method
$request = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

switch ($request) {
    case "/profile" :
        $profileController = new \App\Controller\ProfileController();
        if ($method == "GET") {
            $profileController->get();
        } elseif ($method == "DELETE") {
            $profileController->delete();
        } elseif ($method == "PATCH") {
            $profileController->patch();
        } else {
            http_response_code(405);
        }
        break;

    case "/users/role" :
        if ($method == "PATCH") {
            $userController = new \App\Controller\UserController();
            $userController->patchRole();
        } else {
            http_response_code(405);
        }
        break;

    case "/favorites" :
        $favoriteController = new \App\Controller\FavoriteController();
        if ($method == "GET") {
            // Return all the favorites of the user
            // TODO: Implement the return of all favorites related to a user id (Seperate the backend code from favoriteList.php)
            // Check if connected (use JWT) and if himself, else return an error
        } elseif ($method == "POST" ) {
            $favoriteController->post();
        } elseif ($method == "DELETE" ) {
            $favoriteController->delete();
        } else {
            http_response_code(405);
        }
        break;

    case "/achievements" :
        if ($method == "POST") {
            // Unlock the achievement for the user
            // TODO: Implement the unlock of the motherlode achievement for the user (Seperate the backend code from unlockMotherlode.php)
        } else {
            http_response_code(405);
        }
        break;

    case "/games" :
        $gameController = new \App\Controller\GameController();
        if ($method == "GET") {
            $gameController->get();
        } elseif ($method == "POST") {
            $gameController->post();
        } elseif ($method == "DELETE") {
            $gameController->delete();
        } else {
            http_response_code(405);
        }
        break;

    case "/auth/me" :
        if ($method == "GET") {
            $authController = new \App\Controller\AuthController();
            $authController->me();
        } else {
            http_response_code(405);
        }
        break;

    case "/auth/refresh" :
        if ($method == "GET") {
            $authController = new \App\Controller\AuthController();
            $authController->refresh();
        } else {
            http_response_code(405);
        }
        break;

    case "/login" :
        if ($method == "POST") {
            // Call the AuthController to proccess the login
            $authController = new \App\Controller\AuthController();
            $authController->login();
        } else  {
            http_response_code(405);
        }
        break;

    case "/register" :
        if ($method == "POST") {
            // Call the AuthController to process the registration
            $authController = new \App\Controller\AuthController();
            $authController->register();
        } else {
            http_response_code(405);
        }
        break;

    case "/logout" :
        // TODO: Implement the authentication logic (logout.php)
        break;

    default:
        http_response_code(404);
}