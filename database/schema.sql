CREATE DATABASE IF NOT EXISTS techos_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE techos_db;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  perfil ENUM('ATENDENTE', 'TECNICO', 'ADMIN') NOT NULL DEFAULT 'TECNICO',
  especialidade VARCHAR(100) NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  telefone VARCHAR(25) NOT NULL,
  documento VARCHAR(25) NOT NULL UNIQUE,
  endereco VARCHAR(200) NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS equipamentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  modelo VARCHAR(120) NOT NULL,
  numero_serie VARCHAR(100) UNIQUE,
  observacoes TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_equipamentos_cliente
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS ordens_servico (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  equipamento_id INT NOT NULL,
  tecnico_id INT NULL,
  descricao_defeito TEXT NOT NULL,
  status ENUM('ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA') NOT NULL DEFAULT 'ABERTA',
  valor_servico DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  data_abertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_conclusao DATETIME NULL,
  CONSTRAINT fk_os_cliente
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_os_equipamento
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_os_tecnico
    FOREIGN KEY (tecnico_id) REFERENCES usuarios(id)
    ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE INDEX idx_os_status ON ordens_servico(status);
CREATE INDEX idx_os_data_abertura ON ordens_servico(data_abertura);

-- Dados iniciais de exemplo (senha: 123456)
INSERT INTO usuarios (nome, email, senha_hash, perfil, especialidade)
VALUES ('Samella Silva', 'samella@techos.com', '$2a$10$CwTycUXWue0N6NicStup..O6K7u0R8tX3eI4uQ5p1R9z3m6j2K1W.', 'TECNICO', 'Hardware e Redes')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

INSERT INTO clientes (nome, telefone, documento, endereco)
VALUES ('Cliente Teste SENAI', '(81) 99999-0000', '123.456.789-00', 'Belo Jardim - PE')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

INSERT INTO equipamentos (cliente_id, modelo, numero_serie, observacoes)
VALUES (1, 'Notebook Dell Latitude', 'SN-DEL-001', 'Entrou sem ligar')
ON DUPLICATE KEY UPDATE modelo = VALUES(modelo);
