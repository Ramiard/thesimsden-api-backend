<?php

namespace App\Controller;
use App\Repository\UserAccountRepository;
use App\Repository\ProfilePicRepository;
use Firebase\JWT\JWT;

class AuthController {
    public function login(): void {
        // Get the json form value
        $json = file_get_contents("php://input");
        $input = json_decode($json, true);
        // Check if the json is valid and contains needed infos
        if ($input === null ) {
            http_response_code(400);
            echo json_encode(["error" => "Formulaire de connexion invalide"]);
            return;

        } elseif (!isset($input['username']) || !isset($input['password'])) {
            http_response_code(400);
            echo json_encode(["error" => "Assurez vous que tous les champs soient remplis"]);
            return;
        }

        $username = trim($input['username']);
        $password = $input['password'];

        // Get the UserAccount object from the database
        $userRepository = new UserAccountRepository();
        $userByUsername = $userRepository->findByUsername($username);
        $userAccount = $userByUsername !== null ? $userByUsername : $userRepository->findByEmail($username);

        // If the user account is found and the password hash correspond to the given password we create his JWT Token
        if ($userAccount && password_verify($password, $userAccount->getPasswordHash())) {
            // Generate the new JWT Token
            $secretKey = getenv('JWT_SECRET');
            $issuedAt = time();
            // Set the expiration delay to 1hour (3600sec)
            $expirationTime = $issuedAt + 3600;

            $payload = [
                "sub" => $userAccount->getId(),
                "role" => $userAccount->getUserRole()->value,
                "iat" => $issuedAt,
                "exp" => $expirationTime
            ];

            $jwt = JWT::encode($payload, $secretKey, 'HS256');


            // Get the ProfilePic to get the path
            $profilePicRepository = new ProfilePicRepository();
            $profilePic = $profilePicRepository->findById($userAccount->getIdProfilePic());
            $profilePicPath = null;
            if ($profilePic) {
                // Give the profile pic path to the user
                $profilePicPath = $profilePic->getPicturePath();
            } else {
                $profilePicPath = $profilePicRepository->findById(1)->getPicturePath();
            }

            http_response_code(200);
            echo json_encode([
                "message" => "Connexion réussie",
                "token" => $jwt,
                "expires_in" => 3600,
                "user" => [
                    "id" => $userAccount->getId(),
                    "username" => $userAccount->getUsername(),
                    "role" => $userAccount->getUserRole()->value,
                    "profile_pic" => $profilePicPath
                ],
                ]);
        } else {
            http_response_code(401);
            echo json_encode(["error" => "Nom d'utilisateur / Email ou le mot de passe est incorrect"]);
        }
    }
}