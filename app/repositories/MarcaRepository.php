<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Marca;
use PDO;

class MarcaRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function getAllByCliente(int $clienteId, ?int $usuarioId = null): array
    {
        $sql = "SELECT m.* FROM marcas m 
                INNER JOIN clientes c ON m.cliente_id = c.id 
                WHERE m.cliente_id = :clienteId";
        
        if ($usuarioId) {
            $sql .= " AND c.usuario_id = :usuarioId";
        }
        
        $sql .= " ORDER BY m.data_deposito DESC";
        
        $stmt = $this->conn->prepare($sql);
        $params = ['clienteId' => $clienteId];
        if ($usuarioId) $params['usuarioId'] = $usuarioId;
        
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?Marca
    {
        $stmt = $this->conn->prepare("SELECT * FROM marcas WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? Marca::fromArray($data) : null;
    }

    public function save(Marca $marca): bool
    {
        $sql = "INSERT INTO marcas (cliente_id, numero_processo, titular, classe_nice, status, data_deposito, 
                data_concessao, data_vencimento, data_proxima_anuidade, data_renovacao, apresentacao, observacoes) 
                VALUES (:cliente_id, :numero_processo, :titular, :classe_nice, :status, :data_deposito, 
                :data_concessao, :data_vencimento, :data_proxima_anuidade, :data_renovacao, :apresentacao, :observacoes)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'cliente_id' => $marca->getClienteId(),
            'numero_processo' => $marca->getNumeroProcesso(),
            'titular' => $marca->getTitular(),
            'classe_nice' => $marca->getClasseNice(),
            'status' => $marca->getStatus(),
            'data_deposito' => $marca->getDataDeposito(),
            'data_concessao' => $marca->getDataConcessao(),
            'data_vencimento' => $marca->getDataVencimento(),
            'data_proxima_anuidade' => $marca->getDataProximaAnuidade(),
            'data_renovacao' => $marca->getDataRenovacao(),
            'apresentacao' => $marca->getApresentacao(),
            'observacoes' => $marca->getObservacoes()
        ]);
    }

    public function update(Marca $marca): bool
    {
        $sql = "UPDATE marcas SET numero_processo = :numero_processo, titular = :titular, classe_nice = :classe_nice,
                status = :status, data_deposito = :data_deposito, data_concessao = :data_concessao,
                data_vencimento = :data_vencimento, data_proxima_anuidade = :data_proxima_anuidade,
                data_renovacao = :data_renovacao, apresentacao = :apresentacao, observacoes = :observacoes
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $marca->getId(),
            'numero_processo' => $marca->getNumeroProcesso(),
            'titular' => $marca->getTitular(),
            'classe_nice' => $marca->getClasseNice(),
            'status' => $marca->getStatus(),
            'data_deposito' => $marca->getDataDeposito(),
            'data_concessao' => $marca->getDataConcessao(),
            'data_vencimento' => $marca->getDataVencimento(),
            'data_proxima_anuidade' => $marca->getDataProximaAnuidade(),
            'data_renovacao' => $marca->getDataRenovacao(),
            'apresentacao' => $marca->getApresentacao(),
            'observacoes' => $marca->getObservacoes()
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM marcas WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function buscarMarcasSimilares(string $termo, int $classeNice, float $limiteSimilaridade = 70): array
{
    $stmt = $this->conn->prepare("
        SELECT m.*, c.nome as nome_cliente 
        FROM marcas m
        INNER JOIN clientes c ON m.cliente_id = c.id
        WHERE m.classe_nice = :classeNice
    ");
    $stmt->execute(['classeNice' => $classeNice]);
    $marcas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $resultados = [];

    foreach ($marcas as $marca) {
        $similaridade = calcularSimilaridade($termo, $marca['numero_processo'] . ' ' . $marca['titular']);

        if ($similaridade >= $limiteSimilaridade) {
            $marca['similaridade'] = $similaridade;
            $resultados[] = $marca;
        }
    }

    usort($resultados, fn($a, $b) => $b['similaridade'] <=> $a['similaridade']);

    return $resultados;
}

public function findByNumeroProcessoAndUsuario(string $numeroProcesso, int $usuarioId): ?array
{
    $sql = "SELECT m.* FROM marcas m
            INNER JOIN clientes c ON m.cliente_id = c.id
            WHERE m.numero_processo = :numeroProcesso 
              AND c.usuario_id = :usuarioId
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([
        'numeroProcesso' => $numeroProcesso,
        'usuarioId' => $usuarioId
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

public function getConnection(): PDO
{
    return $this->conn;
}

}