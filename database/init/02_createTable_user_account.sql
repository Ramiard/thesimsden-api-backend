CREATE TABLE user_account (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_role ENUM ('user', 'admin') DEFAULT 'user' NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    date_joined DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
    last_login DATETIME NULL,
    id_profile_pic BIGINT DEFAULT 1 NOT NULL,

    FOREIGN KEY (id_profile_pic) REFERENCES profile_pic(id)
);