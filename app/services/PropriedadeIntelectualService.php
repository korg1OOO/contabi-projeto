<?php

namespace app\services;

use app\models\PropriedadeIntelectual;
use app\repositories\PropriedadeIntelectualRepository;
use app\repositories\PatenteRepository;
use app\repositories\MarcaRepository;
use app\repositories\DespachoRepository;

class PropriedadeIntelectualService
{
    private PropriedadeIntelectualRepository $repository;
    private PatenteRepository $patenteRepo;
    private MarcaRepository $marcaRepo;
    private DespachoRepository $despachoRepo;

    public function __construct()
    {
        $this->repository   = new PropriedadeIntelectualRepository();
        $this->patenteRepo  = new PatenteRepository();
        $this->marcaRepo    = new MarcaRepository();
        $this->despachoRepo = new DespachoRepository();
    }

    public function getPropriedades(): array { return $this->repository->getPropriedades(); }

    public function getPropriedadeById(int $id): array|false { return $this->repository->getPropriedadeById($id); }

    public function getPropriedadeCompleta(int $id): array|false
    {
        $pi = $this->repository->getPropriedadeById($id);
        if (!$pi) return false;
        $pi['patentes']  = $this->patenteRepo->getPatentesByPropriedade($id);
        $pi['marcas']    = $this->marcaRepo->getMarcasByPropriedade($id);
        $pi['despachos'] = $this->despachoRepo->getDespachosByPropriedade($id);
        return $pi;
    }

    public function savePropriedade(PropriedadeIntelectual $pi): bool { return $this->repository->savePropriedade($pi); }
    public function updatePropriedade(PropriedadeIntelectual $pi): bool { return $this->repository->updatePropriedade($pi); }
    public function deletePropriedade(int $id): bool { return $this->repository->deletePropriedade($id); }
}
