<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Cliente;
use PDO;

class ClienteRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getClientes(): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM cliente");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getClienteById(int $id): array|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM cliente WHERE idCliente = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function saveCliente(Cliente $c): bool
    {
        $sql  = "INSERT INTO cliente (Usuario_idUsuario, nomeCliente, tipoPessoaCliente, documentoIdentificadorCliente, procuracaoAnexaCliente) VALUES (:uid, :nome, :tipo, :doc, :proc)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':uid',  $c->getUsuarioIdUsuario());
        $stmt->bindValue(':nome', $c->getNomeCliente());
        $stmt->bindValue(':tipo', $c->getTipoPessoaCliente());
        $stmt->bindValue(':doc',  $c->getDocumentoIdentificadorCliente());
        $stmt->bindValue(':proc', $c->getProcuracaoAnexaCliente());
        return $stmt->execute();
    }

    public function updateCliente(Cliente $c): bool
    {
        $sql  = "UPDATE cliente SET nomeCliente=:nome, tipoPessoaCliente=:tipo, documentoIdentificadorCliente=:doc, procuracaoAnexaCliente=:proc WHERE idCliente=:id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome', $c->getNomeCliente());
        $stmt->bindValue(':tipo', $c->getTipoPessoaCliente());
        $stmt->bindValue(':doc',  $c->getDocumentoIdentificadorCliente());
        $stmt->bindValue(':proc', $c->getProcuracaoAnexaCliente());
        $stmt->bindValue(':id',   $c->getIdCliente());
        return $stmt->execute();
    }

    public function deleteCliente(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM cliente WHERE idCliente = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
