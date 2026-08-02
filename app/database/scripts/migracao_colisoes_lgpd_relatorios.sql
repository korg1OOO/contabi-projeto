CREATE TABLE IF NOT EXISTS marcas_inpi (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    numero_processo VARCHAR(30) NOT NULL,
    nome_marca VARCHAR(255) NOT NULL,
    nome_normalizado VARCHAR(255) NOT NULL,
    chave_fonetica VARCHAR(255) NOT NULL,
    titular VARCHAR(500) NULL,
    classe_nice INT NOT NULL,
    status VARCHAR(100) NULL,
    apresentacao VARCHAR(100) NULL,
    data_deposito DATE NULL,
    numero_revista VARCHAR(20) NULL,
    atualizado TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_marcas_inpi_processo_classe (numero_processo, classe_nice),
    INDEX idx_marcas_inpi_classe (classe_nice),
    INDEX idx_marcas_inpi_nome (nome_normalizado),
    INDEX idx_marcas_inpi_fonetica (chave_fonetica),
    INDEX idx_marcas_inpi_revista (numero_revista)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE r1 FROM relatorios_automaticos r1
INNER JOIN relatorios_automaticos r2
    ON r1.usuario_id = r2.usuario_id
    AND r1.periodo_inicial = r2.periodo_inicial
    AND r1.periodo_final = r2.periodo_final
    AND r1.id > r2.id;

ALTER TABLE relatorios_automaticos
    ADD UNIQUE KEY uk_relatorio_automatico_periodo (usuario_id, periodo_inicial, periodo_final);
