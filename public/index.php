<?php
// Load the Composer autoloader (to load classes without needing alot of REQUIRE_ONCE)
require_once __DIR__ . "/../vendor/autoload.php";

header("Content-Type: application/json; charset=UTF-8");
// Set the TimeZone to use
date_default_timezone_set(getenv('PHP_TIMEZONE') ?: 'Europe/Paris');
// Get the request and parse the URI and method
$request = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

// SUB ROUTER FOR THE REFERENCES
if (str_starts_with($request, "/reference")) {
    if ($method !== "GET") {
        http_response_code(405);
        echo json_encode(["error" => "Méthode HTTP non authorisée pour les références"]);
        return;
    }
    $referenceController = new \App\Controller\ReferenceController();
    $endpoint = substr($request, strlen("/reference/"));
    $referenceController->referenceRouter($endpoint);
    return;
}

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

    case "/users" :
        if ($method == "GET") {
            $userController = new \App\Controller\UserController();
            $userController->getAll();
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
            $favoriteController->get();
        } elseif ($method == "POST" ) {
            $favoriteController->post();
        } elseif ($method == "DELETE" ) {
            $favoriteController->delete();
        } else {
            http_response_code(405);
        }
        break;

    case "/achievements" :
        $achievementController = new \App\Controller\AchievementController();
        if ($method == "GET") {
            $achievementController->get();
        } else {
            http_response_code(405);
        }
        break;

    case "/achievements/motherlode" :
        $achievementController = new \App\Controller\AchievementController();
        if ($method == "POST") {
            $achievementController->unlockMotherlode();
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

    default:
        http_response_code(404);
}