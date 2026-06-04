<?php

namespace app\controllers;

use app\core\Controller;
use app\helpers\Validador;
use app\models\Cliente;
use app\services\ClienteService;
use app\services\UploadService;

class ClienteController extends Controller
{
    private ClienteService $service;

    public function __construct() { $this->service = new ClienteService(); }

    public function index()
    {
        $this->autenticacaoRequired();
        $data['clientes'] = $this->service->getClientes();
        $this->view('clientes/cliente_list', $data);
    }

    public function cadastrar()
    {
        $this->autenticacaoRequired();
        $this->view('clientes/cliente_create');
    }

    public function salvar()
    {
        $this->autenticacaoRequired();
        $validador  = new Validador();
        $uploadService = new UploadService();

        $nome      = filter_input(INPUT_POST, 'nomeCliente', FILTER_SANITIZE_SPECIAL_CHARS);
        $tipo      = $_POST['tipoPessoaCliente'] ?? '';
        $documento = $_POST['documentoIdentificadorCliente'] ?? '';
        $procuracao = '';
        $usuarioId = $_SESSION['usuario_logado']->getIdUsuario();

        if (!empty($_FILES['procuracaoAnexaCliente']['name'])) {
            try {
                $procuracao = $uploadService->upload($_FILES['procuracaoAnexaCliente']);
            } catch (\Exception $e) {
                $data['erros']['procuracaoAnexaCliente'] = $e->getMessage();
            }
        }

        $validador->obrigatorio('nomeCliente', $nome);
        $validador->obrigatorio('documentoIdentificadorCliente', $documento);

        if ($validador->temErros() || isset($data['erros'])) {
            $data['cliente'] = $_POST;
            $data['erros']   = array_merge($data['erros'] ?? [], $validador->getErros());
            $this->view('clientes/cliente_create', $data);
            return;
        }

        $cliente = new Cliente(0, $usuarioId, $nome, $tipo, $documento, $procuracao);
        $this->service->saveCliente($cliente);
        $this->redirect(URL_BASE . '/clientes');
    }

    public function editar()
    {
        $this->autenticacaoRequired();
        $data['cliente'] = $this->service->getClienteById($_GET['id']);
        $this->view('clientes/cliente_edit', $data);
    }

    public function atualizar()
    {
        $this->autenticacaoRequired();
        $cliente = new Cliente(
            $_POST['idCliente'],
            $_SESSION['usuario_logado']->getIdUsuario(),
            $_POST['nomeCliente'],
            $_POST['tipoPessoaCliente'],
            $_POST['documentoIdentificadorCliente'],
            $_POST['procuracaoAnexaCliente'] ?? ''
        );
        $this->service->updateCliente($cliente);
        $this->redirect(URL_BASE . '/clientes');
    }

    public function excluir()
    {
        $this->autenticacaoRequired();
        $this->service->deleteCliente($_GET['id']);
        $this->redirect(URL_BASE . '/clientes');
    }
}
