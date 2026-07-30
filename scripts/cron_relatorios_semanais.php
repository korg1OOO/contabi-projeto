<?php
require_once __DIR__ . '/../app/core/Autoload.php';
require_once __DIR__ . '/../app/config/Config.php';

use app\services\RelatorioSemanalService;

$arquivos = (new RelatorioSemanalService())->executar();
echo count($arquivos) . " relatório(s) semanal(is) gerado(s).\n";
