<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use PDO;

class ClienteRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function getClientes(?int $usuarioId = null): array
    {
        if ($usuarioId) {
            $stmt = $this->conn->prepare("SELECT * FROM clientes WHERE usuario_id = :usuarioId ORDER BY nome ASC");
            $stmt->execute(['usuarioId' => $usuarioId]);
        } else {
            $stmt = $this->conn->prepare("SELECT * FROM clientes ORDER BY nome ASC");
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClienteById(int $id): array|false
    {
        $stmt = $this->conn->prepare("SELECT * FROM clientes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function saveCliente(array $data): bool
    {
        $sql = "INSERT INTO clientes (usuario_id, nome, tipo_pessoa, cpf_cnpj, email, telefone, endereco, observacoes) 
                VALUES (:usuario_id, :nome, :tipo_pessoa, :cpf_cnpj, :email, :telefone, :endereco, :observacoes)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function updateCliente(array $data): bool
    {
        $sql = "UPDATE clientes SET nome = :nome, tipo_pessoa = :tipo_pessoa, cpf_cnpj = :cpf_cnpj, 
                email = :email, telefone = :telefone, endereco = :endereco, observacoes = :observacoes 
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function deleteCliente(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM clientes WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}