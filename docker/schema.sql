CREATE TABLE IF NOT EXISTS users (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(50)  NOT NULL,
    lastname  VARCHAR(50)  NOT NULL,
    image     VARCHAR(100) NOT NULL DEFAULT '',
    email     VARCHAR(120) NOT NULL,
    age       TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (firstname, lastname, email, age) VALUES
    ('Sara', 'Ahmadi', 'sara@example.com', 29),
    ('Daniel', 'García', 'daniel@example.com', 35),
    ('Leila', 'Karimi', 'leila@example.com', 41);
