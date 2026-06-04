<?php

namespace app\controllers;

use app\core\Controller;
use app\helpers\Validador;
use app\models\PropriedadeIntelectual;
use app\services\PropriedadeIntelectualService;

class PropriedadeIntelectualController extends Controller
{
    private PropriedadeIntelectualService $service;

    public function __construct() { $this->service = new PropriedadeIntelectualService(); }

    public function index()
    {
        $this->autenticacaoRequired();
        $data['propriedades'] = $this->service->getPropriedades();
        $this->view('propriedades/propriedade_list', $data);
    }

    public function ver()
    {
        $this->autenticacaoRequired();
        if (!isset($_GET['id'])) { $this->redirect(URL_BASE . '/propriedades'); }
        $data['propriedade'] = $this->service->getPropriedadeCompleta($_GET['id']);
        $this->view('propriedades/propriedade_show', $data);
    }

    public function cadastrar()
    {
        $this->autenticacaoRequired();
        $this->view('propriedades/propriedade_create');
    }

    public function salvar()
    {
        $this->autenticacaoRequired();
        $validador = new Validador();

        $numero  = filter_input(INPUT_POST, 'numeroProcessoInpi', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_c  = $_POST['dataConcessao'] ?? '';
        $status  = $_POST['status'] ?? '';

        $validador->obrigatorio('numeroProcessoInpi', $numero);
        $validador->obrigatorio('status', $status);

        if ($validador->temErros()) {
            $data['propriedade'] = $_POST;
            $data['erros']       = $validador->getErros();
            $this->view('propriedades/propriedade_create', $data);
            return;
        }

        $pi = new PropriedadeIntelectual(0, $numero, $data_c, $status);
        $this->service->savePropriedade($pi);
        $this->redirect(URL_BASE . '/propriedades');
    }

    public function editar()
    {
        $this->autenticacaoRequired();
        $data['propriedade'] = $this->service->getPropriedadeById($_GET['id']);
        $this->view('propriedades/propriedade_edit', $data);
    }

    public function atualizar()
    {
        $this->autenticacaoRequired();
        $pi = new PropriedadeIntelectual(
            $_POST['idPropriedadeIntelectual'],
            $_POST['numeroProcessoInpi'],
            $_POST['dataConcessao'],
            $_POST['status']
        );
        $this->service->updatePropriedade($pi);
        $this->redirect(URL_BASE . '/propriedades');
    }

    public function excluir()
    {
        $this->autenticacaoRequired();
        $this->service->deletePropriedade($_GET['id']);
        $this->redirect(URL_BASE . '/propriedades');
    }
}
