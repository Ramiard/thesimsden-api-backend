CREATE TABLE achievement (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    achievement_name VARCHAR(50) NOT NULL UNIQUE,
    achievement_desc VARCHAR(255) DEFAULT NULL,
    icon_path VARCHAR(500) NOT NULL
);