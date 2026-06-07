<?php
namespace app\controllers;

use app\core\Controller;
use app\models\Marca;
use app\repositories\MarcaRepository;
use app\repositories\ClienteRepository;
use app\services\PrazoService;

class MarcaController extends Controller
{
    private MarcaRepository $repository;

    public function __construct()
    {
        $this->repository = new MarcaRepository();
    }

    public function index()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $isAdmin = $this->isAdmin();
        $usuarioId = $isAdmin ? null : $usuario['id'];

        $clienteId = (int)($_GET['cliente_id'] ?? 0);
        $data['marcas'] = $this->repository->getAllByCliente($clienteId, $usuarioId);
        $data['cliente_id'] = $clienteId;
        $this->view('marcas/marca_list', $data);
    }

    public function cadastrar()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $isAdmin = $this->isAdmin();
        $usuarioId = $isAdmin ? null : $usuario['id'];

        $clienteRepo = new ClienteRepository();
        $data['clientes'] = $clienteRepo->getClientes($usuarioId);
        $this->view('marcas/marca_create', $data);
    }

    public function salvar()
{
    $this->autenticacaoRequired();

    $marcaData = [
        'cliente_id'            => (int)($_POST['cliente_id'] ?? 0),
        'numero_processo'       => trim($_POST['numero_processo'] ?? ''),
        'titular'               => trim($_POST['titular'] ?? ''),
        'classe_nice'           => (int)($_POST['classe_nice'] ?? 0),
        'status'                => $_POST['status'] ?? 'Em análise',
        'data_deposito'         => $_POST['data_deposito'] ?? '',
        'data_concessao'        => $_POST['data_concessao'] ?? null,
        'data_vencimento'       => $_POST['data_vencimento'] ?? null,
        'data_proxima_anuidade' => $_POST['data_proxima_anuidade'] ?? null,
        'data_renovacao'        => $_POST['data_renovacao'] ?? null,
        'data_oposicao'         => $_POST['data_oposicao'] ?? null,
        'data_prorrogacao'      => $_POST['data_prorrogacao'] ?? null,
        'data_manifestacao'     => $_POST['data_manifestacao'] ?? null,
        'apresentacao'          => $_POST['apresentacao'] ?? '',
        'observacoes'           => $_POST['observacoes'] ?? null
    ];

    try {
        $this->repository->getConnection()->beginTransaction();

        if (!$this->repository->save($marcaData)) {
            throw new \Exception("Erro ao salvar a marca.");
        }

        $prazoService = new \app\services\PrazoService();
        $prazoService->syncPrazosFromMarca($marcaData);

        $this->repository->getConnection()->commit();

        $this->redirect(URL_BASE . '/marcas?cliente_id=' . $marcaData['cliente_id']);

    } catch (\Exception $e) {
        $this->repository->getConnection()->rollBack();
        $data['erros']['geral'] = 'Erro ao salvar marca. Tente novamente.';
        $this->view('marcas/marca_create', $data);
    }
}

    public function editar()
    {
        $this->autenticacaoRequired();
        $id = (int)($_GET['id'] ?? 0);
        $data['marca'] = $this->repository->findById($id);
        $this->view('marcas/marca_edit', $data);
    }

    public function atualizar()
{
    $this->autenticacaoRequired();

    $marcaData = [
        'id'                    => (int)($_POST['id'] ?? 0),
        'cliente_id'            => (int)($_POST['cliente_id'] ?? 0),
        'numero_processo'       => trim($_POST['numero_processo'] ?? ''),
        'titular'               => trim($_POST['titular'] ?? ''),
        'classe_nice'           => (int)($_POST['classe_nice'] ?? 0),
        'status'                => $_POST['status'] ?? 'Em análise',
        'data_deposito'         => $_POST['data_deposito'] ?? '',
        'data_concessao'        => $_POST['data_concessao'] ?? null,
        'data_vencimento'       => $_POST['data_vencimento'] ?? null,
        'data_proxima_anuidade' => $_POST['data_proxima_anuidade'] ?? null,
        'data_renovacao'        => $_POST['data_renovacao'] ?? null,
        'data_oposicao'         => $_POST['data_oposicao'] ?? null,
        'data_prorrogacao'      => $_POST['data_prorrogacao'] ?? null,
        'data_manifestacao'     => $_POST['data_manifestacao'] ?? null,
        'apresentacao'          => $_POST['apresentacao'] ?? '',
        'observacoes'           => $_POST['observacoes'] ?? null
    ];

    try {
        $this->repository->getConnection()->beginTransaction();

        if (!$this->repository->update($marcaData)) {
            throw new \Exception("Erro ao atualizar a marca.");
        }

        $prazoService = new \app\services\PrazoService();
        $prazoService->syncPrazosFromMarca($marcaData);

        $this->repository->getConnection()->commit();

        $this->redirect(URL_BASE . '/marcas?cliente_id=' . $marcaData['cliente_id']);

    } catch (\Exception $e) {
        $this->repository->getConnection()->rollBack();
        $data['erros']['geral'] = 'Erro ao atualizar marca.';
        $this->view('marcas/marca_edit', $data);
    }
}

    public function excluir()
    {
        $this->autenticacaoRequired();
        $id = (int)($_GET['id'] ?? 0);
        $marca = $this->repository->findById($id);
        $clienteId = $marca ? $marca->clienteId : 0;

        $this->repository->delete($id);
        $this->redirect(URL_BASE . '/marcas?cliente_id=' . $clienteId);
    }
}