<?php
namespace App\Controller;

use App\Enum\GameType;
use App\Enum\PegiAge;
use App\Enum\UserRole;
use App\Repository\PegiDescriptorRepository;
use App\Repository\ProfilePicRepository;

class ReferenceController {

    // [GET] /reference/game-types
    public function getGameTypes() : void {
        $types = GameType::cases();
        $parsedTypes = [];
        foreach ($types as $gameType) {
            $parsedTypes[] = $gameType->value;
        }
        http_response_code(200);
        echo json_encode($parsedTypes);
    }
    // [GET] /reference/pegi-ages
    public function getPegiAges() : void {
        $pegiAges = PegiAge::cases();
        $parsedPegiAge = [];
        foreach ($pegiAges as $age) {
            $parsedPegiAge[] = $age->value;
        }
        http_response_code(200);
        echo json_encode($parsedPegiAge);
    }
    // [GET] /reference/pegi-descriptors
    public function getPegiDescriptors() : void {
        $pegiDescriptorRepo = new PegiDescriptorRepository();
        $pegiDescriptors = $pegiDescriptorRepo->findAll();
        $parsedPegiDescriptors = [];
        if (!empty($pegiDescriptors)) {
            foreach ($pegiDescriptors as $descriptor) {
                $label = $descriptor->getLabel();
                // Normalize the label to get the image
                $normalizedLabel = strtolower(str_replace(' ', '-', $label));
                $iconName = $normalizedLabel . ".jpg";

                $parsedPegiDescriptors[] = [
                    "id" => $descriptor->getId(),
                    "label" => $descriptor->getLabel(),
                    "icon" => $iconName
                ];
            }
        }

        http_response_code(200);
        echo json_encode($parsedPegiDescriptors);
    }
    // [GET] /reference/user-roles
    public function getUserRoles() : void {
        $userRoles = UserRole::cases();
        $parsedRoles = [];
        foreach ($userRoles as $userRole) {
            $parsedRoles[] = $userRole->value;
        }
        http_response_code(200);
        echo json_encode($parsedRoles);
    }

    // [GET] /reference/profile-pics
    public function getProfilePics() : void {
        $profilePicRepo = new ProfilePicRepository();
        $profilePics = $profilePicRepo->findAll();
        $parsedProfilePics = [];
        if (!empty($profilePics)) {
            foreach ($profilePics as $profilePic) {
                $parsedProfilePics[] = [
                    "id" => $profilePic->getId(),
                    "picture" => $profilePic->getPicturePath()
                ];
            }
        }
        http_response_code(200);
        echo json_encode($parsedProfilePics);
    }

    public function referenceRouter(string $endpoint) : void {
        switch ($endpoint) {
            case "game-types":
                $this->getGameTypes();
                break;
            case "pegi-ages":
                $this->getPegiAges();
                break;
            case "pegi-descriptors":
                $this->getPegiDescriptors();
                break;
            case "user-roles":
                $this->getUserRoles();
                break;
            case "profile-pics":
                $this->getProfilePics();
                break;
            default:
                http_response_code(404);
                echo json_encode(["error" => "Endpoint de référence introuvable."]);
                break;
        }
    }
}
