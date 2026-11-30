-- ============================================================
-- uTorrent Azul - Loja de Jogos (versao final)
-- Banco de dados: utorrent_azul
--
-- Rodar no phpMyAdmin (aba Importar ou SQL) ou pelo terminal:
--   mysql -u root < utorrent_azul.sql
--
-- ATENCAO: o script apaga e recria o banco utorrent_azul
-- ============================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS utorrent_azul;
CREATE DATABASE utorrent_azul
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE utorrent_azul;

-- ----------------------------
-- usuarios = equipe da loja (acessam o painel)
-- admin: acesso total | gerente: tudo menos usuarios
-- ----------------------------
CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,
    tipo       ENUM('admin','gerente') NOT NULL DEFAULT 'gerente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- clientes = quem compra na loja (cadastro publico)
-- ----------------------------
CREATE TABLE clientes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    telefone   VARCHAR(20)  NOT NULL,
    senha      VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- categorias (antes era um texto solto dentro de games)
-- ----------------------------
CREATE TABLE categorias (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(50) NOT NULL UNIQUE,
    descricao VARCHAR(255)
) ENGINE=InnoDB;

-- ----------------------------
-- games
-- ----------------------------
CREATE TABLE games (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    titulo       VARCHAR(100) NOT NULL,
    descricao    TEXT,
    plataforma   ENUM('PC','PS5','Xbox','Switch') NOT NULL DEFAULT 'PC',
    preco        DECIMAL(10,2) NOT NULL,
    estoque      INT NOT NULL DEFAULT 0,
    imagem       VARCHAR(255),
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_games_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

-- ----------------------------
-- pedidos
-- ----------------------------
CREATE TABLE pedidos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id      INT NOT NULL,
    status          ENUM('pendente','pago','enviado','entregue','cancelado') NOT NULL DEFAULT 'pendente',
    forma_pagamento ENUM('pix','cartao','boleto') NOT NULL DEFAULT 'pix',
    total           DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedidos_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

-- ----------------------------
-- itens_pedido (resolve o N:N entre pedidos e games)
-- ----------------------------
CREATE TABLE itens_pedido (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id      INT NOT NULL,
    game_id        INT NOT NULL,
    quantidade     INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_itens_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_itens_game   FOREIGN KEY (game_id)   REFERENCES games(id)
) ENGINE=InnoDB;

-- ----------------------------
-- tentativas_login (bloqueio depois de 5 senhas erradas)
-- ----------------------------
CREATE TABLE tentativas_login (
    email         VARCHAR(150) PRIMARY KEY,
    tentativas    INT NOT NULL DEFAULT 0,
    bloqueado_ate DATETIME NULL
) ENGINE=InnoDB;


-- ============================================================
-- DADOS DE TESTE
-- ============================================================

-- senhas: admin123 (os dois admins) e gerente123
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Admin',        'admin@gamestock.com',   '$2y$10$yjrgoDHKwnKjjYh4Ig65tO1xrVryleCFGW9VcUleHz7JK6X0kc9qG', 'admin'),
('Evandro',      'evandro@gmail.com',     '$2y$10$yjrgoDHKwnKjjYh4Ig65tO1xrVryleCFGW9VcUleHz7JK6X0kc9qG', 'admin'),
('Camila Rocha', 'gerente@gamestock.com', '$2y$10$WktHSIzFPzwodOm1PhsyJ.dwdjM0rUVYfRmWOCur2fY.ndI2qUG.q', 'gerente');

-- senha de todos os clientes: 123456
INSERT INTO clientes (nome, email, telefone, senha) VALUES
('Pedro Almeida',   'pedro@gmail.com',    '(31) 99812-4455', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G'),
('Larissa Gomes',   'larissa@gmail.com',  '(31) 98741-2210', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G'),
('Rafael Nunes',    'rafael@hotmail.com', '(11) 97455-0318', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G'),
('Bianca Teixeira', 'bianca@gmail.com',   '(21) 99120-7764', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G');

INSERT INTO categorias (nome, descricao) VALUES
('Ação',     'Jogos de combate e muita adrenalina'),
('Aventura', 'Exploração e história'),
('RPG',      'Evolução de personagem, missões e escolhas'),
('Sandbox',  'Mundo aberto para construir e criar'),
('Esportes', 'Futebol, basquete e outros esportes'),
('Corrida',  'Carros e velocidade'),
('Terror',   'Suspense e sobrevivência');

INSERT INTO games (categoria_id, titulo, descricao, plataforma, preco, estoque, imagem) VALUES
(2, 'The Legend of Zelda: Breath of the Wild',
    'Uma épica aventura em mundo aberto pelos reinos de Hyrule, com exploração ilimitada e puzzles criativos.',
    'Switch', 299.99, 9, 'zelda.jpg'),
(1, 'God of War',
    'Jogo de ação com Kratos em uma jornada épica pela mitologia nórdica ao lado do filho Atreus.',
    'PS5', 249.99, 14, 'gow.jpg'),
(4, 'Minecraft',
    'Jogo de construção e sobrevivência em mundo aberto com possibilidades infinitas de criação.',
    'PC', 129.99, 19, 'minecraft.jpg'),
(2, 'Red Dead Redemption 2',
    'Uma épica aventura no Velho Oeste americano. Explore um vasto mundo aberto com gráficos deslumbrantes.',
    'PS5', 199.99, 8, 'rdr2.jpg'),
(5, 'FIFA 25',
    'Simulador de futebol com modo Ultimate Team aprimorado e muito realismo.',
    'PS5', 299.99, 23, 'fifa25.jpg'),
(3, 'Cyberpunk 2077',
    'RPG de ação em mundo aberto ambientado em Night City, uma cidade futurista dominada pela tecnologia.',
    'PC', 149.99, 11, 'cyberpunk.jpg'),
(3, 'Elden Ring',
    'Action RPG desafiador da FromSoftware em parceria com George R.R. Martin. Explore as Terras Intermédias.',
    'PS5', 249.99, 16, 'eldenring.jpg'),
(1, 'Grand Theft Auto V',
    'Mundo aberto de crime organizado em Los Santos. História com três protagonistas jogáveis.',
    'PC', 99.99, 27, 'gtav.jpg'),
(6, 'Forza Horizon 5',
    'Corrida em mundo aberto pelas paisagens do México, com centenas de carros.',
    'Xbox', 249.90, 6, NULL),
(7, 'Resident Evil 4',
    'Remake do clássico de terror e sobrevivência. Leon precisa resgatar a filha do presidente.',
    'PS5', 199.90, 4, NULL),
(2, 'Hollow Knight',
    'Metroidvania desenhado à mão, explorando o reino subterrâneo de Hallownest.',
    'PC', 46.99, 2, NULL),
(6, 'Gran Turismo 7',
    'Simulador de corrida com carros licenciados e modo carreira.',
    'PS5', 299.90, 0, NULL);

-- pedidos de exemplo (o estoque acima ja esta descontado)
INSERT INTO pedidos (cliente_id, status, forma_pagamento, total, created_at) VALUES
(1, 'entregue',  'pix',    229.98, '2026-06-14 10:22:00'),
(2, 'entregue',  'cartao', 249.99, '2026-07-03 19:40:00'),
(3, 'entregue',  'cartao', 599.98, '2026-08-21 15:05:00'),
(1, 'enviado',   'pix',    346.98, '2026-09-09 11:47:00'),
(4, 'pago',      'boleto', 399.98, '2026-10-15 08:30:00'),
(2, 'cancelado', 'pix',    199.99, '2026-10-28 21:12:00'),
(3, 'pendente',  'pix',    249.90, '2026-11-12 16:55:00'),
(4, 'pago',      'cartao', 449.97, '2026-11-18 13:20:00');

INSERT INTO itens_pedido (pedido_id, game_id, quantidade, preco_unitario) VALUES
(1, 8,  1,  99.99),
(1, 3,  1, 129.99),
(2, 7,  1, 249.99),
(3, 5,  2, 299.99),
(4, 1,  1, 299.99),
(4, 11, 1,  46.99),
(5, 2,  1, 249.99),
(5, 6,  1, 149.99),
(6, 4,  1, 199.99),
(7, 9,  1, 249.90),
(8, 7,  1, 249.99),
(8, 8,  2,  99.99);
