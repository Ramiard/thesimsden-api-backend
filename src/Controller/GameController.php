<?php
namespace App\Controller;

use App\Database\DatabaseConnection;
use App\Enum\GameType;
use App\Enum\PegiAge;
use App\Model\Game;
use App\Model\GameMedia;
use App\Model\GamePegiDescriptor;
use App\Repository\GameMediaRepository;
use App\Repository\GamePegiDescriptorRepository;
use App\Repository\GameRepository;
use App\Repository\PegiDescriptorRepository;
use App\Security\AuthMiddleware;
use MongoDB\Driver\Exception\CommandException;

class GameController {
    // [GET] /games OR /games?id=...
    // Transfer the task to getOne() or getAll()
    public function get() : void {
        if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
            $this->getOne((int)$_GET['id']);
        } else {
            $this->getAll();
        }
    }

    // Return the asked game
    private function getOne(int $gameId) : void {
        $gameRepo = new GameRepository();
        $game = $gameRepo->findById($gameId);
        // Check that the game exist
        if (!$game) {
            http_response_code(404);
            echo json_encode(["error" => "Le jeu demandé n'existe pas"]);
            return;
        }
        // Get his pegi descriptors
        $gamePegiDescriptorRepository = new GamePegiDescriptorRepository();
        $pegiDescriptorRepository = new PegiDescriptorRepository();
        $gamePegiDescriptors = $gamePegiDescriptorRepository->findByGameId($gameId);
        // Associative array ('pegiLabel' : 'imagePath')
        $pegiDescriptorImages = [];

        foreach ($gamePegiDescriptors as $gamePegiDescriptor) {
            $pegiDescriptor = $pegiDescriptorRepository->findById($gamePegiDescriptor->getIdDescriptor());
            if ($pegiDescriptor !== null) {
                // Get the label and normalize it
                $label = $pegiDescriptor->getLabel();
                $normalizedLabel = strtolower(str_replace(' ', '-', $label));
                // Get the corresponding image name
                $pegiDescriptorImages[$label] = $normalizedLabel . '.jpg';
            }
        }
        // Get the pegi Age and the corresponding image name
        $pegiAgeValue = $game->getPegiAge()->value;
        $pegiAgeImage = 'age-' . $pegiAgeValue . '.jpg';

        // Get his game medias
        $gameMediaRepo = new GameMediaRepository();
        $gameMedias = $gameMediaRepo->findByGameId($gameId);
        $parseGameMedias = [];
        if (!empty($gameMedias)) {
            foreach ($gameMedias as $gameMedia) {
                // We need to put ourself each attribute of GameMedia because json_encode cant get private attribute by himself
                $parseGameMedias[] = [
                    "id" => $gameMedia->getId(),
                    "filePath" => $gameMedia->getFilePath(),
                    "idGame" => $gameMedia->getIdGame()
                ];
            }
        }

        // Parse the Json
        http_response_code(200);
        echo json_encode([
            "id" => $game->getId(),
            "title" => $game->getGameName(),
            "type" => $game->getGameType()->value,
            "description" => $game->getGameDesc(),
            "price" => $game->getPrice(),
            "favoritesNumber" => $game->getFavoritesNumber(),
            "imageHero" => $game->getImageHeroPath(),
            "imageTitle" => $game->getImageTitlePath(),
            "pegiAgeImage" => $pegiAgeImage,
            "pegiDescriptors" => $pegiDescriptorImages, // Is a associative Array ('pegiLabel' : 'imagePath')
            "gameMedias" => $parseGameMedias // Array of GameMedia objects
        ]);
    }

    // Return all the games
    private function getAll() : void {
        $gameRepo = new GameRepository();
        $games = $gameRepo->findAll();

        $gamesList = [];
        foreach ($games as $game) {
            $gamesList[] = [
                "id" => $game->getId(),
                "title" => $game->getGameName(),
                "price" => $game->getPrice(),
                "type" => $game->getGameType()->value,
                "favoritesNumber" => $game->getFavoritesNumber(),
                "imageHero" => $game->getImageHeroPath()
            ];
        }

        http_response_code(200);
        echo json_encode($gamesList);
    }

    // [DELETE] /games?id=...
    // Admin only
    public function delete() : void {
        // Check that the user is an admin
        if (!AuthMiddleware::is_admin()) {
            http_response_code(403); // Forbidden
            echo json_encode(["error" => "Accès réservé aux administrateurs"]);
            return;
        }

        // Check if 'id' is given and valid (an int)
        if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
            http_response_code(400); // Bad request
            echo json_encode(["error" => "Id du jeu manquant on invalide"]);
            return;
        }

        // Get the game and check that he exist
        $gameRepo = new GameRepository();
        $gameId = (int)$_GET['id'];
        $game = $gameRepo->findById($gameId);

        if ($game == null) {
            http_response_code(400);
            echo json_encode(["error" => "Requête invalide"]);
            return;
        }

        // Now try to delete all attachements images(title,hero,gameMedias)
        try {
            $baseRoot = '/var/www/html/public';

            // Delete hero and title images
            $titlePicPath = $baseRoot . $game->getImageTitlePath();
            $heroTitlePath = $baseRoot . $game->getImageHeroPath();
            if (file_exists($titlePicPath)) unlink($titlePicPath);
            if (file_exists($heroTitlePath)) unlink ($heroTitlePath);

            // Delete game's medias
            $gameMediaRepo = new GameMediaRepository();
            $gameMedias = $gameMediaRepo->findByGameId($gameId);
            if (!empty($gameMedias)) {
                foreach ($gameMedias as $media) {
                    $mediaPath = $baseRoot . $media->getFilePath();
                    if (file_exists($mediaPath)) unlink($mediaPath);
                }
            }

            // Delete the game in DB (will delete related users favorite and gamePegiDescriptor in cascade)
            $gameRepo->delete($gameId);

            http_response_code(200);
            echo json_encode(["message" => "Le jeu [" . $game->getGameName() . "] à été supprimé avec succès"]);

        } catch (\Exception $exception) {
            error_log('Error while deleting the game [ID ' . $gameId . '] : ' . $exception->getMessage());
            http_response_code(500);
            echo json_encode(["error" => "Une erreur est survenue lors de la suppression du jeu [" . $game->getGameName() . "]"]);
        }
    }

    // [POST] /games
    // Admin only, used to create a game (need to send a multipart/form-data)
    public function post() : void {
        // Check that the user is an admin
        if (!AuthMiddleware::is_admin()) {
            http_response_code(403); // Forbidden
            echo json_encode(["error" => "Accès réservé aux administrateurs"]);
            return;
        }

        // Initialize the constraints constants value
        $authorizedFileExtensions = ["png", "jpg", "jpeg", "webp"];
        $maxSizePerFile = 10 * 1024 * 1024; // 10MB in bytes
        $maxTotalSize = 50 * 1024 * 1024; // 50MB in bytes
        $totalSize = 0;
        $uploadDir = '/var/www/html/public/img/games/'; // Absolute path to the shared uploads folder with the frontend
        // Create the folder if not existant (not supposed to happen due to the shared volume)
        if (!is_dir($uploadDir)) {
            // Only www-data can write in the file, other can only read and execute
            mkdir($uploadDir, 0755, true);
        }

        // Get and clean all string/int fields
        // (this time using $_POST because of multipart/form-data instead of JSON)
        $gameTitle = trim($_POST['gameTitle'] ?? '');
        $gameDesc = trim($_POST['gameDesc'] ?? '');
        $gamePrice = filter_var($_POST['gamePrice'] ?? 0 , FILTER_VALIDATE_FLOAT);

        // Get and clean Enums fields
        $gameType = GameType::tryFrom($_POST['gameType'] ?? '' );
        $pegiAge = PegiAge::tryFrom($_POST['gamePegiAge'] ?? '' );

        // Get and clean GamePegiDescriptors optional array
        $pegiDescriptorsIds = $_POST['gamePegiDescriptors'] ?? [];

        // Validation of the fields
        if (empty($gameTitle) || empty($gameDesc) || $gamePrice === false) {
            http_response_code(400); // Bad request
            echo json_encode(["error" => "Veuillez remplir correctement les champs obligatoires (Titre, Description, Prix)"]);
            return;
        }
        if ($gameType === null) {
            http_response_code(400);
            echo json_encode(["error" => "Le type de jeu sélectionné est invalide"]);
            return;
        }
        if ($pegiAge === null) {
            http_response_code(400);
            echo json_encode(["error" => "La restriction PEGI sélectionnée est invalide"]);
            return;
        }
        if (!isset($_FILES['gameTitlePic']) || $_FILES['gameTitlePic']['error'] !== UPLOAD_ERR_OK ||
            !isset($_FILES['gameHeroPic']) || $_FILES['gameHeroPic']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(["error" => "Les images de titre et de héros sont obligatoires et doivent être valides"]);
            return;
        }
        // Check that the gameName isn't already used
        $gameRepo = new GameRepository();
        if ($gameRepo->findByName($gameTitle) !== null) {
            http_response_code(409); // Conflict
            echo json_encode(["error" => "Un jeu avec le même titre existe déjà"]);
            return;
        }

        // Now we check the images sizes and extensions
        $titlePicExtension = strtolower(pathinfo($_FILES['gameTitlePic']['name'], PATHINFO_EXTENSION));
        $heroPicExtension = strtolower(pathinfo($_FILES['gameHeroPic']['name'], PATHINFO_EXTENSION));

        if ($_FILES['gameTitlePic']['size'] > $maxSizePerFile || $_FILES['gameHeroPic']['size'] > $maxSizePerFile) {
            http_response_code(400);
            echo json_encode(["error" => "L'image de titre ou héros dépasse la limite de 10MB"]);
            return;
        }
        if (!in_array($titlePicExtension, $authorizedFileExtensions) || !in_array($heroPicExtension, $authorizedFileExtensions)) {
            http_response_code(400);
            echo json_encode(["error" => "Seuls les fichiers avec les extensions (.png, .jpg, .jpeg, .webp) sont autorisés"]);
            return;
        }
        $totalSize += $_FILES['gameTitlePic']['size'] + $_FILES['gameHeroPic']['size'];

        // Prepare the gameTitle and gameHero names and paths
        $titlePicName = uniqid('title_') . '.' . $titlePicExtension;
        $heroPicName = uniqid('hero_') . '.' . $heroPicExtension;
        $titlePicDestination = $uploadDir . $titlePicName;
        $heroPicDestination = $uploadDir . $heroPicName;

        // Create an array that will contains the path of all uploaded files, this will allow us to unlink all file if something wrong happen
        $uploadedFiles = [];

        // Move the files in their directory
        if (move_uploaded_file($_FILES['gameTitlePic']['tmp_name'], $titlePicDestination) &&
            move_uploaded_file($_FILES['gameHeroPic']['tmp_name'], $heroPicDestination)) {
            // Add heroPic and titlePic to the uploaded file their move worked
            $uploadedFiles[] = $titlePicDestination;
            $uploadedFiles[] = $heroPicDestination;

            // The relative path to save in the DB
            $titlePicDbPath = '/img/games/' . $titlePicName;
            $heroPicDbPath = '/img/games/' . $heroPicName;

            // Create the new game
            $newGame = new Game(
                $gameTitle,
                $gamePrice,
                $gameType,
                $gameDesc,
                $heroPicDbPath,
                $titlePicDbPath,
                $pegiAge
            );

            // Get the PDO instance to do a transaction (allow us to abort if something goes wrong)
            $pdo = DatabaseConnection::getInstance();
            try {
                $pdo->beginTransaction();

                // Insert the game
                $gameRepo->insert($newGame);
                $newGameId = $newGame->getId();

                // Now we handle the insertion of the all the PEGI descriptors (if there any)
                if (!empty($pegiDescriptorsIds)) {
                    $gamePegiDescriptorRepo = new GamePegiDescriptorRepository();
                    foreach ($pegiDescriptorsIds as $descriptorsId) {
                        $descriptorLink = new GamePegiDescriptor($newGameId, (int)$descriptorsId);
                        $gamePegiDescriptorRepo->insert($descriptorLink);
                    }
                }

                // Now we handle the game medias (aditionnal images)
                // we check that the name of the first list's element isn't empty, because when a user click on 'browse' and
                // don't select anything it upload ['gamePictures']['name'][0] will contain empty string " "
                if (isset($_FILES['gamePictures']) && !empty($_FILES['gamePictures']['name'][0])) {
                    // Max 6 images
                    $imagesCount = count($_FILES['gamePictures']['name']);
                    if ($imagesCount > 6) {
                        throw new \Exception("Erreur : maximum 6 images additionnelles autorisées");
                    }

                    $gameMediaRepo = new GameMediaRepository();

                    // Parcours each game media to write them in the /img/games folder and insert them in the DB
                    foreach ($_FILES['gamePictures']['size'] as $index => $size) {
                        if ($_FILES['gamePictures']['error'][$index] === UPLOAD_ERR_INI_SIZE) {
                            throw new \Exception("Le fichier " . ($index + 1) . " dépasse la limite autorisée par PHP (10MB)");
                        }
                        if ($size > $maxSizePerFile) {
                            throw new \Exception("Le fichier " . ($index + 1) . " dépasse 10MB");
                        }
                        $totalSize += $size;
                        if ($totalSize > $maxTotalSize) {
                            throw new \Exception("La taille total de fichiers dépasse 50MB");
                        }

                        // Generate the name and path of the game media and then insert it
                        if ($_FILES['gamePictures']['error'][$index] === UPLOAD_ERR_OK) {
                            $pictureExtension = strtolower(pathinfo($_FILES['gamePictures']['name'][$index], PATHINFO_EXTENSION));
                            // Check that the extension is authorized
                            if (in_array($pictureExtension, $authorizedFileExtensions)) {
                                $pictureName = uniqid('media_') . '.' . $pictureExtension;
                                $pictureDestination = $uploadDir . $pictureName;
                                // Check that it can be moved to the right folder
                                if (move_uploaded_file($_FILES['gamePictures']['tmp_name'][$index], $pictureDestination)) {
                                    // Finish the insertion
                                    $uploadedFiles[] = $pictureDestination;
                                    $mediaDbPath = '/img/games/' . $pictureName;
                                    $newMedia = new GameMedia($mediaDbPath, $newGameId);
                                    $gameMediaRepo->insert($newMedia);
                                }
                            } else {
                                throw new \Exception("Le fichier " . ($index + 1) . " a une extension non authorisée");
                            }
                        }
                    }
                }

                // The SQL transction suceed
                $pdo->commit();

                // If not already done, unlock the achievement "Disque Additionnel"
                // TODO: Implement the AchievementService to unlock "Disque Additionnel"
                // $achievementService = new AchievementService();
                // $achievementService->unlockSpecificAchievement((int)$_SESSION['userId'], "Disque Additionnel");

                http_response_code(201); // Created
                echo json_encode([
                    "message" => "Jeu ajouté avec succès",
                    "gameId" => $newGameId
                ]);

            } catch (\Exception $exception) {
                // An SQL error occured or an Exception has been thrown, we abort the pdo transaction (rollback)
                $pdo->rollBack();

                // We remove every uploaded files to avoid orphans
                foreach ($uploadedFiles as $filePath) {
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                http_response_code(500); // Internal error
                echo json_encode(["error" => "Erreur lors de l'enregistrement du jeu : " . $exception->getMessage()]);
            }

        } else {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors du déplacement des images Hero et Title sur le serveur"]);
        }
    }
}