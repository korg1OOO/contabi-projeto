<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\MarcaRepository;

class BuscaColisaoController extends Controller
{
    public function index()
    {
        $this->autenticacaoRequired();
        $this->view('busca/busca_colisao');
    }

    public function buscar()
{
    $this->autenticacaoRequired();

    $termo = trim($_GET['termo'] ?? '');
    $tipoBusca = $_GET['tipo_busca'] ?? 'marcas';
    $classeNice = (int)($_GET['classe_nice'] ?? 0);
    $tipoPatente = $_GET['tipo_patente'] ?? null;

    $resultados = [];
    $tipoBuscaUsado = $tipoBusca;

    if (!empty($termo)) {
        if ($tipoBusca === 'marcas' && $classeNice > 0) {
            $marcaRepo = new \app\repositories\MarcaRepository();
            $resultados = $marcaRepo->buscarMarcasSimilares($termo, $classeNice);
        } 
        elseif ($tipoBusca === 'patentes') {
            $patenteRepo = new \app\repositories\PatenteRepository();
            $resultados = $patenteRepo->buscarPatentesSimilares($termo, $tipoPatente);
        }
    }

    $data = [
        'termo' => $termo,
        'tipo_busca' => $tipoBusca,
        'classe_nice' => $classeNice,
        'tipo_patente' => $tipoPatente,
        'resultados' => $resultados,
        'tipoBuscaUsado' => $tipoBuscaUsado
    ];

    $this->view('busca/busca_colisao', $data);
}
}