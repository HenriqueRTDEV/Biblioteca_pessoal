SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS estante_uc12 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE estante_uc12;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    paginas INT NOT NULL,
    entrada DATE NOT NULL,
    genero_id INT NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (genero_id) REFERENCES generos(id)
);

INSERT IGNORE INTO usuarios (nome, login, senha) VALUES
('Henrique Pereira','henrique','$2y$12$VBLeZrINewgnIwx9o7ucX./r2QbCM2GCUOB7Sx.7bXEgLfCdX9lMy');

INSERT IGNORE INTO generos (id,nome) VALUES
(1,'Romance'),(2,'Ficção científica'),(3,'Contos'),(4,'Fantasia'),(5,'Poesia'),(6,'Não ficção');

INSERT IGNORE INTO livros (id,titulo,autor,paginas,entrada,genero_id) VALUES
(1,'Dom Casmurro','Machado de Assis',256,'2026-03-15',1),
(2,'A hora da estrela','Clarice Lispector',88,'2026-04-10',1),
(3,'Fahrenheit 451','Ray Bradbury',216,'2026-05-22',2);
