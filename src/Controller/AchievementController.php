<?php
namespace App\Controller;

use App\Repository\AchievementRepository;
use App\Repository\UserAccountRepository;
use App\Security\AuthMiddleware;
use App\Service\AchievementService;

class AchievementController{

    // [GET] /achievements | /achievements?userId=...
    public function get() : void {
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401);
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }

        // Check if we want to get for the current user or a specific one
        $targetId = isset($_GET['userId']) && filter_var($_GET['userId'], FILTER_VALIDATE_INT)
            ? (int)$_GET['userId'] : AuthMiddleware::get_user_id();

        // Check that the user exists
        $userRepo = new UserAccountRepository();
        if ($userRepo->findById($targetId) === null) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Get all the success
        $achievementRepo = new AchievementRepository();
        $achievements = $achievementRepo->findAllWithUserProgress($targetId);
        $parsedAchievements = [];
        $unlockedCount = 0;

        foreach ($achievements as $achievement) {
            $isUnlocked = (bool)$achievement->getUnlockedAt();
            if ($isUnlocked) $unlockedCount++;

            // Parse the Achievement (because json encode can't read private attributes
            $parsedAchievements[] = [
                "id" => $achievement->getId(),
                "name" => $achievement->getAchievementName(),
                "description" => $achievement->getAchievementDesc(),
                "icon" => $achievement->getIconPath(),
                "isUnlocked" => $isUnlocked,
                "unlockedAt" => $achievement->getUnlockedAt() ? $achievement->getUnlockedAt()->format('d/m/Y') : null
            ];
        }

        http_response_code(200);
        echo json_encode([
            "total" => count($parsedAchievements),
            "unlockedTotal" => $unlockedCount,
            "achievements" => $parsedAchievements
        ]);
     }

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