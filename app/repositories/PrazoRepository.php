<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use PDO;

class PrazoRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function getPrazosByCliente(int $clienteId): array
    {
        $sql = "SELECT p.* FROM prazos p
                LEFT JOIN marcas m ON p.marca_id = m.id
                LEFT JOIN patentes pat ON p.patente_id = pat.id
                LEFT JOIN clientes c ON (m.cliente_id = c.id OR pat.cliente_id = c.id)
                WHERE c.id = :clienteId
                ORDER BY p.data_vencimento ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['clienteId' => $clienteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllPrazosComProcesso(?int $usuarioId = null): array
    {
        $sql = "SELECT 
                    p.*,
                    COALESCE(m.numero_processo, pat.numero_processo) as numero_processo,
                    COALESCE(m.cliente_id, pat.cliente_id) as cliente_id
                FROM prazos p
                LEFT JOIN marcas m ON p.marca_id = m.id
                LEFT JOIN patentes pat ON p.patente_id = pat.id
                LEFT JOIN clientes c ON (m.cliente_id = c.id OR pat.cliente_id = c.id)";

        if ($usuarioId) {
            $sql .= " WHERE c.usuario_id = :usuarioId";
        }

        $sql .= " ORDER BY p.data_vencimento ASC";

        $stmt = $this->conn->prepare($sql);

        if ($usuarioId) {
            $stmt->execute(['usuarioId' => $usuarioId]);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(array $data): bool
    {
        $sql = "INSERT INTO prazos (marca_id, patente_id, tipo, data_vencimento, data_alerta_30, data_alerta_15, data_alerta_7, status, observacoes)
                VALUES (:marca_id, :patente_id, :tipo, :data_vencimento, :data_alerta_30, :data_alerta_15, :data_alerta_7, :status, :observacoes)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function deleteByMarca(int $marcaId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM prazos WHERE marca_id = :marcaId");
        return $stmt->execute(['marcaId' => $marcaId]);
    }

    public function deleteByPatente(int $patenteId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM prazos WHERE patente_id = :patenteId");
        return $stmt->execute(['patenteId' => $patenteId]);
    }

    public function countPrazosCriticos(?int $usuarioId = null): int
{
    $sql = "SELECT COUNT(*) as total FROM prazos p
            LEFT JOIN marcas m ON p.marca_id = m.id
            LEFT JOIN patentes pat ON p.patente_id = pat.id
            LEFT JOIN clientes c ON (m.cliente_id = c.id OR pat.cliente_id = c.id)
            WHERE p.status = 'pendente' 
            AND p.data_vencimento <= CURDATE() + INTERVAL 30 DAY";

    if ($usuarioId) {
        $sql .= " AND c.usuario_id = :usuarioId";
    }

    $stmt = $this->conn->prepare($sql);

    if ($usuarioId) {
        $stmt->execute(['usuarioId' => $usuarioId]);
    } else {
        $stmt->execute();
    }

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int) $result['total'];
}

public function getPrazosCriticosDoUsuario(int $usuarioId): array
{
    $sql = "SELECT p.*, 
                   COALESCE(m.numero_processo, pat.numero_processo) as numero_processo
            FROM prazos p
            LEFT JOIN marcas m ON p.marca_id = m.id
            LEFT JOIN patentes pat ON p.patente_id = pat.id
            LEFT JOIN clientes c ON (m.cliente_id = c.id OR pat.cliente_id = c.id)
            WHERE c.usuario_id = :usuarioId
              AND p.status = 'pendente'
              AND p.data_vencimento <= CURDATE() + INTERVAL 30 DAY
            ORDER BY p.data_vencimento ASC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute(['usuarioId' => $usuarioId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}