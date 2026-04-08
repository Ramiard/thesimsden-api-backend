<?php
//header("Content-Type: application/json; charset=UTF-8");
// Get the request and parse the URI and method
$request = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

echo "URL Requested [" . $request . "] -> " . $method;

// Statics routes (no parameters)
switch ($request) {
    case "/api/games" :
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

    case "/api/login" :
        // TODO: Implement the authentication logic (login.php)
        break;

    case "/api/register" :
        // TODO: Implement the authentication logic (register.php)
        break;

    case "/api/logout" :
        // TODO: Implement the authentication logic (logout.php)
        break;

    // Rest to implement :
    // - Get self profile
    // - Delete user account
    // - Change user role (admin <-> user)
    // - Get all user favorites
    // - Add/Delete a game favorite
    // - Motherlode achievement
}