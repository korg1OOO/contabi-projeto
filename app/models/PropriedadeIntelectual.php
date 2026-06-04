<?php

namespace app\models;

class PropriedadeIntelectual
{
    private int $idPropriedadeIntelectual;
    private string $numeroProcessoInpi;
    private string $dataConcessao;
    private string $status;

    public function __construct(int $id, string $numeroProcessoInpi, string $dataConcessao, string $status)
    {
        $this->idPropriedadeIntelectual = $id;
        $this->numeroProcessoInpi       = $numeroProcessoInpi;
        $this->dataConcessao            = $dataConcessao;
        $this->status                   = $status;
    }

    public function getIdPropriedadeIntelectual(): int { return $this->idPropriedadeIntelectual; }
    public function getNumeroProcessoInpi(): string { return $this->numeroProcessoInpi; }
    public function getDataConcessao(): string { return $this->dataConcessao; }
    public function getStatus(): string { return $this->status; }

    public function setNumeroProcessoInpi(string $v): self { $this->numeroProcessoInpi = $v; return $this; }
    public function setDataConcessao(string $v): self { $this->dataConcessao = $v; return $this; }
    public function setStatus(string $v): self { $this->status = $v; return $this; }

    public static function arrayParaObjeto(array $d): self
    {
        return new self($d['idPropriedadeIntelectual'], $d['numeroProcessoInpiPropriedadeIntelectual'], $d['dataConcessaoPropriedadeIntelectual'], $d['statusPropriedadeIntelectual']);
    }
}
