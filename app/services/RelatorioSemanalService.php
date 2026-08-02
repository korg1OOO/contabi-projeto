<?php
namespace app\services;

use app\repositories\NotificacaoRepository;
use app\repositories\RelatorioAutomaticoRepository;
use app\repositories\RelatorioRepository;
use app\repositories\UsuarioRepository;

class RelatorioSemanalService
{
    public function executar(): array
    {
        $inicio = date('Y-m-d', strtotime('monday last week'));
        $fim = date('Y-m-d', strtotime('sunday last week'));
        $diretorio = __DIR__ . '/../../public/assets/relatorios';
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }
        $usuarios = (new UsuarioRepository())->getAtivos();
        $relatorioRepo = new RelatorioRepository();
        $automaticoRepo = new RelatorioAutomaticoRepository();
        $notificacaoRepo = new NotificacaoRepository();
        $pdfService = new SimplePdfService();
        $gerados = [];

        foreach ($usuarios as $usuario) {
            $usuarioId = (int)$usuario['id'];
            if ($automaticoRepo->existePeriodo($usuarioId, $inicio, $fim)) {
                continue;
            }
            $dados = $relatorioRepo->gerar('situacao_processos', $usuarioId, [
                'cliente_id' => 0,
                'data_inicial' => $inicio,
                'data_final' => $fim
            ]);
            if (!$dados) {
                $notificacaoRepo->criarNotificacao([
                    'usuario_id' => $usuarioId,
                    'tipo' => 'sistema',
                    'titulo' => 'Relatório semanal sem registros',
                    'mensagem' => 'Não existem processos disponíveis para o período de ' . date('d/m/Y', strtotime($inicio)) . ' a ' . date('d/m/Y', strtotime($fim)) . '.',
                    'link' => URL_BASE . '/relatorios'
                ]);
                continue;
            }
            $arquivo = 'relatorio-semanal-' . $usuarioId . '-' . $inicio . '-' . $fim . '.pdf';
            $titulo = 'Relatório semanal da carteira';
            file_put_contents($diretorio . '/' . $arquivo, $pdfService->gerar($titulo, $dados));
            $automaticoRepo->salvar([
                'usuario_id' => $usuarioId,
                'titulo' => $titulo,
                'arquivo' => $arquivo,
                'periodo_inicial' => $inicio,
                'periodo_final' => $fim
            ]);
            $notificacaoRepo->criarNotificacao([
                'usuario_id' => $usuarioId,
                'tipo' => 'sistema',
                'titulo' => 'Relatório semanal disponível',
                'mensagem' => 'O relatório semanal da sua carteira foi gerado automaticamente.',
                'link' => URL_BASE . '/assets/relatorios/' . $arquivo
            ]);
            $gerados[] = $arquivo;
        }
        return $gerados;
    }
}
