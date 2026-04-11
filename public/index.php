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
            // Change the role of the user
            // TODO: Implement the change of the user role (Separate the backend code from globalDashboard.php)
            // IF not admin, not connected (use JWT) or himself , will return an error
        } else {
            http_response_code(405);
        }
        break;

    case "/favorites" :
        if ($method == "GET") {
            // Return all the favorites of the user
            // TODO: Implement the return of all favorites related to a user id (Seperate the backend code from favoriteList.php)
            // Check if connected (use JWT) and if himself, else return an error
        } elseif ($method == "POST" ) {
            // Add the selected game to the user favorites
            // TODO: Implement the add of the game as favorite to the related user id (Seperate the backend code from favorite.php)
            // Check if connected (use JWT), not already in favorite else return error
        } elseif ($method == "DELETE" ) {
            // Remove the selected game from the user favorites
            // TODO: Implement the add of the game as favorite to the related user id (Seperate the backend code from favorite.php)
            // Check if connected (use JWT), is in favorite else return error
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
        if ($method == "GET") {
            // Check if we want to get 1 game of all of them
            if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
                // TODO: Implement the return of a specific Game (GameRepository -> findById() )
                http_response_code(200);
            } else {
                // TODO: Implement the return of all the Game (GameRepository -> findAll() )
                http_response_code(200);
            }
        } elseif ($method == "POST") {
            // If it's a POST request, we try to create an Game
            // TODO: Implement the creation of a Game (Separate the backend code that is on gameDashboard.php)
        } elseif ($method == "DELETE") {
            // If it's a DELETE request, we try to delete an Game
            if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
                // TODO: Implement the deletion of an Game (Separate the backend code that is on globalDashboard.php)
            }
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
        // TODO: Implement the authentication logic (login.php)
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