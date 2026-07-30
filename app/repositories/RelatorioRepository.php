<?php
namespace app\repositories;

use app\database\ConnectionFactory;
use PDO;

class RelatorioRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function gerar(string $tipo, ?int $usuarioId, array $filtros): array
    {
        return match ($tipo) {
            'marcas_cliente' => $this->marcasPorCliente($usuarioId, $filtros),
            'patentes_cliente' => $this->patentesPorCliente($usuarioId, $filtros),
            'vencimentos' => $this->vencimentos($usuarioId, $filtros),
            'situacao_processos' => $this->situacaoProcessos($usuarioId, $filtros),
            default => []
        };
    }

    private function marcasPorCliente(?int $usuarioId, array $filtros): array
    {
        $sql = 'SELECT c.nome Cliente, c.cpf_cnpj Documento, m.numero_processo Processo, m.titular Titular, m.classe_nice Classe, m.status Status, DATE_FORMAT(m.data_deposito, "%d/%m/%Y") Depósito FROM marcas m INNER JOIN clientes c ON m.cliente_id = c.id WHERE 1=1';
        return $this->executar($sql, $usuarioId, $filtros, 'm.data_deposito');
    }

    private function patentesPorCliente(?int $usuarioId, array $filtros): array
    {
        $sql = 'SELECT c.nome Cliente, c.cpf_cnpj Documento, p.numero_processo Processo, p.titular Titular, p.tipo_patente Tipo, p.status Status, DATE_FORMAT(p.data_deposito, "%d/%m/%Y") Depósito FROM patentes p INNER JOIN clientes c ON p.cliente_id = c.id WHERE 1=1';
        return $this->executar($sql, $usuarioId, $filtros, 'p.data_deposito');
    }

    private function vencimentos(?int $usuarioId, array $filtros): array
    {
        $sql = 'SELECT c.nome Cliente, COALESCE(m.numero_processo, pat.numero_processo) Processo, CASE WHEN p.marca_id IS NOT NULL THEN "Marca" ELSE "Patente" END Ativo, REPLACE(p.tipo, "_", " ") Tipo, DATE_FORMAT(p.data_vencimento, "%d/%m/%Y") Vencimento, p.status Status FROM prazos p LEFT JOIN marcas m ON p.marca_id = m.id LEFT JOIN patentes pat ON p.patente_id = pat.id LEFT JOIN clientes c ON (m.cliente_id = c.id OR pat.cliente_id = c.id) WHERE 1=1';
        return $this->executar($sql, $usuarioId, $filtros, 'p.data_vencimento');
    }

    private function situacaoProcessos(?int $usuarioId, array $filtros): array
    {
        $sql = "SELECT * FROM (SELECT c.usuario_id, c.id cliente_id, c.nome Cliente, 'Marca' Tipo, m.numero_processo Processo, m.titular Titular, m.status Status, m.data_deposito data_filtro FROM marcas m INNER JOIN clientes c ON m.cliente_id = c.id UNION ALL SELECT c.usuario_id, c.id cliente_id, c.nome Cliente, 'Patente' Tipo, p.numero_processo Processo, p.titular Titular, p.status Status, p.data_deposito data_filtro FROM patentes p INNER JOIN clientes c ON p.cliente_id = c.id) dados WHERE 1=1";
        $params = [];
        if ($usuarioId !== null) {
            $sql .= ' AND usuario_id = :usuario_id';
            $params['usuario_id'] = $usuarioId;
        }
        if (!empty($filtros['cliente_id'])) {
            $sql .= ' AND cliente_id = :cliente_id';
            $params['cliente_id'] = (int)$filtros['cliente_id'];
        }
        if (!empty($filtros['data_inicial'])) {
            $sql .= ' AND data_filtro >= :data_inicial';
            $params['data_inicial'] = $filtros['data_inicial'];
        }
        if (!empty($filtros['data_final'])) {
            $sql .= ' AND data_filtro <= :data_final';
            $params['data_final'] = $filtros['data_final'];
        }
        $sql .= ' ORDER BY Cliente, Tipo, Processo';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($dados as &$linha) {
            unset($linha['usuario_id'], $linha['cliente_id'], $linha['data_filtro']);
        }
        return $dados;
    }

    private function executar(string $sql, ?int $usuarioId, array $filtros, string $campoData): array
    {
        $params = [];
        if ($usuarioId !== null) {
            $sql .= ' AND c.usuario_id = :usuario_id';
            $params['usuario_id'] = $usuarioId;
        }
        if (!empty($filtros['cliente_id'])) {
            $sql .= ' AND c.id = :cliente_id';
            $params['cliente_id'] = (int)$filtros['cliente_id'];
        }
        if (!empty($filtros['data_inicial'])) {
            $sql .= ' AND ' . $campoData . ' >= :data_inicial';
            $params['data_inicial'] = $filtros['data_inicial'];
        }
        if (!empty($filtros['data_final'])) {
            $sql .= ' AND ' . $campoData . ' <= :data_final';
            $params['data_final'] = $filtros['data_final'];
        }
        $sql .= ' ORDER BY c.nome';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
