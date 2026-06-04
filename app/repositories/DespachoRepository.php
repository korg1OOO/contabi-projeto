<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Despacho;
use PDO;

class DespachoRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getDespachosByPropriedade(int $idPi): array
    {
        $sql  = "SELECT d.*, p.dataVencimentoPrazo, p.dataInicioPrazo, p.foiNotificadoPrazo FROM despacho d JOIN prazo p ON d.prazo_idPrazo = p.idPrazo WHERE d.propriedade_intelectual_idPropriedadeIntelectual = :idPi ORDER BY p.dataVencimentoPrazo ASC";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':idPi', $idPi);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function saveDespacho(Despacho $d): bool
    {
        $stmt = $this->connection->prepare("INSERT INTO despacho (tipoEventoDespacho, prazo_idPrazo, propriedade_intelectual_idPropriedadeIntelectual) VALUES (:tipo, :prazoId, :piId)");
        $stmt->bindValue(':tipo',    $d->getTipoEventoDespacho());
        $stmt->bindValue(':prazoId', $d->getPrazoId());
        $stmt->bindValue(':piId',    $d->getPropriedadeIntelectualId());
        return $stmt->execute();
    }

    public function deleteDespacho(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM despacho WHERE idDespacho = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
