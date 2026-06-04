<?php

namespace app\controllers;

use app\core\Controller;
use app\services\AutenticacaoService;

class AutenticacaoController extends Controller
{
    private AutenticacaoService $autenticacaoService;

    public function __construct() { $this->autenticacaoService = new AutenticacaoService(); }

    public function login() { $this->view('autenticacao/login'); }

    public function logar()
    {
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        if ($this->autenticacaoService->logar($email, $senha)) {
            $this->redirect(URL_BASE . '/propriedades');
        } else {
            $this->view('autenticacao/login', ['erros' => 'E-mail ou senha incorretos.']);
        }
    }

    public function logout()
    {
        $this->autenticacaoService->logout();
        $this->redirect(URL_BASE . '/login');
    }
}
