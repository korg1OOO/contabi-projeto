<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\PrazoRepository;

class PrazoController extends Controller
{
    private PrazoRepository $repository;

    public function __construct()
    {
        $this->repository = new PrazoRepository();
    }

    public function index()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $isAdmin = $this->isAdmin();

        $usuarioId = $isAdmin ? null : $usuario['id'];

        $data['prazos'] = $this->repository->getAllPrazosComProcesso($usuarioId);
        $this->view('prazos/prazo_list', $data);
    }
}