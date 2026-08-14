<?php
namespace app\services;

use app\repositories\PrazoRepository;

class PrazoService
{
    private PrazoRepository $repository;

    public function __construct()
    {
        $this->repository = new PrazoRepository();
    }

    public function syncPrazosFromMarca(array $marca): void
    {
        $this->repository->deleteByMarca($marca['id']);

        $prazosParaCriar = [];
        $datasUsadas = [];

        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, $marca['id'], null, 'anuidade', $marca['data_proxima_anuidade'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, $marca['id'], null, 'renovacao_marca', $marca['data_renovacao'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, $marca['id'], null, 'oposicao', $marca['data_oposicao'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, $marca['id'], null, 'prorrogacao', $marca['data_prorrogacao'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, $marca['id'], null, 'manifestacao', $marca['data_manifestacao'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, $marca['id'], null, 'vencimento', $marca['data_vencimento'] ?? null);

        foreach ($prazosParaCriar as $prazo) {
            $this->repository->save($prazo);
        }
    }

    public function syncPrazosFromPatente(array $patente): void
    {
        $this->repository->deleteByPatente($patente['id']);

        $prazosParaCriar = [];
        $datasUsadas = [];

        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, null, $patente['id'], 'anuidade', $patente['data_proxima_anuidade'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, null, $patente['id'], 'manifestacao', $patente['data_manifestacao'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, null, $patente['id'], 'prorrogacao', $patente['data_prorrogacao'] ?? null);
        $this->adicionarPrazo($prazosParaCriar, $datasUsadas, null, $patente['id'], 'vencimento', $patente['data_vencimento'] ?? null);

        foreach ($prazosParaCriar as $prazo) {
            $this->repository->save($prazo);
        }
    }

    private function adicionarPrazo(array &$prazos, array &$datasUsadas, ?int $marcaId, ?int $patenteId, string $tipo, ?string $data): void
    {
        if (empty($data) || isset($datasUsadas[$data])) {
            return;
        }

        $datasUsadas[$data] = true;
        $prazos[] = $this->criarPrazo($marcaId, $patenteId, $tipo, $data);
    }

    private function criarPrazo(?int $marcaId, ?int $patenteId, string $tipo, string $dataVencimento): array
    {
        $dataVenc = new \DateTime($dataVencimento);

        return [
            'marca_id' => $marcaId,
            'patente_id' => $patenteId,
            'tipo' => $tipo,
            'data_vencimento' => $dataVencimento,
            'data_alerta_30' => (clone $dataVenc)->modify('-30 days')->format('Y-m-d'),
            'data_alerta_15' => (clone $dataVenc)->modify('-15 days')->format('Y-m-d'),
            'data_alerta_7' => (clone $dataVenc)->modify('-7 days')->format('Y-m-d'),
            'status' => 'pendente',
            'observacoes' => null
        ];
    }

    public function processarNotificacoesDePrazos(int $usuarioId): void
    {
        $notificacaoRepo = new \app\repositories\NotificacaoRepository();
        $prazoRepo = new \app\repositories\PrazoRepository();
        $prazos = $prazoRepo->getPrazosCriticosDoUsuario($usuarioId);

        foreach ($prazos as $prazo) {
            $diasRestantes = $this->calcularDiasRestantes($prazo['data_vencimento']);
            $tipoNotificacao = $this->definirTipoNotificacao($diasRestantes);

            if ($tipoNotificacao && !$notificacaoRepo->existeNotificacaoPrazo($prazo['id'], $tipoNotificacao)) {
                $titulo = 'Prazo crítico: ' . ucfirst(str_replace('_', ' ', $prazo['tipo']));
                $mensagem = "O prazo de {$prazo['tipo']} do processo {$prazo['numero_processo']} vence em {$diasRestantes} dias.";

                $notificacaoRepo->criarNotificacao([
                    'usuario_id' => $usuarioId,
                    'tipo' => 'prazo_critico',
                    'titulo' => $titulo,
                    'mensagem' => $mensagem,
                    'link' => URL_BASE . '/prazos?prazo_id=' . $prazo['id']
                ]);
            }
        }
    }

    private function calcularDiasRestantes(string $dataVencimento): int
    {
        $hoje = new \DateTime();
        $venc = new \DateTime($dataVencimento);
        return (int)$hoje->diff($venc)->format('%r%a');
    }

    private function definirTipoNotificacao(int $dias): ?string
    {
        if ($dias <= 0) return 'prazo_vencido';
        if ($dias <= 7) return 'prazo_7_dias';
        if ($dias <= 15) return 'prazo_15_dias';
        if ($dias <= 30) return 'prazo_30_dias';
        return null;
    }
}
