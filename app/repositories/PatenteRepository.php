<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Patente;
use PDO;

class PatenteRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function getAllByCliente(int $clienteId, ?int $usuarioId = null): array
    {
        $sql = "SELECT p.* FROM patentes p 
                INNER JOIN clientes c ON p.cliente_id = c.id 
                WHERE p.cliente_id = :clienteId";
        
        if ($usuarioId) {
            $sql .= " AND c.usuario_id = :usuarioId";
        }
        
        $sql .= " ORDER BY p.data_deposito DESC";
        
        $stmt = $this->conn->prepare($sql);
        $params = ['clienteId' => $clienteId];
        if ($usuarioId) $params['usuarioId'] = $usuarioId;
        
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?Patente
    {
        $stmt = $this->conn->prepare("SELECT * FROM patentes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? Patente::fromArray($data) : null;
    }

    public function save(Patente $patente): bool
    {
        $sql = "INSERT INTO patentes (cliente_id, numero_processo, titular, status, data_deposito, data_concessao,
                data_vencimento, tipo_patente, inventores, resumo, data_proxima_anuidade, observacoes)
                VALUES (:cliente_id, :numero_processo, :titular, :status, :data_deposito, :data_concessao,
                :data_vencimento, :tipo_patente, :inventores, :resumo, :data_proxima_anuidade, :observacoes)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'cliente_id' => $patente->getClienteId(),
            'numero_processo' => $patente->getNumeroProcesso(),
            'titular' => $patente->getTitular(),
            'status' => $patente->getStatus(),
            'data_deposito' => $patente->getDataDeposito(),
            'data_concessao' => $patente->getDataConcessao(),
            'data_vencimento' => $patente->getDataVencimento(),
            'tipo_patente' => $patente->getTipoPatente(),
            'inventores' => $patente->getInventores(),
            'resumo' => $patente->getResumo(),
            'data_proxima_anuidade' => $patente->getDataProximaAnuidade(),
            'observacoes' => $patente->getObservacoes()
        ]);
    }

    public function update(Patente $patente): bool
    {
        $sql = "UPDATE patentes SET numero_processo = :numero_processo, titular = :titular, status = :status,
                data_deposito = :data_deposito, data_concessao = :data_concessao, data_vencimento = :data_vencimento,
                tipo_patente = :tipo_patente, inventores = :inventores, resumo = :resumo,
                data_proxima_anuidade = :data_proxima_anuidade, observacoes = :observacoes
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $patente->getId(),
            'numero_processo' => $patente->getNumeroProcesso(),
            'titular' => $patente->getTitular(),
            'status' => $patente->getStatus(),
            'data_deposito' => $patente->getDataDeposito(),
            'data_concessao' => $patente->getDataConcessao(),
            'data_vencimento' => $patente->getDataVencimento(),
            'tipo_patente' => $patente->getTipoPatente(),
            'inventores' => $patente->getInventores(),
            'resumo' => $patente->getResumo(),
            'data_proxima_anuidade' => $patente->getDataProximaAnuidade(),
            'observacoes' => $patente->getObservacoes()
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM patentes WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function buscarPatentesSimilares(string $termo, ?string $tipoPatente = null, float $limiteSimilaridade = 70): array
{
    $sql = "SELECT p.*, c.nome as nome_cliente 
            FROM patentes p
            INNER JOIN clientes c ON p.cliente_id = c.id";

    if ($tipoPatente) {
        $sql .= " WHERE p.tipo_patente = :tipoPatente";
    }

    $stmt = $this->conn->prepare($sql);
    $params = [];
    if ($tipoPatente) $params['tipoPatente'] = $tipoPatente;

    $stmt->execute($params);
    $patentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $resultados = [];

    foreach ($patentes as $patente) {
        $similaridade = calcularSimilaridade($termo, $patente['numero_processo'] . ' ' . $patente['titular']);

        if ($similaridade >= $limiteSimilaridade) {
            $patente['similaridade'] = $similaridade;
            $resultados[] = $patente;
        }
    }

    usort($resultados, fn($a, $b) => $b['similaridade'] <=> $a['similaridade']);

    return $resultados;
}

public function findByNumeroProcessoAndUsuario(string $numeroProcesso, int $usuarioId): ?array
{
    $sql = "SELECT p.* FROM patentes p
            INNER JOIN clientes c ON p.cliente_id = c.id
            WHERE p.numero_processo = :numeroProcesso 
              AND c.usuario_id = :usuarioId
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([
        'numeroProcesso' => $numeroProcesso,
        'usuarioId' => $usuarioId
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

public function getConnection(): \PDO
{
    return $this->conn;
}
}