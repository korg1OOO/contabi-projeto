<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\MarcaRepository;
use app\repositories\PatenteRepository;

class BuscaColisaoController extends Controller
{
    public function buscar()
    {
        $this->autenticacaoRequired();
        $termo = trim($_GET['termo'] ?? '');
        $tipoBusca = $_GET['tipo_busca'] ?? 'marcas';
        $classeNice = (int)($_GET['classe_nice'] ?? 0);
        $tipoPatente = $_GET['tipo_patente'] ?? null;
        $usuarioId = $this->isAdmin() ? null : (int)$this->usuarioLogado()['id'];
        $resultados = [];
        if ($termo !== '') {
            if ($tipoBusca === 'marcas' && $classeNice > 0) {
                $resultados = (new MarcaRepository())->buscarMarcasSimilares($termo, $classeNice, $usuarioId);
            } elseif ($tipoBusca === 'patentes') {
                $resultados = (new PatenteRepository())->buscarPatentesSimilares($termo, $tipoPatente, $usuarioId);
            }
        }
        $this->view('busca/busca_colisao', [
            'termo' => $termo,
            'tipo_busca' => $tipoBusca,
            'classe_nice' => $classeNice,
            'tipo_patente' => $tipoPatente,
            'resultados' => $resultados,
            'tipoBuscaUsado' => $tipoBusca
        ]);
    }
}
