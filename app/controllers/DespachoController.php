<?php

namespace app\controllers;

use app\core\Controller;
use app\helpers\Validador;
use app\models\Despacho;
use app\models\Prazo;
use app\services\DespachoService;

class DespachoController extends Controller
{
    private DespachoService $service;

    public function __construct() { $this->service = new DespachoService(); }

    public function cadastrar()
    {
        $this->autenticacaoRequired();
        $data['piId'] = $_GET['piId'] ?? 0;
        $this->view('despachos/despacho_create', $data);
    }

    public function salvar()
    {
        $this->autenticacaoRequired();
        $validador = new Validador();

        $tipoEvento    = $_POST['tipoEventoDespacho'] ?? null;
        $dataVencimento = $_POST['dataVencimentoPrazo'] ?? '';
        $dataInicio    = $_POST['dataInicioPrazo'] ?? '';
        $piId          = (int) ($_POST['piId'] ?? 0);

        $validador->obrigatorio('dataVencimentoPrazo', $dataVencimento);
        $validador->obrigatorio('dataInicioPrazo', $dataInicio);

        if ($validador->temErros()) {
            $data['despacho'] = $_POST;
            $data['piId']     = $piId;
            $data['erros']    = $validador->getErros();
            $this->view('despachos/despacho_create', $data);
            return;
        }

        $prazo    = new Prazo(0, $dataVencimento, false, $dataInicio);
        $despacho = new Despacho(0, $tipoEvento, 0, $piId);
        $this->service->saveDespacho($despacho, $prazo);
        $this->redirect(URL_BASE . '/propriedades/ver?id=' . $piId);
    }

    public function excluir()
    {
        $this->autenticacaoRequired();
        $piId = $_GET['piId'] ?? 0;
        $this->service->deleteDespacho($_GET['id']);
        $this->redirect(URL_BASE . '/propriedades/ver?id=' . $piId);
    }
}
