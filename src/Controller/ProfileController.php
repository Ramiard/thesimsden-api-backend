<?php
namespace App\Controller;

use App\Enum\UserRole;
use App\Repository\AchievementRepository;
use App\Repository\GameRepository;
use App\Repository\ProfilePicRepository;
use App\Repository\UserAccountRepository;
use App\Repository\UserFavoriteRepository;
use App\Security\AuthMiddleware;

class ProfileController {
    // [GET] With Id (a particular profile), without (your self profile)
    public function get() : void {
        // First check if the user is connected
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        $userRepository = new UserAccountRepository();

        // Secondly check if "$_GET ID" exist (other user profile id)
        $targetId = (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) ? (int)$_GET['id'] : AuthMiddleware::get_user_id();

        // Get the user informations and check if he exist
        $user = $userRepository->findById($targetId);

        if (!$user) {
            // We dont detail that the user doesn't exist on purpose for more security (recon on users)
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Get the user infos, profile pic, his favourites games, his achievements
        $username = $user->getUsername();
        $memberSince = $user->getDateJoined()->format('d/m/Y') ?? '--/--/----';

        $profilePicRepo = new ProfilePicRepository();
        $profilePic = $profilePicRepo->findById($user->getIdProfilePic());
        $profilePicPath = $profilePic ? $profilePic->getPicturePath() : '/img/profilePics/green_plumbob.png' ;

        $favoriteGames = [];
        $favoritesCount = 0;
        $totalValue = 0;
        $userFavoriteRepo = new UserFavoriteRepository();
        $gameRepo = new GameRepository();
        $allFavorites = $userFavoriteRepo->findAllByUserId($targetId);
        foreach ($allFavorites as $userFavorite) {
            $game = $gameRepo->findById($userFavorite->getIdGame());
            if ($game == null) continue;
            $favoritesCount++;
            $totalValue += $game->getPrice();
            $typeLabel = ucfirst($game->getGameType()->value);
            $favoriteGames[] = [
                'id' => $game->getId(),
                'title' => $game->getGameName(),
                'type' => $typeLabel,
                'price' => number_format($game->getPrice(), 2, ',', ' ') . ' €',
                'playtime' => $userFavorite->getPlaytimeHours() . 'H',
                'favorites' => $game->getFavoritesNumber(),
                'image' => '../' . $game->getImageHeroPath()
            ];
        }
        // Keep only the last 4 favorites (more recent ones)
        $favoriteGames = array_slice($favoriteGames, 0, 4);

        $achievementRepo = new AchievementRepository();
        $achievementsCount = 0;
        $achievements = $achievementRepo->findAllWithUserProgress($targetId);
        $parsedAchievement = [];
        foreach($achievements as $achievement) {
            if ($achievement->getUnlockedAt() !== null) {
                $achievementsCount++;
            }
            // We need to put ourself each attribute of Achivement because json_encode cant get private attribute by himself
            $parsedAchievement[] = [
                'id' => $achievement->getId(),
                'achievementName' => $achievement->getAchievementName(),
                'achievementDesc' => $achievement->getAchievementDesc(),
                'iconPath' => $achievement->getIconPath(),
                'unlockedAt' => $achievement->getUnlockedAt()
            ];
        }

        // Now make the json response
        http_response_code(200);
        echo json_encode([
            "message" => "Données de l'utilisateur [Id " . $targetId . '] trouvées',
            "profile" => [
                "id" => $targetId,
                "username" => $username,
                "memberSince" => $memberSince,
                "profilePicPath" => $profilePicPath,
                "favoritesCount" => $favoritesCount,
                "totalValue" => $totalValue,
                "favoriteGames" => $favoriteGames,
                "achievementsCount" => $achievementsCount,
                "achievements" => $parsedAchievement,
            ],
        ]);
    }
    // [DELETE] Will delete the user with the ID given (only if the asker is admin and does not ask for himself or for another admin)
    public function delete() : void {
        // First check if the user is an administrator
        if (!AuthMiddleware::is_admin()) {
            http_response_code(403); // Forbidden
            echo json_encode(["error" => "Accès réservé aux administrateurs"]);
            return;
        }
        // Check if an 'id' is given
        $targetId = (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) ? (int)$_GET['id'] : null;
        if ($targetId == null) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }
        // Next check that he dont want to delete himself
        if ($targetId == AuthMiddleware::get_user_id()) {
            http_response_code(409); // Conflict
            echo json_encode(["error" => "Il est impossible de supprimer votre propre compte"]);
            return;
        }

        // Check if the target user exists
        $userRepo = new UserAccountRepository();
        $userToDelete = $userRepo->findById($targetId);
        if (!$userToDelete) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Check that he dont want to delete another admin
        if ($userToDelete->getUserRole() == UserRole::ADMIN) {
            http_response_code(409); // Conflict
            echo json_encode(["error" => "Il est impossible de supprimer un autre administrateur"]);
            return;
        }

        // Delete the user
        $userRepo->delete($targetId);

        http_response_code(200);
        echo json_encode(["message" => "L'utilisateur [ID " . $targetId . "] a été supprimé avec succès"]);

//       Unlock the 'Faucheuse' achievement for the admin
//       TODO: Implement the AchievementService to unlock the Achievement
//       $achievementService = new AchievementService();
//       $achievementService->unlockSpecificAchievement((int)$_SESSION['userId'], "Faucheuse");
    }
}
