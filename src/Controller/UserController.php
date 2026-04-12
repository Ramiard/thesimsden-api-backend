<?php
namespace App\Controller;

use App\Enum\UserRole;
use App\Model\UserAccount;
use App\Repository\UserAccountRepository;
use App\Security\AuthMiddleware;

class UserController {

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