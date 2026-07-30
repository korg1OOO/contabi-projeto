<?php
require_once __DIR__ . '/../app/core/Autoload.php';
require_once __DIR__ . '/../app/config/Config.php';

use app\services\RpiAutomacaoService;

$despachos = (new RpiAutomacaoService())->executar();
echo count($despachos) . " despacho(s) novo(s) importado(s).\n";
