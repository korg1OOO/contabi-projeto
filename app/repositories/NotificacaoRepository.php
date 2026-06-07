<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use PDO;

class NotificacaoRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function criarNotificacao(array $data): bool
    {
        $sql = "INSERT INTO notificacoes (usuario_id, tipo, titulo, mensagem, link) 
                VALUES (:usuario_id, :tipo, :titulo, :mensagem, :link)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function existeNotificacaoPrazo(int $prazoId, string $tipo): bool
    {
        $sql = "SELECT COUNT(*) FROM notificacoes 
                WHERE link LIKE :link 
                AND tipo = :tipo 
                AND lida = 0";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'link' => '%prazo_id=' . $prazoId . '%',
            'tipo' => $tipo
        ]);
        
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getNotificacoesNaoLidas(int $usuarioId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM notificacoes 
                                      WHERE usuario_id = :usuarioId 
                                      AND lida = 0 
                                      ORDER BY criado DESC");
        $stmt->execute(['usuarioId' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marcarComoLida(int $id): bool
    {
        $stmt = $this->conn->prepare("UPDATE notificacoes SET lida = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}