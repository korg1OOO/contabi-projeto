<?php

namespace app\controllers;

use app\core\Controller;
use app\helpers\Validador;
use app\models\Usuario;
use app\services\UsuarioService;
use app\services\UploadService;

class UsuarioController extends Controller
{
    private UsuarioService $service;

    public function __construct() { $this->service = new UsuarioService(); }

    public function index()
    {
        $this->autenticacaoRequired();
        $data['usuarios'] = $this->service->getUsuarios();
        $this->view('usuarios/usuario_list', $data);
    }

    public function cadastrar()
    {
        $this->view('usuarios/usuario_create');
    }

    public function salvar()
    {
        $validador = new Validador();

        $nomeUsuario   = filter_input(INPUT_POST, 'nomeUsuario', FILTER_SANITIZE_SPECIAL_CHARS);
        $emailUsuario  = $_POST['emailUsuario'] ?? null;
        $telefone      = $_POST['telefoneUsuario'] ?? '';
        $senha         = $_POST['senhaUsuario'] ?? '';
        $tipoPessoa    = $_POST['tipoPessoaUsuario'] ?? '';
        $documento     = $_POST['documentoIdentificadorUsuario'] ?? '';
        $registro      = $_POST['registroProfissionalUsuario'] ?? '';
        $comprovante   = '';

        // Upload do comprovante
        $uploadService = new UploadService();
        if (!empty($_FILES['comprovanteDomicilioUsuario']['name'])) {
            try {
                $comprovante = $uploadService->upload($_FILES['comprovanteDomicilioUsuario']);
            } catch (\Exception $e) {
                $data['erros']['comprovanteDomicilioUsuario'] = $e->getMessage();
            }
        }

        $validador->obrigatorio('nomeUsuario', $nomeUsuario);
        $validador->obrigatorio('telefoneUsuario', $telefone);
        $validador->obrigatorio('senhaUsuario', $senha);

        if ($validador->temErros() || isset($data['erros'])) {
            $data['usuario'] = $_POST;
            $data['erros']   = array_merge($data['erros'] ?? [], $validador->getErros());
            $this->view('usuarios/usuario_create', $data);
            return;
        }

        $usuario = new Usuario(0, $nomeUsuario, $emailUsuario, $telefone, $senha, $tipoPessoa, $documento, $registro, $comprovante);

        if ($this->service->saveUsuario($usuario)) {
            $this->redirect(URL_BASE . '/login');
        } else {
            $data['usuario'] = $_POST;
            $data['erros']['emailUsuario'] = 'Este e-mail já está cadastrado!';
            $this->view('usuarios/usuario_create', $data);
        }
    }

    public function editar()
    {
        $this->autenticacaoRequired();
        $id              = $_GET['id'];
        $data['usuario'] = $this->service->getUsuarioById($id);
        $this->view('usuarios/usuario_edit', $data);
    }

    public function atualizar()
    {
        $this->autenticacaoRequired();
        $usuario = new Usuario(
            $_POST['idUsuario'],
            $_POST['nomeUsuario'],
            $_POST['emailUsuario'] ?? null,
            $_POST['telefoneUsuario'],
            '',
            $_POST['tipoPessoaUsuario'],
            $_POST['documentoIdentificadorUsuario'],
            $_POST['registroProfissionalUsuario'],
            $_POST['comprovanteDomicilioUsuario'] ?? ''
        );
        $this->service->updateUsuario($usuario);
        $this->redirect(URL_BASE . '/usuarios');
    }

    public function excluir()
    {
        $this->autenticacaoRequired();
        $this->service->deleteUsuario($_GET['id']);
        $this->redirect(URL_BASE . '/usuarios');
    }
}
