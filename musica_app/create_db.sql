CREATE DATABASE IF NOT EXISTS banco_musicas;
USE banco_musicas;
CREATE TABLE IF NOT EXISTS musica (
    id_musica INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    duracao FLOAT NOT NULL,
    compositor VARCHAR(100) NOT NULL,
    album VARCHAR(100) NOT NULL
);
