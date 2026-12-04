<?php

namespace App\Controllers;

use App\Patterns\DatabaseSingleton;
use App\Patterns\OrdemServicoFactory;
use InvalidArgumentException;
use Throwable;

class OrdemServicoController
{
    public static function listar(?string $status = null): array
    {
                                                               $pdo = DatabaseSingleton::getInstancia()->getConexao();

        $sql = '
            SELECT os.id, os.cliente_id, c.nome AS cliente_nome,
                   os.equipamento_id, e.modelo AS equipamento_modelo,
                   os.tecnico_id, os.descricao_defeito, os.status,
                   os.valor_servico, os.data_abertura, os.data_conclusao
            FROM ordens_servico os
            JOIN clientes c ON c.id = os.cliente_id
            JOIN equipamentos e ON e.id = os.equipamento_id
        ';
        $params = [];

        if ($status !== null && trim($status) !== '') {
            $sql .= ' WHERE os.status = ?';
            $params[] = strtoupper(trim($status));
        }

        $sql .= ' ORDER BY os.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function criar(array $body): array
    {
        try {
            $os = OrdemServicoFactory::criar($body);
            $dados = $os->toArray();

            $pdo = DatabaseSingleton::getInstancia()->getConexao();
            $stmt = $pdo->prepare('
                INSERT INTO ordens_servico (cliente_id, equipamento_id, descricao_defeito, status, valor_servico)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([
                $dados['cliente_id'],
                $dados['equipamento_id'],
                $dados['descricao_defeito'],
                $dados['status'],
                $dados['valor_servico'],
            ]);

            $novoId = (int) $pdo->lastInsertId();
            http_response_code(201);
            return ['id' => $novoId, 'mensagem' => 'Ordem de Serviço aberta com sucesso.'];
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            return ['erro' => $e->getMessage()];
        } catch (Throwable $e) {
            http_response_code(400);
            return ['erro' => 'Erro ao abrir OS. Verifique se o Cliente e o Equipamento existem.', 'detalhe' => $e->getMessage()];
        }
    }

    public static function atualizarStatus(int $id, array $body): array
    {
        $novoStatus = strtoupper(trim((string) ($body['status'] ?? '')));
        $valorServico = isset($body['valorServico']) ? (float) $body['valorServico'] : 0.0;

        if (!in_array($novoStatus, ['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA'], true)) {
            http_response_code(400);
            return ['erro' => 'Status inválido. Use ABERTA, EM_ANDAMENTO ou CONCLUIDA.'];
        }

        $pdo = DatabaseSingleton::getInstancia()->getConexao();
        try {
            $pdo->beginTransaction();

            $check = $pdo->prepare('SELECT id FROM ordens_servico WHERE id = ? FOR UPDATE');
            $check->execute([$id]);
            if (!$check->fetch()) {
                $pdo->rollBack();
                http_response_code(404);
                return ['erro' => 'Ordem de Serviço não encontrada.'];
            }

            $dataConclusao = $novoStatus === 'CONCLUIDA' ? date('Y-m-d H:i:s') : null;
            $upd = $pdo->prepare('
                UPDATE ordens_servico
                SET status = ?, valor_servico = ?, data_conclusao = ?
                WHERE id = ?
            ');
            $upd->execute([$novoStatus, $valorServico, $dataConclusao, $id]);

            $pdo->commit();
            return ['mensagem' => 'Status atualizado com sucesso.', 'id' => $id, 'status' => $novoStatus];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            http_response_code(500);
            return ['erro' => 'Erro ao atualizar status da OS.', 'detalhe' => $e->getMessage()];
        }
    }
}
