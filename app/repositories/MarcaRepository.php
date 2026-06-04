<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Marca;
use PDO;

class MarcaRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getMarcasByPropriedade(int $idPi): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM marca WHERE propriedade_intelectual_idPropriedadeIntelectual = :id");
        $stmt->bindValue(':id', $idPi);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function saveMarca(Marca $m): bool
    {
        $stmt = $this->connection->prepare("INSERT INTO marca (classeNiceMarca, apresentacaoMarca, propriedade_intelectual_idPropriedadeIntelectual) VALUES (:classe, :apres, :piId)");
        $stmt->bindValue(':classe', $m->getClasseNiceMarca());
        $stmt->bindValue(':apres',  $m->getApresentacaoMarca());
        $stmt->bindValue(':piId',   $m->getPropriedadeIntelectualId());
        return $stmt->execute();
    }

    public function deleteMarca(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM marca WHERE idMarca = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
