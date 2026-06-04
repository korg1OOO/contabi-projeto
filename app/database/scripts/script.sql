/*CASO NÃO TENHA O BANCO DE DADOS, USAR:*/
CREATE DATABASE IF NOT EXISTS db_contabi;

USE db_contabi;

CREATE TABLE IF NOT EXISTS usuario (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    nomeUsuario VARCHAR(255) NOT NULL,
    emailUsuario VARCHAR(255) NULL,
    telefoneUsuario VARCHAR(20) NOT NULL,
    senhaUsuario VARCHAR(255) NOT NULL,
    tipoPessoaUsuario VARCHAR(50) NOT NULL,
    documentoIdentificadorUsuario VARCHAR(100) NOT NULL,
    registroProfissionalUsuario VARCHAR(100) NOT NULL,
    comprovanteDomicilioUsuario VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS propriedade_intelectual (
    idPropriedadeIntelectual INT AUTO_INCREMENT PRIMARY KEY,
    numeroProcessoInpiPropriedadeIntelectual VARCHAR(100) NOT NULL,
    dataConcessaoPropriedadeIntelectual DATE NOT NULL,
    statusPropriedadeIntelectual VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cliente (
    idCliente INT AUTO_INCREMENT PRIMARY KEY,
    Usuario_idUsuario INT NOT NULL,
    nomeCliente VARCHAR(255) NOT NULL,
    tipoPessoaCliente VARCHAR(50) NOT NULL,
    documentoIdentificadorCliente VARCHAR(100) NOT NULL,
    procuracaoAnexaCliente VARCHAR(255) NOT NULL,
    CONSTRAINT fk_cliente_usuario FOREIGN KEY (Usuario_idUsuario) REFERENCES usuario (idUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS patente (
    idPatente INT AUTO_INCREMENT PRIMARY KEY,
    tipoPatente VARCHAR(100) NULL,
    propriedade_intelectual_idPropriedadeIntelectual INT NOT NULL,
    CONSTRAINT fk_patente_pi FOREIGN KEY (propriedade_intelectual_idPropriedadeIntelectual) REFERENCES propriedade_intelectual (idPropriedadeIntelectual)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS marca (
    idMarca INT AUTO_INCREMENT PRIMARY KEY,
    classeNiceMarca VARCHAR(100) NOT NULL,
    apresentacaoMarca VARCHAR(100) NOT NULL,
    propriedade_intelectual_idPropriedadeIntelectual INT NOT NULL,
    CONSTRAINT fk_marca_pi FOREIGN KEY (propriedade_intelectual_idPropriedadeIntelectual) REFERENCES propriedade_intelectual (idPropriedadeIntelectual)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS prazo (
    idPrazo INT AUTO_INCREMENT PRIMARY KEY,
    dataVencimentoPrazo DATE NOT NULL,
    foiNotificadoPrazo TINYINT(1) NOT NULL DEFAULT 0,
    dataInicioPrazo DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS despacho (
    idDespacho INT AUTO_INCREMENT PRIMARY KEY,
    tipoEventoDespacho VARCHAR(100) NULL,
    prazo_idPrazo INT NOT NULL,
    propriedade_intelectual_idPropriedadeIntelectual INT NOT NULL,
    CONSTRAINT fk_despacho_prazo FOREIGN KEY (prazo_idPrazo) REFERENCES prazo (idPrazo),
    CONSTRAINT fk_despacho_pi FOREIGN KEY (propriedade_intelectual_idPropriedadeIntelectual) REFERENCES propriedade_intelectual (idPropriedadeIntelectual)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuário admin padrão (senha: joao123)
INSERT INTO usuario 
    (nomeUsuario, emailUsuario, telefoneUsuario, senhaUsuario, tipoPessoaUsuario, documentoIdentificadorUsuario, registroProfissionalUsuario, comprovanteDomicilioUsuario)
VALUES 
    ('joaoadm', 'joao@contabi.com', '(41) 99999-0000', '$2b$10$29jsIqTGcp1eJcYv4RZAHeA8ReAbeaW27dBXrvk5/NGNXqW/04hwS', 'admin', '000.000.000-00', 'OAB/PR 00001', '');