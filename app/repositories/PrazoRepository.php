<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Prazo;
use PDO;

class PrazoRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getPrazoById(int $id): array|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM prazo WHERE idPrazo = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getPrazosVencendo(int $dias = 30): array
    {
        $sql  = "SELECT * FROM prazo WHERE foiNotificadoPrazo = 0 AND dataVencimentoPrazo <= DATE_ADD(NOW(), INTERVAL :dias DAY) AND dataVencimentoPrazo >= NOW()";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':dias', $dias);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function savePrazo(Prazo $p): int
    {
        $stmt = $this->connection->prepare("INSERT INTO prazo (dataVencimentoPrazo, foiNotificadoPrazo, dataInicioPrazo) VALUES (:venc, :notif, :inicio)");
        $stmt->bindValue(':venc',  $p->getDataVencimentoPrazo());
        $stmt->bindValue(':notif', (int) $p->getFoiNotificadoPrazo());
        $stmt->bindValue(':inicio', $p->getDataInicioPrazo());
        $stmt->execute();
        return (int) $this->connection->lastInsertId();
    }

    public function marcarComoNotificado(int $id): bool
    {
        $stmt = $this->connection->prepare("UPDATE prazo SET foiNotificadoPrazo = 1 WHERE idPrazo = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function deletePrazo(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM prazo WHERE idPrazo = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
