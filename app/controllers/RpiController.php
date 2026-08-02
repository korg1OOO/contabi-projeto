<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\DespachoRpiRepository;
use app\services\RpiImportacaoService;
use Throwable;

class RpiController extends Controller
{
    private DespachoRpiRepository $despachoRepo;

    public function __construct()
    {
        $this->despachoRepo = new DespachoRpiRepository();
    }

    public function index()
    {
        $this->autenticacaoRequired();
        $this->view('rpi/upload_rpi');
    }

    public function importar()
    {
        $this->autenticacaoRequired();
        $this->validarCsrf();
        $usuario = $this->usuarioLogado();

        if (!isset($_FILES['arquivo_rpi']) || $_FILES['arquivo_rpi']['error'] !== UPLOAD_ERR_OK) {
            $this->view('rpi/upload_rpi', ['erro' => 'Selecione um arquivo ZIP, XML ou TXT válido.']);
            return;
        }

        $tipo = $_POST['tipo_revista'] ?? '';
        $numeroRevista = trim($_POST['numero_revista'] ?? '') ?: null;
        $dataPublicacao = trim($_POST['data_publicacao'] ?? '') ?: null;

        try {
            $this->despachoRepo->getConnection()->beginTransaction();
            $resultado = (new RpiImportacaoService())->importar(
                $_FILES['arquivo_rpi']['tmp_name'],
                $_FILES['arquivo_rpi']['name'],
                $tipo,
                (int)$usuario['id'],
                $numeroRevista,
                $dataPublicacao
            );
            $this->despachoRepo->getConnection()->commit();
            $mensagem = $resultado['despachos'] . ' despacho(s) associado(s) à sua carteira.';
            if ($tipo === 'marcas') {
                $mensagem .= ' ' . $resultado['marcas_indexadas'] . ' registro(s) oficial(is) indexado(s) para busca de colidências.';
            }
            if ($resultado['duplicados'] > 0) {
                $mensagem .= ' ' . $resultado['duplicados'] . ' despacho(s) já existente(s) foram ignorado(s).';
            }
            $this->view('rpi/upload_rpi', ['sucesso' => $mensagem, 'resultado' => $resultado]);
        } catch (Throwable $e) {
            if ($this->despachoRepo->getConnection()->inTransaction()) {
                $this->despachoRepo->getConnection()->rollBack();
            }
            $this->view('rpi/upload_rpi', ['erro' => $e->getMessage()]);
        }
    }

    public function listar()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();
        $this->view('rpi/despacho_list', ['despachos' => $this->despachoRepo->getDespachosByUsuario((int)$usuario['id'])]);
    }

    public function marcarProcessado()
    {
        $this->autenticacaoRequired();
        $this->validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $usuarioId = (int)$this->usuarioLogado()['id'];
        if ($id > 0) {
            $this->despachoRepo->marcarComoProcessadoDoUsuario($id, $usuarioId);
        }
        $this->redirect(URL_BASE . '/rpi/listar');
    }
}
