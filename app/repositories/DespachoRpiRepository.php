<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use PDO;

class DespachoRpiRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function save(array $data): bool
    {
        $sql = "INSERT INTO despachos_rpi 
                (numero_revista, data_publicacao, numero_processo, codigo_despacho, descricao, marca_id, patente_id, processado)
                VALUES (:numero_revista, :data_publicacao, :numero_processo, :codigo_despacho, :descricao, :marca_id, :patente_id, :processado)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function getDespachosByUsuario(int $usuarioId): array
{
    $sql = "SELECT d.*, 
                   COALESCE(m.numero_processo, p.numero_processo) as numero_processo,
                   COALESCE(m.titular, p.titular) as titular
            FROM despachos_rpi d
            LEFT JOIN marcas m ON d.marca_id = m.id
            LEFT JOIN patentes p ON d.patente_id = p.id
            LEFT JOIN clientes c ON (m.cliente_id = c.id OR p.cliente_id = c.id)
            WHERE c.usuario_id = :usuarioId
            ORDER BY d.data_publicacao DESC, d.id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute(['usuarioId' => $usuarioId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function marcarComoProcessado(int $id): bool
{
    $stmt = $this->conn->prepare("UPDATE despachos_rpi SET processado = 1 WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}

public function getDespachoById(int $id): array|false
{
    $stmt = $this->conn->prepare("SELECT * FROM despachos_rpi WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getConnection(): \PDO
{
    return $this->conn;
}
}