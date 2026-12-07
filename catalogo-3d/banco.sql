-- Cria o banco de dados
CREATE DATABASE IF NOT EXISTS catalogo_3d CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_3d;

-- Tabela de usuários administradores
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- Insere o usuário padrão
INSERT INTO usuarios (usuario, senha) VALUES ('admin', '123456');

-- Tabela de produtos 3D
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    valor DECIMAL(10, 2) NOT NULL,
    imagem VARCHAR(255) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserindo 2 produtos de exemplo para a vitrine não começar vazia
INSERT INTO produtos (categoria, descricao, valor, imagem) VALUES 
('Suporte para Celular', 'Suporte articulado impresso em PLA de alta resistência, ideal para mesa de escritório.', 35.00, 'https://via.placeholder.com/400x300.png?text=Suporte+Celular+3D'),
('Brinquedos', 'Polvo articulado flexível impresso em 3D sem necessidade de montagem.', 25.50, 'https://via.placeholder.com/400x300.png?text=Polvo+Articulado+3D');