<?php

namespace app\models;

class Patente
{
    private int $idPatente;
    private ?string $tipoPatente;
    private int $propriedadeIntelectualId;

    public function __construct(int $id, ?string $tipoPatente, int $propriedadeIntelectualId)
    {
        $this->idPatente               = $id;
        $this->tipoPatente             = $tipoPatente;
        $this->propriedadeIntelectualId = $propriedadeIntelectualId;
    }

    public function getIdPatente(): int { return $this->idPatente; }
    public function getTipoPatente(): ?string { return $this->tipoPatente; }
    public function getPropriedadeIntelectualId(): int { return $this->propriedadeIntelectualId; }
    public function setTipoPatente(?string $v): self { $this->tipoPatente = $v; return $this; }

    public static function arrayParaObjeto(array $d): self
    {
        return new self($d['idPatente'], $d['tipoPatente'] ?? null, $d['propriedade_intelectual_idPropriedadeIntelectual']);
    }
}
