<?php
namespace App\Controller;

use App\Repository\UserAccountRepository;
use App\Security\AuthMiddleware;
use App\Service\AchievementService;

class AchievementController{

    // [POST] /achievements/motherlode
    public function unlockMotherlode() : void {
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401);
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        $userId = AuthMiddleware::get_user_id();
        // Check that the user exists
        $user = (new UserAccountRepository())->findById($userId);
        if ($user === null ) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Try to unlock the Achievement
        try {
            $achievementService = new AchievementService();
            $achievementService->unlockSpecificAchievement($userId, "Motherlode");
            http_response_code(200);
            echo json_encode(["message" => "Cheatcode activé: Motherlode"]);

        } catch (\Exception $exception) {
            error_log("Error while unlocking the Achievement 'Motherlode' for the user [ID: " . $userId . "]
            \n" . $exception->getMessage());
            http_response_code(500);
            echo json_encode(["error" => "Une erreur interne est survenue lors du débloquage du succès 'Motherlode'"]);
        }
    }
}