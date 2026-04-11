<?php
namespace App\Controller;

use App\Repository\GameMediaRepository;
use App\Repository\GamePegiDescriptorRepository;
use App\Repository\GameRepository;
use App\Repository\PegiDescriptorRepository;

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
}