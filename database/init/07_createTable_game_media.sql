CREATE TABLE game_media (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    file_path VARCHAR(500) NOT NULL,
    id_game BIGINT NOT NULL,
    -- Lorsqu'un jeu est supprimé, on supprime automatiquement
    -- les lignes "game_media" rattachée(s) au jeu
    FOREIGN KEY (id_game) REFERENCES game(id) ON DELETE CASCADE
);