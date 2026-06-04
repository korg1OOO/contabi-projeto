<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Usuario;
use PDO;

class UsuarioRepository
{
    private PDO $connection;

    public function __construct() { $this->connection = ConnectionFactory::getConnection(); }

    public function getUsuarios(): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM usuario");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUsuarioById(int $id): array|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM usuario WHERE idUsuario = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getUsuarioByEmail(string $email): Usuario|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM usuario WHERE emailUsuario = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $dados = $stmt->fetch();
        return $dados ? Usuario::arrayParaObjeto($dados) : false;
    }

    public function saveUsuario(Usuario $u): bool
    {
        $sql  = "INSERT INTO usuario (nomeUsuario, emailUsuario, telefoneUsuario, senhaUsuario, tipoPessoaUsuario, documentoIdentificadorUsuario, registroProfissionalUsuario, comprovanteDomicilioUsuario) VALUES (:nome, :email, :tel, :senha, :tipo, :doc, :reg, :comp)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome',  $u->getNomeUsuario());
        $stmt->bindValue(':email', $u->getEmailUsuario());
        $stmt->bindValue(':tel',   $u->getTelefoneUsuario());
        $stmt->bindValue(':senha', password_hash($u->getSenhaUsuario(), PASSWORD_BCRYPT));
        $stmt->bindValue(':tipo',  $u->getTipoPessoaUsuario());
        $stmt->bindValue(':doc',   $u->getDocumentoIdentificadorUsuario());
        $stmt->bindValue(':reg',   $u->getRegistroProfissionalUsuario());
        $stmt->bindValue(':comp',  $u->getComprovanteDomicilioUsuario());
        return $stmt->execute();
    }

    public function updateUsuario(Usuario $u): bool
    {
        $sql  = "UPDATE usuario SET nomeUsuario=:nome, emailUsuario=:email, telefoneUsuario=:tel, tipoPessoaUsuario=:tipo, documentoIdentificadorUsuario=:doc, registroProfissionalUsuario=:reg, comprovanteDomicilioUsuario=:comp WHERE idUsuario=:id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome',  $u->getNomeUsuario());
        $stmt->bindValue(':email', $u->getEmailUsuario());
        $stmt->bindValue(':tel',   $u->getTelefoneUsuario());
        $stmt->bindValue(':tipo',  $u->getTipoPessoaUsuario());
        $stmt->bindValue(':doc',   $u->getDocumentoIdentificadorUsuario());
        $stmt->bindValue(':reg',   $u->getRegistroProfissionalUsuario());
        $stmt->bindValue(':comp',  $u->getComprovanteDomicilioUsuario());
        $stmt->bindValue(':id',    $u->getIdUsuario());
        return $stmt->execute();
    }

    public function deleteUsuario(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM usuario WHERE idUsuario = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
