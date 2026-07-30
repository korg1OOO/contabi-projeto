<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\ClienteRepository;
use app\repositories\RelatorioRepository;
use app\repositories\RelatorioAutomaticoRepository;
use app\services\SimplePdfService;

class RelatorioController extends Controller
{
    private RelatorioRepository $repository;

    public function __construct()
    {
        $this->repository = new RelatorioRepository();
    }

    public function index()
    {
        $this->autenticacaoRequired();
        $usuarioId = $this->isAdmin() ? null : (int)$this->usuarioLogado()['id'];
        $this->view('relatorios/relatorio_index', [
            'clientes' => (new ClienteRepository())->getClientes($usuarioId),
            'relatoriosAutomaticos' => (new RelatorioAutomaticoRepository())->listar($usuarioId)
        ]);
    }

    public function visualizar()
    {
        $this->autenticacaoRequired();
        $usuarioId = $this->isAdmin() ? null : (int)$this->usuarioLogado()['id'];
        $tipo = trim($_GET['tipo'] ?? '');
        $filtros = $this->filtros();
        $this->view('relatorios/relatorio_view', [
            'tipo' => $tipo,
            'titulo' => $this->titulo($tipo),
            'dados' => $this->repository->gerar($tipo, $usuarioId, $filtros),
            'filtros' => $filtros
        ]);
    }

    public function pdf()
    {
        $this->autenticacaoRequired();
        $usuarioId = $this->isAdmin() ? null : (int)$this->usuarioLogado()['id'];
        $tipo = trim($_GET['tipo'] ?? '');
        $dados = $this->repository->gerar($tipo, $usuarioId, $this->filtros());
        $pdf = (new SimplePdfService())->gerar($this->titulo($tipo), $dados);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="relatorio-' . preg_replace('/[^a-z0-9_-]/i', '-', $tipo) . '.pdf"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }

    private function filtros(): array
    {
        return [
            'cliente_id' => (int)($_GET['cliente_id'] ?? 0),
            'data_inicial' => trim($_GET['data_inicial'] ?? ''),
            'data_final' => trim($_GET['data_final'] ?? '')
        ];
    }

    private function titulo(string $tipo): string
    {
        return match ($tipo) {
            'marcas_cliente' => 'Marcas por cliente',
            'patentes_cliente' => 'Patentes por cliente',
            'vencimentos' => 'Vencimentos por período',
            'situacao_processos' => 'Situação atual dos processos',
            default => 'Relatório Contabi'
        };
    }
}
