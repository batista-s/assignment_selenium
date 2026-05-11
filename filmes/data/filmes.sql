-- DROP DATABASE bd_filmes;
CREATE DATABASE bd_filmes;
USE bd_filmes;

-- DROP TABLE filme;
CREATE TABLE filme (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    diretor VARCHAR(50) NOT NULL,
    ano_lancamento INT NOT NULL,
    genero VARCHAR(50) NOT NULL,
);