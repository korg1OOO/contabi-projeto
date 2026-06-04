<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Patente;
use PDO;

class PatenteRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getPatentesByPropriedade(int $idPi): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM patente WHERE propriedade_intelectual_idPropriedadeIntelectual = :id");
        $stmt->bindValue(':id', $idPi);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function savePatente(Patente $p): bool
    {
        $stmt = $this->connection->prepare("INSERT INTO patente (tipoPatente, propriedade_intelectual_idPropriedadeIntelectual) VALUES (:tipo, :piId)");
        $stmt->bindValue(':tipo', $p->getTipoPatente());
        $stmt->bindValue(':piId', $p->getPropriedadeIntelectualId());
        return $stmt->execute();
    }

    public function deletePatente(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM patente WHERE idPatente = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
