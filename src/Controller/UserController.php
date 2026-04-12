<?php
namespace App\Controller;

use App\Enum\UserRole;
use App\Repository\AchievementRepository;
use App\Repository\UserAccountRepository;
use App\Repository\UserFavoriteRepository;
use App\Security\AuthMiddleware;

class UserController {

    // [GET] /users
    // Admin only, used to get infos from all the users (only necessary infos)
    public function getAll() : void {
        // Check that the user is admin
        if (!AuthMiddleware::is_admin()) {
            http_response_code(403);
            echo json_encode(["error" => "Accès réservé aux administrateurs"]);
            return;
        }
        // Get all repositories
        $userRepo = new UserAccountRepository();
        $favoriteRepo = new UserFavoriteRepository();
        $achievementRepo = new AchievementRepository();

        $users = $userRepo->findAll();
        $usersList = []; // json_encode forces us to make another list because he can't access object's private attribute

        foreach ($users as $user) {
            // Count the favorites
            $favoritesCount = $favoriteRepo->countByUserId($user->getId());

            // Count the unlocked achievements
            $achievements = $achievementRepo->findAllWithUserProgress($user->getId());
            $unlockedCount = 0;
            foreach ($achievements as $achievement) {
                if ($achievement->getUnlockedAt() !== null) $unlockedCount++;
            }

            $usersList[] = [
                "id" => $user->getId(),
                "username" => $user->getUsername(),
                "role" => $user->getUserRole()->value,
                "dateJoined" => $user->getDateJoined() ? $user->getDateJoined()->format('Y-m-d H:i:s') : null,
                "lastLogin" => $user->getLastLogin() ? $user->getLastLogin()->format('Y-m-d H:i:s') : null,
                "favoritesCount" => $favoritesCount,
                "achievementsCount" => $unlockedCount
            ];
        }

        http_response_code(200);
        echo json_encode([
                "message" => "Recupération de " . count($usersList) . " utilisateurs effectuée avec succès",
                "users" => $usersList
            ]);

    }

    // [PATCH] /users/role?id=...
    public function patchRole() : void {
        // Check that the user is admin
        if (!AuthMiddleware::is_admin()) {
            http_response_code(403);
            echo json_encode(["error" => "Accès réservé aux administrateurs"]);
            return;
        }
        // Check the target id
        $targetId = (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) ? $_GET['id'] : null;
        if (!$targetId) {
            http_response_code(400);
            echo json_encode(["error" => "Requête Invalide"]);
            return;
        }

        // Check that the admin isn't trying to demote himself
        if ($targetId == AuthMiddleware::get_user_id()) {
            http_response_code(400);
            echo json_encode(["error" => "Vous ne pouvez pas modifier votre propre rôle"]);
            return;
        }

        // Get the new role from the sent JSON data
        $json = file_get_contents("php://input");
        $input = json_decode($json, true);
        if ($input == null || !isset($input['newRole'])) {
            http_response_code(400);
            echo json_encode(["error" => "Le champs 'newRole' est requis"]);
            return;
        }
        // Get the corresponding role Enum object
        $newRoleStr = $input['newRole'];
        if (!UserRole::tryFrom($newRoleStr)) {
            http_response_code(400);
            echo json_encode(["error" => "Le role fourni est invalide"]);
            return;
        }

        // Get the user from database
        $userRepo = new UserAccountRepository();
        $user = $userRepo->findById($targetId);

        if (!$user) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }
        // Check that the user does not already have this role
        if ($user->getUserRole()->value === $newRoleStr) {
            http_response_code(400);
            echo json_encode(["error" => "L'utilisateur possède déjà ce rôle"]);
            return;
        }

        // Update the user in database
        $user->setUserRole(UserRole::from($newRoleStr));
        $userRepo->update($user);

        http_response_code(200);
        echo json_encode([
            "message" => "Le rôle de l'utilisateur [ID:" . $user->getId() . "] a été mis à jour avec succès",
            "newRole" => $newRoleStr
        ]);
    }
}