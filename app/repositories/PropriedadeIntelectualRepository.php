<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\PropriedadeIntelectual;
use PDO;

class PropriedadeIntelectualRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getPropriedades(): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM propriedade_intelectual ORDER BY idPropriedadeIntelectual DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPropriedadeById(int $id): array|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM propriedade_intelectual WHERE idPropriedadeIntelectual = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function savePropriedade(PropriedadeIntelectual $pi): bool
    {
        $sql  = "INSERT INTO propriedade_intelectual (numeroProcessoInpiPropriedadeIntelectual, dataConcessaoPropriedadeIntelectual, statusPropriedadeIntelectual) VALUES (:num, :data, :status)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':num',    $pi->getNumeroProcessoInpi());
        $stmt->bindValue(':data',   $pi->getDataConcessao());
        $stmt->bindValue(':status', $pi->getStatus());
        return $stmt->execute();
    }

    public function updatePropriedade(PropriedadeIntelectual $pi): bool
    {
        $sql  = "UPDATE propriedade_intelectual SET numeroProcessoInpiPropriedadeIntelectual=:num, dataConcessaoPropriedadeIntelectual=:data, statusPropriedadeIntelectual=:status WHERE idPropriedadeIntelectual=:id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':num',    $pi->getNumeroProcessoInpi());
        $stmt->bindValue(':data',   $pi->getDataConcessao());
        $stmt->bindValue(':status', $pi->getStatus());
        $stmt->bindValue(':id',     $pi->getIdPropriedadeIntelectual());
        return $stmt->execute();
    }

    public function deletePropriedade(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM propriedade_intelectual WHERE idPropriedadeIntelectual = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
