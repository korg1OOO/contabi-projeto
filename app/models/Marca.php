<?php

namespace app\models;

class Marca
{
    private int $idMarca;
    private string $classeNiceMarca;
    private string $apresentacaoMarca;
    private int $propriedadeIntelectualId;

    public function __construct(int $id, string $classeNiceMarca, string $apresentacaoMarca, int $propriedadeIntelectualId)
    {
        $this->idMarca                  = $id;
        $this->classeNiceMarca          = $classeNiceMarca;
        $this->apresentacaoMarca        = $apresentacaoMarca;
        $this->propriedadeIntelectualId = $propriedadeIntelectualId;
    }

    public function getIdMarca(): int { return $this->idMarca; }
    public function getClasseNiceMarca(): string { return $this->classeNiceMarca; }
    public function getApresentacaoMarca(): string { return $this->apresentacaoMarca; }
    public function getPropriedadeIntelectualId(): int { return $this->propriedadeIntelectualId; }
    public function setClasseNiceMarca(string $v): self { $this->classeNiceMarca = $v; return $this; }
    public function setApresentacaoMarca(string $v): self { $this->apresentacaoMarca = $v; return $this; }

    public static function arrayParaObjeto(array $d): self
    {
        return new self($d['idMarca'], $d['classeNiceMarca'], $d['apresentacaoMarca'], $d['propriedade_intelectual_idPropriedadeIntelectual']);
    }
}
