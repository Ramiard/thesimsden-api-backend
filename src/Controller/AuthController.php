<?php

namespace App\Controller;
use App\Model\UserAccount;
use App\Repository\UserAccountRepository;
use App\Repository\ProfilePicRepository;
use App\Security\AuthMiddleware;
use App\Service\AchievementService;

// Return basic infos to the user that asked it
class AuthController {
    // [GET] /auth/me
    public function me() : void {
        // First check if the user is connected
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Authentification requise"]);
            return;
        }
        // Get the user
        $userRepo = new UserAccountRepository();
        $userId = AuthMiddleware::get_user_id();
        $user = $userRepo->findById($userId);
        if (!$user){
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }
        // Get his profile pic
        $profilePicRepo = new ProfilePicRepository();
        $profilePic = $profilePicRepo->findById($user->getIdProfilePic());
        $profilePicPath = $profilePic ? $profilePic->getPicturePath() : "/img/profilePics/green_plumbob.png";

        http_response_code(200);
        echo json_encode([
            "user" => [
                "id" => $user->getId(),
                "username" => $user->getUsername(),
                "role" => $user->getUserRole()->value,
                "profile_pic" => $profilePicPath
            ]
        ]);
        return;
    }

    // [GET] /auth/refresh
    // Will refresh the JWT token for the user who asked for it
    public function refresh() : void {
        if (!AuthMiddleware::is_connected()) {
            http_response_code(401);
            echo json_encode(["error" => "Token invalide ou expiré. Veuillez vous reconnecter."]);
            return;
        }

        $userId = AuthMiddleware::get_user_id();
        $userRepo = new UserAccountRepository();
        $user = $userRepo->findById($userId);
        if (!$user) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Generate a new JWT token
        $jwt = AuthMiddleware::generate_token_payload($userId, $user->getUserRole()->value);

        http_response_code(200);
        echo json_encode([
            "message" => "Rafraichissement du token effectué avec succès",
            "token" => $jwt,
            "expires_in" => 3600
        ]);
    }

    // [POST] /login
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
            $jwt = AuthMiddleware::generate_token_payload($userAccount->getId(), $userAccount->getUserRole()->value);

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

            // Update the "last_loging" field in the DB
            $userAccount->setLastLogin(new \DateTime());
            $userRepository->update($userAccount);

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

    // [POST] /register
    public function register() : void {
        // Get the json form value
        $json = file_get_contents("php://input");
        $input = json_decode($json, true);
        // Check if the json is valid and contains needed infos
        if ($input === null ) {
            http_response_code(400);
            echo json_encode(["error" => "Formulaire d'inscription invalide"]);

        } elseif (!isset($input['email']) || !isset($input['username']) || !isset($input['password']) || !isset($input['confirmPassword'])) {
            http_response_code(400);
            echo json_encode(["error" => "Assurez vous que tous les champs soient remplis"]);

        } else {
            $userAccountRepository = new UserAccountRepository();
            // Get each datas
            $email = trim($input['email']);
            $username = trim($input['username']);
            $password = $input['password'];
            $confirmPassword = $input['confirmPassword'];

            // Validate each data
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(["error" => "Champ Email non valide"]);
            } elseif (strlen($username) < 5 || strlen($username) > 30) {
                http_response_code(400);
                echo json_encode(["error" => "Le nom d'utilisateur doit faire entre 5 et 30 caractères"]);
            } elseif (strlen($password) < 8) {
                http_response_code(400);
                echo json_encode(["error" => "Le mot de passe doit faire un minimum de 8 caractères"]);
            } elseif ($confirmPassword !== $password) {
                http_response_code(400);
                echo json_encode(["error" => "Les deux mot de passe ne correspondent pas"]);
            } elseif ($userAccountRepository->findByEmail($email) !== null) {
                http_response_code(409); // Conflict
                echo json_encode(["error" => "Cet email est déjà utilisé"]);
            } elseif ($userAccountRepository->findByUsername($username) !== null) {
                http_response_code(409);
                echo json_encode(["error" => "Ce nom d'utilisateur est déjà utilisé"]);
            } else {
                // If everything is valid, we create the new UserAccount object and then call the UserAccountRepository->insert()
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $userAccount = new UserAccount($username, $email, $hashed_password);
                $userAccountRepository->insert($userAccount);

                // Check if an ID is now associated to the UserAccount object. If yes, the user_account has been created
                if ($userAccount->getId() !== null) {

                    // Initialize the new JWT Token
                    $jwt = AuthMiddleware::generate_token_payload($userAccount->getId(), $userAccount->getUserRole()->value);

                    // Get the ProfilePic to get the path
                    $profilePicRepository = new ProfilePicRepository();
                    $profilePic = $profilePicRepository->findById($userAccount->getIdProfilePic());
                    $profilePicPath = null;
                    if ($profilePic) {
                        $profilePicPath = $profilePic->getPicturePath();
                    } else {
                        $profilePicPath = $profilePicRepository->findById(1)->getPicturePath();
                    }

                    $achievementService = new AchievementService();
                    $achievementService->unlockWelcomeAchievement($userAccount->getId());

                    http_response_code(201);
                    echo json_encode([
                        "message" => "Inscription réussie",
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
                    http_response_code(500);
                    echo json_encode(["error" => "Une erreur est survenue lors du processus d'inscription"]);
                }
            }
        }
    }

}