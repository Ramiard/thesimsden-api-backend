<?php

namespace App\Controller;

use App\Model\UserFavorite;
use App\Repository\GameRepository;
use App\Repository\UserAccountRepository;
use App\Repository\UserFavoriteRepository;
use App\Security\AuthMiddleware;

class FavoriteController {

    // [GET] /favorites?detailed='true|false'&userId=...
    // Allow to get only favorites Ids or with details can also ask for a specific user
    public function get() : void {
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        // Look if we want to get for the current user or for a provided one
        $targetId = (isset($_GET['userId']) && filter_var($_GET['userId'], FILTER_VALIDATE_INT))
            ? (int)$_GET['userId'] : AuthMiddleware::get_user_id();

        // Check that the user exists
        $userRepo = new UserAccountRepository();
        $user = $userRepo->findById($targetId);
        if ($user === null) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Look the detail mode (false = only id | true = game details)
        $detailed = isset($_GET['detailed']) && $_GET['detailed'] === 'true';

        $favoriteRepo = new UserFavoriteRepository();
        $favorites = $favoriteRepo->findAllByUserId($targetId);
        $favoritesList = [];

        // If detailed is false, SIMPLE MODE (only give a list of games id)
        if (!$detailed) {
            foreach ($favorites as $favorite) {
                $favoritesList[] = $favorite->getIdGame();
            }
        } else {
            // DETAILED MODE (give details for each game)
            $gameRepo = new GameRepository();
            foreach ($favorites as $favorite) {
                $game = $gameRepo->findById($favorite->getIdGame());

                if ($game !== null) {
                    $favoritesList[] = [
                        "id" => $game->getId(),
                        "title" => $game->getGameName(),
                        "description" => $game->getGameDesc(),
                        "type" => $game->getGameType()->value,
                        "price" => $game->getPrice(),
                        "image" => $game->getImageHeroPath(),
                        "playtime" => $favorite->getPlaytimeHours(),
                        "addedDate" => $favorite->getDateAdded()?->format('d/m/Y') ?? '--/--/----'
                    ];
                }
            }
        }

        // Everything's good
        http_response_code(200);
        echo json_encode([
            "message" => "Liste des favoris pour l'utilisateur [ID: " . $user->getId() . "] récupérée avec succès. DETAILED = " . ($detailed ? 'true' : 'false'),
            "favorites" => $favoritesList
        ]);
    }

    // [POST] /favorites
    // Allow to add a favorite, need to send "gameId" and "playtimeHours" in JSON body
    public function post() : void {
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        // Check that the user exist
        $userRepo = new UserAccountRepository();
        $userId = AuthMiddleware::get_user_id();
        $user = $userRepo->findById($userId);
        if ($user == null ) {
            http_response_code(400);
            echo json_encode(["error" => "Utilisateur introuvable"]);
            return;
        }

        $json = file_get_contents("php://input");
        $input = json_decode($json, true);

        // Gather the gameId and check his validity
        if ($input === null || !isset($input['gameId'])) {
            http_response_code(400);
            echo json_encode(["error" => 'Le champ "gameId" est requis']);
            return;
        }

        $gameId = filter_var($input['gameId'], FILTER_VALIDATE_INT);
        if ($gameId === false || $gameId <= 0 ) {
            http_response_code(400);
            echo json_encode(["error" => "Id du jeu invalide"]);
            return;
        }

        // Gather the playtimeHours and check his validity
        $playtimeHours = isset($input['playtimeHours']) ? filter_var($input['playtimeHours'], FILTER_VALIDATE_INT) : false;
        if ($playtimeHours === false || $playtimeHours < 0 ) {
            http_response_code(400);
            echo json_encode(["error" => 'Le champ "playtimeHours" est requis et doit être supérieur ou égal à 0']);
            return;
        }

        // Get the game and check that it exist
        $gameRepo = new GameRepository();
        $game = $gameRepo->findById($gameId);
        if ($game === null ) {
            http_response_code(404);
            echo json_encode(["error" => "Le jeu spécifié est introuvable"]);
            return;
        }

        // Check if no favorite already exist and create one
        $favoriteRepo = new UserFavoriteRepository();
        $alreadyExist = $favoriteRepo->findByIdPair($userId, $gameId);
        if ($alreadyExist !== null) {
            http_response_code(409); // Conflict
            echo json_encode(["error" => "Ce jeu fait déjà partie de vos favoris"]);
            return;
        }

        // Insert the favorite
        try {
            $userFavorite = new UserFavorite($userId, $gameId, $playtimeHours);
            $favoriteRepo->insert($userFavorite);

            // Update the game favorites counter
            $game->setFavoriteNumber($game->getFavoritesNumber() + 1);
            $gameRepo->update($game);

            // TODO: Implement the Achievement service to unlock the corresponding achievement
            // $achievementService = new AchievementService();
            // $achievementService->checkFavoriteAchievements($userId,$gameId, "add");

            http_response_code(201); // Created
            echo json_encode(["message" => "Jeu ajouté au favoris avec succès"]);

        } catch (\Exception $exception) {
            error_log("Error while adding the game [ID: " . $gameId . "] to the favorite of the user [ID:  " . $userId . "].
            \n". $exception->getMessage());
            http_response_code(500);
            echo json_encode(["error" => "Une erreur interne est survenue lors de l'ajout du favoris"]);
            return;
        }
    }

    // [DELETE] /favorites?gameId=...
    public function delete() : void {
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        // Check that the user exist
        $userId = AuthMiddleware::get_user_id();
        $userRepo = new UserAccountRepository();
        $user = $userRepo->findById($userId);
        if ($user == null ) {
            http_response_code(400);
            echo json_encode(["error" => "Utilisateur introuvable"]);
            return;
        }

        // Get the gameId and check his validity
        if (!isset($_GET['gameId']) || filter_var($_GET['gameId'], FILTER_VALIDATE_INT) === false) {
            http_response_code(400);
            echo json_encode(["error" => 'Champ "gameId" manquant ou invalide']);
            return;
        }

        $gameId = (int)$_GET['gameId'];
        $gameRepo = new GameRepository();
        $game = $gameRepo->findById($gameId);
        if ($game === null) {
            http_response_code(404);
            echo json_encode(["error" => "Le jeu spécifié est introuvable"]);
            return;
        }

        // Check the favorite validity and delete it
        $favoriteRepo = new UserFavoriteRepository();
        $exists = $favoriteRepo ->findByIdPair($userId, $gameId);
        if ($exists === null) {
            http_response_code(400);
            echo json_encode(["error" => "Ce jeu ne fait pas partie de vos favoris"]);
            return;
        }

        // Delete the user favorite
        try {
            $favoriteRepo->delete($userId, $gameId);

            // Update the game favorites count
            $game->setFavoriteNumber(max(0, $game->getFavoritesNumber() - 1) );
            $gameRepo->update($game);

            // TODO: Implement the AchievementService to unlock the corresponding Achievement
            // $achievementService = new AchievementService();
            // $achievementService->checkFavoriteAchievements($userId,$gameId, "delete");

            http_response_code(200);
            echo json_encode(["message" => "Jeu retiré de vos favoris avec succès"]);

        } catch (\Exception $exception) {
            error_log("Error while deleting the game [ID: " . $gameId . "] from the favorites of the user [ID:  " . $userId . "].
            \n". $exception->getMessage());
            http_response_code(500);
            echo json_encode(["error" => "Une erreur interne est survenue lors de la suppression du favoris"]);
        }

    }
}