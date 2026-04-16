<?php

namespace App\Security;
use App\Enum\UserRole;
use App\Repository\UserAccountRepository;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware {

    // CONSTRUCTOR (private because this class don't need to be instanciate)
    private function __construct() {}

    // METHODS

    // Private method to extract and decode JWT token from HTTP Headers
    private static function get_token_payload() {
        // Get the authorization header
        $requestHeaders = apache_request_headers();
        if (isset($requestHeaders["Authorization"]) && preg_match("/Bearer\s(\S+)/", $requestHeaders["Authorization"], $matches)) {
            // If the token exist and contains the Bearer, it will be stored in [1]
            $token = $matches[1];
            $secretKey = getenv('JWT_SECRET');

            // Now we try to decode the JWT Token
            try {
                // The decode will fail if expired, invalid...
                return JWT::decode($token, new Key($secretKey, 'HS256'));
            } catch (\Exception $exception) {
                // The token is invalid or expired
                error_log("GET JWT TOKEN FAILED : " . $exception->getMessage());
                return null;
            }
        }
        return null;
    }

    // public static method to make a JWT Token payload
    public static function generate_token_payload(int $userId, string $userRole): string {
        // Generate the new JWT Token
        $secretKey = getenv('JWT_SECRET');
        $issuedAt = time();
        // Set the expiration delay to 1hour (3600sec)
        $expirationTime = $issuedAt + 3600;

        $payload = [
            "sub" => $userId,
            "role" => $userRole,
            "iat" => $issuedAt,
            "exp" => $expirationTime
        ];

        return JWT::encode($payload, $secretKey, 'HS256');
    }

    // Simply check if the user is connected (no need to check if Id is valid)
    public static function is_connected() : bool {
        // If there is a valid JWT token, the user is connected
        return self::get_token_payload() !== null;
    }

    // Check if the user is connected and has 'admin' as user_role
    public static function is_admin() : bool {
        $token = self::get_token_payload();
        if ($token && $token->sub){
            $userAccountRepository = new UserAccountRepository();
            $user =  $userAccountRepository->findById($token->sub);
            if ($user) {
                return $user->getUserRole() == UserRole::ADMIN;
            }
            return false;
        }
        return false;
    }

    // Return the user_id (will be usefull for the sql requests)
    public static function get_user_id() : ?int {
        $payload = self::get_token_payload();
        if ($payload !== null && isset($payload->sub)) {
            return (int)$payload->sub;
        }
        return null;
    }

}