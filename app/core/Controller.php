<?php

namespace app\core;

class Controller
{
    public function view(string $view, ?array $data = null)
    {
        if ($data) {
            extract($data);
        }

        $path = __DIR__ . "/../views/{$view}.php";

        if (file_exists($path)) {
            require_once $path;
        } else {
            echo "View não encontrada: {$view}";
        }
    }

    public function redirect(string $url)
    {
        header("Location: {$url}");
        exit();
    }

    public function autenticacaoRequired()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            $this->redirect(URL_BASE . '/login');
        }

        return true;
    }

    public function usuarioLogado(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['usuario'] ?? null;
    }

    public function isAdmin(): bool
    {
        $user = $this->usuarioLogado();
        return $user && ($user['perfil'] ?? '') === 'administrador';
    }
}