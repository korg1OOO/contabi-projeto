<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use app\helpers\SimilaridadeHelper;
use PDO;
use PDOStatement;

class MarcaInpiRepository
{
    private PDO $conn;
    private ?PDOStatement $stmtSalvar = null;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function salvar(array $dados): bool
    {
        $sql = 'INSERT INTO marcas_inpi (numero_processo, nome_marca, nome_normalizado, chave_fonetica, titular, classe_nice, status, apresentacao, data_deposito, numero_revista)
                VALUES (:numero_processo, :nome_marca, :nome_normalizado, :chave_fonetica, :titular, :classe_nice, :status, :apresentacao, :data_deposito, :numero_revista)
                ON DUPLICATE KEY UPDATE nome_marca = VALUES(nome_marca), nome_normalizado = VALUES(nome_normalizado), chave_fonetica = VALUES(chave_fonetica), titular = VALUES(titular), status = VALUES(status), apresentacao = VALUES(apresentacao), data_deposito = VALUES(data_deposito), numero_revista = VALUES(numero_revista), atualizado = CURRENT_TIMESTAMP';
        if ($this->stmtSalvar === null) {
            $this->stmtSalvar = $this->conn->prepare($sql);
        }
        return $this->stmtSalvar->execute($dados);
    }

    public function buscarColisoes(string $termo, int $classeNice, float $limite = 70): array
    {
        $stmt = $this->conn->prepare('SELECT numero_processo, nome_marca, titular, classe_nice, status, apresentacao, data_deposito, numero_revista FROM marcas_inpi WHERE classe_nice = :classe_nice ORDER BY atualizado DESC LIMIT 8000');
        $stmt->execute(['classe_nice' => $classeNice]);
        $resultados = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $marca) {
            $analise = SimilaridadeHelper::analisar($termo, $marca['nome_marca']);
            if ($analise['similaridade'] < $limite) {
                continue;
            }
            $resultados[] = array_merge($marca, $analise);
        }
        usort($resultados, fn(array $a, array $b) => $b['similaridade'] <=> $a['similaridade']);
        return array_slice($resultados, 0, 200);
    }

    public function resumoBase(): array
    {
        $stmt = $this->conn->query('SELECT COUNT(*) total, MAX(numero_revista) ultima_revista, MAX(atualizado) atualizado FROM marcas_inpi');
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'ultima_revista' => null, 'atualizado' => null];
    }
}
