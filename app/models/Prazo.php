<?php

namespace app\models;

class Prazo
{
    private int $idPrazo;
    private string $dataVencimentoPrazo;
    private bool $foiNotificadoPrazo;
    private string $dataInicioPrazo;

    public function __construct(int $id, string $dataVencimentoPrazo, bool $foiNotificadoPrazo, string $dataInicioPrazo)
    {
        $this->idPrazo             = $id;
        $this->dataVencimentoPrazo = $dataVencimentoPrazo;
        $this->foiNotificadoPrazo  = $foiNotificadoPrazo;
        $this->dataInicioPrazo     = $dataInicioPrazo;
    }

    public function getIdPrazo(): int { return $this->idPrazo; }
    public function getDataVencimentoPrazo(): string { return $this->dataVencimentoPrazo; }
    public function getFoiNotificadoPrazo(): bool { return $this->foiNotificadoPrazo; }
    public function getDataInicioPrazo(): string { return $this->dataInicioPrazo; }
    public function setDataVencimentoPrazo(string $v): self { $this->dataVencimentoPrazo = $v; return $this; }
    public function setFoiNotificadoPrazo(bool $v): self { $this->foiNotificadoPrazo = $v; return $this; }
    public function setDataInicioPrazo(string $v): self { $this->dataInicioPrazo = $v; return $this; }

    public static function arrayParaObjeto(array $d): self
    {
        return new self($d['idPrazo'], $d['dataVencimentoPrazo'], (bool) $d['foiNotificadoPrazo'], $d['dataInicioPrazo']);
    }
}
