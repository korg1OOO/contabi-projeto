<?php
namespace app\controllers;

use app\core\Controller;
use app\models\Patente;
use app\repositories\PatenteRepository;
use app\repositories\ClienteRepository;
use app\services\PrazoService;

class PatenteController extends Controller
{
    private PatenteRepository $repository;

    public function __construct()
    {
        $this->repository = new PatenteRepository();
    }

    public function index()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $isAdmin = $this->isAdmin();
        $usuarioId = $isAdmin ? null : $usuario['id'];

        $clienteId = (int)($_GET['cliente_id'] ?? 0);
        $data['patentes'] = $this->repository->getAllByCliente($clienteId, $usuarioId);
        $data['cliente_id'] = $clienteId;
        $this->view('patentes/patente_list', $data);
    }

    public function cadastrar()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $isAdmin = $this->isAdmin();
        $usuarioId = $isAdmin ? null : $usuario['id'];

        $clienteRepo = new ClienteRepository();
        $data['clientes'] = $clienteRepo->getClientes($usuarioId);
        $this->view('patentes/patente_create', $data);
    }

    public function salvar()
    {
        $this->autenticacaoRequired();

        $patenteData = [
            'cliente_id'            => (int)($_POST['cliente_id'] ?? 0),
            'numero_processo'       => trim($_POST['numero_processo'] ?? ''),
            'titular'               => trim($_POST['titular'] ?? ''),
            'status'                => $_POST['status'] ?? 'Depositada',
            'data_deposito'         => $_POST['data_deposito'] ?? '',
            'data_concessao'        => $_POST['data_concessao'] ?? null,
            'data_vencimento'       => $_POST['data_vencimento'] ?? null,
            'tipo_patente'          => $_POST['tipo_patente'] ?? null,
            'inventores'            => $_POST['inventores'] ?? null,
            'resumo'                => $_POST['resumo'] ?? null,
            'data_proxima_anuidade' => $_POST['data_proxima_anuidade'] ?? null,
            'data_manifestacao'     => $_POST['data_manifestacao'] ?? null,
            'data_prorrogacao'      => $_POST['data_prorrogacao'] ?? null,
            'observacoes'           => $_POST['observacoes'] ?? null
        ];

        try {
            $this->repository->getConnection()->beginTransaction();

            if (!$this->repository->save($patenteData)) {
                throw new \Exception("Erro ao salvar a patente.");
            }

            $prazoService = new PrazoService();
            $prazoService->syncPrazosFromPatente($patenteData);

            $this->repository->getConnection()->commit();

            $this->redirect(URL_BASE . '/patentes?cliente_id=' . $patenteData['cliente_id']);

        } catch (\Exception $e) {
            $this->repository->getConnection()->rollBack();
            $data['erros']['geral'] = 'Erro ao salvar patente. Tente novamente.';
            $this->view('patentes/patente_create', $data);
        }
    }

    public function editar()
    {
        $this->autenticacaoRequired();
        $id = (int)($_GET['id'] ?? 0);
        $data['patente'] = $this->repository->findById($id);
        $this->view('patentes/patente_edit', $data);
    }

    public function atualizar()
    {
        $this->autenticacaoRequired();

        $patenteData = [
            'id'                    => (int)($_POST['id'] ?? 0),
            'cliente_id'            => (int)($_POST['cliente_id'] ?? 0),
            'numero_processo'       => trim($_POST['numero_processo'] ?? ''),
            'titular'               => trim($_POST['titular'] ?? ''),
            'status'                => $_POST['status'] ?? 'Depositada',
            'data_deposito'         => $_POST['data_deposito'] ?? '',
            'data_concessao'        => $_POST['data_concessao'] ?? null,
            'data_vencimento'       => $_POST['data_vencimento'] ?? null,
            'tipo_patente'          => $_POST['tipo_patente'] ?? null,
            'inventores'            => $_POST['inventores'] ?? null,
            'resumo'                => $_POST['resumo'] ?? null,
            'data_proxima_anuidade' => $_POST['data_proxima_anuidade'] ?? null,
            'data_manifestacao'     => $_POST['data_manifestacao'] ?? null,
            'data_prorrogacao'      => $_POST['data_prorrogacao'] ?? null,
            'observacoes'           => $_POST['observacoes'] ?? null
        ];

        try {
            $this->repository->getConnection()->beginTransaction();

            if (!$this->repository->update($patenteData)) {
                throw new \Exception("Erro ao atualizar a patente.");
            }

            $prazoService = new PrazoService();
            $prazoService->syncPrazosFromPatente($patenteData);

            $this->repository->getConnection()->commit();

            $this->redirect(URL_BASE . '/patentes?cliente_id=' . $patenteData['cliente_id']);

        } catch (\Exception $e) {
            $this->repository->getConnection()->rollBack();
            $data['erros']['geral'] = 'Erro ao atualizar patente.';
            $this->view('patentes/patente_edit', $data);
        }
    }

    public function excluir()
    {
        $this->autenticacaoRequired();
        $id = (int)($_GET['id'] ?? 0);
        $patente = $this->repository->findById($id);
        $clienteId = $patente ? $patente->clienteId : 0;

        $this->repository->delete($id);
        $this->redirect(URL_BASE . '/patentes?cliente_id=' . $clienteId);
    }
}