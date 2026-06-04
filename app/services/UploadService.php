<?php

namespace app\services;

use Exception;

class UploadService
{
    private array $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'pdf', 'gif', 'doc', 'docx'];
    private int $tamanhoMaximo = 5 * 1200000;
    private string $uploadPath;

    public function __construct(?string $path = null)
    {
        $this->uploadPath = $path ?? UPLOAD_PATH;
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0777, true);
        }
    }

    public function upload(array $file): string
    {
        if ($file['size'] > $this->tamanhoMaximo) {
            throw new Exception("Arquivo muito grande. Tamanho máximo permitido: 5MB.");
        }
        $extensao = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extensao, $this->extensoesPermitidas)) {
            throw new Exception("Tipo de arquivo não permitido.");
        }
        $novoNome = bin2hex(random_bytes(16)) . '.' . $extensao;
        $destino  = UPLOAD_PATH . '/' . $novoNome;
        if (move_uploaded_file($file['tmp_name'], $destino)) {
            return $novoNome;
        }
        throw new Exception("Falha ao mover o arquivo para o destino final.");
    }
}
