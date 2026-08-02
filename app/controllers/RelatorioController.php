<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\ClienteRepository;
use app\repositories\RelatorioRepository;
use app\repositories\RelatorioAutomaticoRepository;
use app\services\SimplePdfService;
use Throwable;

class RelatorioController extends Controller
{
    private RelatorioRepository $repository;
    private array $tiposPermitidos = [
        'marcas_cliente',
        'patentes_cliente',
        'vencimentos',
        'situacao_processos'
    ];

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
        $erro = null;
        $dados = [];

        if (!in_array($tipo, $this->tiposPermitidos, true)) {
            $erro = 'O tipo de relatório informado é inválido.';
        } elseif (!$this->datasValidas($filtros)) {
            $erro = 'Informe um período válido para gerar o relatório.';
        } else {
            try {
                $dados = $this->repository->gerar($tipo, $usuarioId, $filtros);
            } catch (Throwable $e) {
                $erro = 'Não foi possível gerar o relatório. Tente novamente.';
            }
        }

        $this->view('relatorios/relatorio_view', [
            'tipo' => $tipo,
            'titulo' => $this->titulo($tipo),
            'dados' => $dados,
            'filtros' => $filtros,
            'erro' => $erro
        ]);
    }

    public function pdf()
    {
        $this->autenticacaoRequired();
        $usuarioId = $this->isAdmin() ? null : (int)$this->usuarioLogado()['id'];
        $tipo = trim($_GET['tipo'] ?? '');
        $filtros = $this->filtros();

        if (!in_array($tipo, $this->tiposPermitidos, true) || !$this->datasValidas($filtros)) {
            $this->redirect(URL_BASE . '/relatorios');
        }

        try {
            $dados = $this->repository->gerar($tipo, $usuarioId, $filtros);
            $pdf = (new SimplePdfService())->gerar($this->titulo($tipo), $dados);
        } catch (Throwable $e) {
            $this->redirect(URL_BASE . '/relatorios');
        }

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

    private function datasValidas(array $filtros): bool
    {
        foreach (['data_inicial', 'data_final'] as $campo) {
            if ($filtros[$campo] !== '' && !$this->dataValida($filtros[$campo])) {
                return false;
            }
        }

        return $filtros['data_inicial'] === ''
            || $filtros['data_final'] === ''
            || $filtros['data_inicial'] <= $filtros['data_final'];
    }

    private function dataValida(string $data): bool
    {
        $objeto = \DateTime::createFromFormat('Y-m-d', $data);
        return $objeto !== false && $objeto->format('Y-m-d') === $data;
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
