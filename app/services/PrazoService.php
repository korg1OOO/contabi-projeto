<?php

namespace app\services;

use app\repositories\PrazoRepository;

class PrazoService
{
    private PrazoRepository $repository;

    public function __construct() { $this->repository = new PrazoRepository(); }

    public function getPrazosVencendo(int $dias = 30): array { return $this->repository->getPrazosVencendo($dias); }
    public function marcarComoNotificado(int $id): bool { return $this->repository->marcarComoNotificado($id); }
}
