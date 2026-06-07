<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\ClienteRepository;

class ClienteController extends Controller
{
    private ClienteRepository $repository;

    public function __construct()
    {
        $this->repository = new ClienteRepository();
    }

    public function index()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $isAdmin = $this->isAdmin();
        $usuarioId = $isAdmin ? null : $usuario['id'];

        $data['clientes'] = $this->repository->getClientes($usuarioId);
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
        $usuario = $this->usuarioLogado();

        $data = [
            'usuario_id'  => $usuario['id'],
            'nome'        => trim($_POST['nome'] ?? ''),
            'tipo_pessoa' => $_POST['tipo_pessoa'] ?? 'PJ',
            'cpf_cnpj'    => trim($_POST['cpf_cnpj'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'telefone'    => trim($_POST['telefone'] ?? ''),
            'endereco'    => trim($_POST['endereco'] ?? ''),
            'observacoes' => trim($_POST['observacoes'] ?? '')
        ];

        $this->repository->saveCliente($data);
        $this->redirect(URL_BASE . '/clientes');
    }

    public function editar()
    {
        $this->autenticacaoRequired();
        $id = (int)($_GET['id'] ?? 0);
        $data['cliente'] = $this->repository->getClienteById($id);
        $this->view('clientes/cliente_edit', $data);
    }

    public function atualizar()
    {
        $this->autenticacaoRequired();

        $data = [
            'id'          => (int)($_POST['id'] ?? 0),
            'nome'        => trim($_POST['nome'] ?? ''),
            'tipo_pessoa' => $_POST['tipo_pessoa'] ?? 'PJ',
            'cpf_cnpj'    => trim($_POST['cpf_cnpj'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'telefone'    => trim($_POST['telefone'] ?? ''),
            'endereco'    => trim($_POST['endereco'] ?? ''),
            'observacoes' => trim($_POST['observacoes'] ?? '')
        ];

        $this->repository->updateCliente($data);
        $this->redirect(URL_BASE . '/clientes');
    }

    public function excluir()
    {
        $this->autenticacaoRequired();
        $id = (int)($_GET['id'] ?? 0);
        $this->repository->deleteCliente($id);
        $this->redirect(URL_BASE . '/clientes');
    }
}