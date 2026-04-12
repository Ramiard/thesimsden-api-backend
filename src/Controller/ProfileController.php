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
    // [GET] /profile OR /profile?id=...
    // With a given Id (a particular profile), without (your self profile)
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
                'image' => $game->getImageHeroPath()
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
                'unlockedAt' => $achievement->getUnlockedAt() ? $achievement->getUnlockedAt()->format('d/m/Y') : null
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
    // [DELETE] /profile?id=...
    // Will delete the user with the ID given (only if the asker is admin and does not ask for himself or for another admin)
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

    // [PATCH] /profile
    // Allow a user to update his "username", "email", "profile_pic", "password"
    public function patch() : void {
        // First check if the user is connected
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        // Get the user
        $userid = AuthMiddleware::get_user_id();
        $userRepo = new UserAccountRepository();
        $user = $userRepo->findById($userid);

        // Check that the user exist
        if (!$user) {
            http_response_code(400); // Bad request
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Get the JSON data
        $json = file_get_contents("php://input");
        $input = json_decode($json, true);
        if ($input === null) {
            http_response_code(400); // Bad request
            echo json_encode(["error" => "Données JSON invalides"]);
            return;
        }

        // Checks Updates
        // 1. Profile Pic
        if (isset($input['newProfilePicId']) && filter_var($input['newProfilePicId'], FILTER_VALIDATE_INT)) {
            $newProfilePicId = (int)$input['newProfilePicId'];

            if ($newProfilePicId <= 0) {
                http_response_code(400); // Bad request
                echo json_encode(["error" => "La photo de profil selectionnée est invalide"]);
                return;
            }
            if ($newProfilePicId == $user->getIdProfilePic()) {
                http_response_code(400); // Bad request
                echo json_encode(["error" => "La photo de profil est la même que l'ancienne"]);
                return;
            }

            // Try to get the profile pic
            $profilePicRepo = new ProfilePicRepository();
            $profilePic = $profilePicRepo->findById($newProfilePicId);
            if (!$profilePic) {
                http_response_code(404); // Not found
                echo json_encode(["error" => "La photo de profil selectionnée est inexistante"]);
                return;
            }

            // Set the profile pic to the user
            $user->setIdProfilePic($profilePic->getId());
            $userRepo->update($user);

            http_response_code(200); // Ok
            echo json_encode([
                "message" => "La modification de la photo de profil à été appliquée avec succès",
                "newPath" => $profilePic->getPicturePath()
                ]);
            return;
        }
        // 2. Username
        if (isset($input['newUsername']) && $input['newUsername'] !== '') {
            $newUsername = trim($input['newUsername']);

            if ($user->getUsername() === $newUsername) {
                http_response_code(400); // Bad request
                echo json_encode(["error" => "Le nouveau nom d'utilisateur est le même que l'ancien"]);
                return;
            }
            if (strlen($newUsername) < 5 || strlen($newUsername) > 30 ) {
                http_response_code(400); // Bad request
                echo json_encode(["error" => "Le nom d'utilisateur doit faire entre 5 et 30 caractères"]);
                return;
            }
            if ($userRepo->findByUsername($newUsername) !== null) {
                http_response_code(409); // Conflict
                echo json_encode(["error" => "Le nom d'utilisateur est déjà utilisé"]);
                return;
            }

            // Set the new username
            $user->setUsername($newUsername);
            $userRepo->update($user);

            http_response_code(200); // OK
            echo json_encode([
                "message" => "La modification du nom d'utilisateur a été appliquée avec succès",
                "newUsername" => $newUsername
            ]);
            return;
        }
        // 3. Email
        if (isset($input['newEmail']) && $input['newEmail'] !== '') {
            $newEmail = trim($input['newEmail']);

            if ($user->getEmail() === $newEmail) {
                http_response_code(400); // Bad request
                echo json_encode(["error" => "Le nouveau courriel est le même que l'ancien"]);
                return;
            }
            if (!filter_var($input['newEmail'], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400); // Bad request
                echo json_encode(["error" => "Le courriel fourni n'est pas valide"]);
                return;
            }
            if ($userRepo->findByEmail($newEmail) !== null ) {
                http_response_code(409); // Conflict
                echo json_encode(["error" => "Le courriel est déjà associé à un autre compte utilisateur"]);
                return;
            }

            // Set the new Email
            $user->setEmail($newEmail);
            $userRepo->update($user);

            http_response_code(200); // OK
            echo json_encode([
                "message" => "La modification du courriel a été appliquée avec succès"]);
            return;
        }
        // 4. Password
        if (isset($input['newPassword']) && $input['newPassword'] !== '' && isset($input['confirmNewPassword']) && $input['confirmNewPassword'] !== '') {
            $newPassword = $input['newPassword'];
            $passwordConfirm = $input['confirmNewPassword'];

            if ($newPassword !== $passwordConfirm) {
                http_response_code(400);
                echo json_encode(["error" => "Les deux mots de passe ne correspondent pas"]);
                return;
            }
            if (strlen($newPassword) < 8) {
                http_response_code(400);
                echo json_encode(["error" => "Le mot de passe doit faire un minimum de 8 caractères"]);
                return;
            }

            // Set the new Password
            $user->setPasswordHash(password_hash($newPassword, PASSWORD_BCRYPT));
            $userRepo->update($user);

            http_response_code(200);
            echo json_encode(["message" => "La modification du mot de passe a été appliquée avec succès"]);
            return;
        }

        // The request does not correspond to any parameters
        http_response_code(400);
        echo json_encode(["error" => "Requête invalide"]);
    }
}
