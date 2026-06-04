<?php

namespace app\models;

class Usuario
{
    private int $idUsuario;
    private string $nomeUsuario;
    private ?string $emailUsuario;
    private string $telefoneUsuario;
    private string $senhaUsuario;
    private string $tipoPessoaUsuario;
    private string $documentoIdentificadorUsuario;
    private string $registroProfissionalUsuario;
    private string $comprovanteDomicilioUsuario;

    public function __construct(
        int $idUsuario,
        string $nomeUsuario,
        ?string $emailUsuario,
        string $telefoneUsuario,
        string $senhaUsuario,
        string $tipoPessoaUsuario,
        string $documentoIdentificadorUsuario,
        string $registroProfissionalUsuario,
        string $comprovanteDomicilioUsuario
    ) {
        $this->idUsuario                      = $idUsuario;
        $this->nomeUsuario                    = $nomeUsuario;
        $this->emailUsuario                   = $emailUsuario;
        $this->telefoneUsuario                = $telefoneUsuario;
        $this->senhaUsuario                   = $senhaUsuario;
        $this->tipoPessoaUsuario              = $tipoPessoaUsuario;
        $this->documentoIdentificadorUsuario  = $documentoIdentificadorUsuario;
        $this->registroProfissionalUsuario    = $registroProfissionalUsuario;
        $this->comprovanteDomicilioUsuario    = $comprovanteDomicilioUsuario;
    }

    public function getIdUsuario(): int { return $this->idUsuario; }
    public function getNomeUsuario(): string { return $this->nomeUsuario; }
    public function getEmailUsuario(): ?string { return $this->emailUsuario; }
    public function getTelefoneUsuario(): string { return $this->telefoneUsuario; }
    public function getSenhaUsuario(): string { return $this->senhaUsuario; }
    public function getTipoPessoaUsuario(): string { return $this->tipoPessoaUsuario; }
    public function getDocumentoIdentificadorUsuario(): string { return $this->documentoIdentificadorUsuario; }
    public function getRegistroProfissionalUsuario(): string { return $this->registroProfissionalUsuario; }
    public function getComprovanteDomicilioUsuario(): string { return $this->comprovanteDomicilioUsuario; }

    public function setNomeUsuario(string $v): self { $this->nomeUsuario = $v; return $this; }
    public function setEmailUsuario(?string $v): self { $this->emailUsuario = $v; return $this; }
    public function setTelefoneUsuario(string $v): self { $this->telefoneUsuario = $v; return $this; }
    public function setSenhaUsuario(string $v): self { $this->senhaUsuario = $v; return $this; }
    public function setTipoPessoaUsuario(string $v): self { $this->tipoPessoaUsuario = $v; return $this; }
    public function setDocumentoIdentificadorUsuario(string $v): self { $this->documentoIdentificadorUsuario = $v; return $this; }
    public function setRegistroProfissionalUsuario(string $v): self { $this->registroProfissionalUsuario = $v; return $this; }
    public function setComprovanteDomicilioUsuario(string $v): self { $this->comprovanteDomicilioUsuario = $v; return $this; }

    public static function arrayParaObjeto(array $d): self
    {
        return new self(
            $d['idUsuario'],
            $d['nomeUsuario'],
            $d['emailUsuario'] ?? null,
            $d['telefoneUsuario'],
            $d['senhaUsuario'],
            $d['tipoPessoaUsuario'],
            $d['documentoIdentificadorUsuario'],
            $d['registroProfissionalUsuario'],
            $d['comprovanteDomicilioUsuario']
        );
    }
}
