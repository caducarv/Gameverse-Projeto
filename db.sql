CREATE DATABASE IF NOT EXISTS gameverse;
USE gameverse;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    cpf VARCHAR(150) NOT NULL UNIQUE,
    endereco VARCHAR(255) NOT NULL,
    admin TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    categoria VARCHAR(100)
);

INSERT INTO produtos (nome, preco, categoria) VALUES
('Notebook Gamer', 4500.00, 'Eletrônicos'),
('Fone', 149.99, 'Acessório'),
('Jogo PS5', 399.90, 'Jogos'),
('PS5', 5290.00, 'Console'),
('Teclado Gamer', 189.90, 'Acessório');

INSERT INTO usuarios (nome, email, senha, cpf, endereco, admin) VALUES
('Aliane Fernandes', 'aliane@gmail.com', '123456', '05065110', 'emilio goeldi', 1);