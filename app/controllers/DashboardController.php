<?php
namespace app\controllers;

use app\core\Controller;

class DashboardController extends Controller
{
    public function index()
{
    $this->autenticacaoRequired();
    $usuario = $this->usuarioLogado();
    $isAdmin = $this->isAdmin();
    $usuarioId = $isAdmin ? null : $usuario['id'];

    $prazoRepo = new \app\repositories\PrazoRepository();
    $notificacaoRepo = new \app\repositories\NotificacaoRepository();
    $prazoService = new \app\services\PrazoService();

    if ($usuarioId) {
        $prazoService->processarNotificacoesDePrazos($usuarioId);
    }

    $data = [
        'usuario'        => $usuario,
        'isAdmin'        => $isAdmin,
        'prazosCriticos' => $prazoRepo->countPrazosCriticos($usuarioId),
        'notificacoes'   => $notificacaoRepo->getNotificacoesNaoLidas($usuario['id'])
    ];

    $this->view('dashboard', $data);
}
}