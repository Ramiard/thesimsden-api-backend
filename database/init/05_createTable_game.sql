CREATE TABLE game (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    game_name VARCHAR(255) UNIQUE NOT NULL,
    price DECIMAL(6,2) NOT NULL,
    game_type ENUM ('pc','console','smartphone') NOT NULL,
    game_desc TEXT NOT NULL,
    image_hero_path VARCHAR(500) NOT NULL,
    image_title_path VARCHAR(500) NOT NULL,
    favorites_number INT DEFAULT 0 NOT NULL,
    pegi_age ENUM ('3','7','12','16','18')  NOT NULL
);