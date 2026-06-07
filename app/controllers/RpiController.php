<?php
namespace app\controllers;

use app\core\Controller;
use app\repositories\MarcaRepository;
use app\repositories\PatenteRepository;
use app\repositories\DespachoRpiRepository;
use app\repositories\NotificacaoRepository;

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
        $usuario = $this->usuarioLogado();

        if (!isset($_FILES['xml_rpi']) || $_FILES['xml_rpi']['error'] !== UPLOAD_ERR_OK) {
            $data['erro'] = 'Erro ao enviar o arquivo XML. Verifique se o arquivo foi selecionado corretamente.';
            $this->view('rpi/upload_rpi', $data);
            return;
        }

        $xmlPath = $_FILES['xml_rpi']['tmp_name'];
        $numeroRevista = trim($_POST['numero_revista'] ?? '');
        $dataPublicacao = $_POST['data_publicacao'] ?? date('Y-m-d');

        if (empty($numeroRevista)) {
            $data['erro'] = 'O número da revista é obrigatório.';
            $this->view('rpi/upload_rpi', $data);
            return;
        }

        try {
            $this->despachoRepo->getConnection()->beginTransaction();

            $despachosImportados = $this->processarXmlRpi($xmlPath, $numeroRevista, $dataPublicacao, $usuario['id']);

            foreach ($despachosImportados as $despacho) {
                $this->criarNotificacaoDespacho($despacho, $usuario['id']);
            }

            $this->despachoRepo->getConnection()->commit();

            $data['sucesso'] = count($despachosImportados) . ' despacho(s) importado(s) com sucesso!';
            $this->view('rpi/upload_rpi', $data);

        } catch (\Exception $e) {
            $this->despachoRepo->getConnection()->rollBack();
            $data['erro'] = 'Erro ao importar a RPI. Nenhuma alteração foi realizada.';
            $this->view('rpi/upload_rpi', $data);
        }
    }

    private function processarXmlRpi(string $xmlPath, string $numeroRevista, string $dataPublicacao, int $usuarioId): array
    {
        $xml = simplexml_load_file($xmlPath);
        if (!$xml) {
            throw new \Exception("Arquivo XML inválido.");
        }

        $despachosImportados = [];
        $marcaRepo = new MarcaRepository();
        $patenteRepo = new PatenteRepository();

        foreach ($xml->despacho as $despachoXml) {
            $numeroProcesso = (string) $despachoXml->numeroProcesso;
            $codigo = (string) $despachoXml->codigoDespacho;
            $descricao = (string) $despachoXml->descricao;

            $marca = $marcaRepo->findByNumeroProcessoAndUsuario($numeroProcesso, $usuarioId);
            $patente = $patenteRepo->findByNumeroProcessoAndUsuario($numeroProcesso, $usuarioId);

            if ($marca || $patente) {
                $dados = [
                    'numero_revista'   => $numeroRevista,
                    'data_publicacao'  => $dataPublicacao,
                    'numero_processo'  => $numeroProcesso,
                    'codigo_despacho'  => $codigo,
                    'descricao'        => $descricao,
                    'marca_id'         => $marca['id'] ?? null,
                    'patente_id'       => $patente['id'] ?? null,
                    'processado'       => false
                ];

                $this->despachoRepo->save($dados);
                $despachosImportados[] = $dados;
            }
        }

        return $despachosImportados;
    }

    public function listar()
    {
        $this->autenticacaoRequired();
        $usuario = $this->usuarioLogado();

        $despachos = $this->despachoRepo->getDespachosByUsuario($usuario['id']);

        $data['despachos'] = $despachos;
        $this->view('rpi/despacho_list', $data);
    }

    public function marcarProcessado()
    {
        $this->autenticacaoRequired();
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->despachoRepo->marcarComoProcessado($id);
        }

        $this->redirect(URL_BASE . '/rpi/listar');
    }

    private function criarNotificacaoDespacho(array $despacho, int $usuarioId): void
    {
        $notificacaoRepo = new NotificacaoRepository();

        $titulo = "Novo despacho na RPI";
        $mensagem = "Processo {$despacho['numero_processo']} recebeu o despacho: {$despacho['codigo_despacho']}";

        $notificacaoRepo->criarNotificacao([
            'usuario_id' => $usuarioId,
            'tipo'       => 'novo_despacho',
            'titulo'     => $titulo,
            'mensagem'   => $mensagem,
            'link'       => URL_BASE . '/rpi/listar'
        ]);
    }
}