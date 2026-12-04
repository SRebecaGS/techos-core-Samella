<?php

namespace App\Controllers;

use App\Patterns\DatabaseSingleton;
use Throwable;

class EquipamentoController
{
    public static function listar(): array
    {
        $pdo = DatabaseSingleton::getInstancia()->getConexao();
        $stmt = $pdo->query('
            SELECT e.id, e.cliente_id, c.nome AS cliente_nome,
                   e.modelo, e.numero_serie, e.observacoes
            FROM equipamentos e
            JOIN clientes c ON c.id = e.cliente_id
            ORDER BY e.id DESC
        ');
        return $stmt->fetchAll();
    }

    public static function criar(array $body): array
    {
        $clienteId = (int) ($body['clienteId'] ?? $body['cliente_id'] ?? 0);
        $modelo = trim((string) ($body['modelo'] ?? ''));
        $numeroSerie = trim((string) ($body['numeroSerie'] ?? $body['numero_serie'] ?? ''));
        $observacoes = trim((string) ($body['observacoes'] ?? ''));

        if ($clienteId <= 0 || $modelo === '') {
            http_response_code(400);
            return ['erro' => 'Cliente e modelo do equipamento são obrigatórios.'];
        }

        try {
            $pdo = DatabaseSingleton::getInstancia()->getConexao();
            $stmt = $pdo->prepare('
                INSERT INTO equipamentos (cliente_id, modelo, numero_serie, observacoes)
                VALUES (?, ?, ?, ?)
            ');
            $stmt->execute([
                $clienteId,
                $modelo,
                $numeroSerie !== '' ? $numeroSerie : null,
                $observacoes !== '' ? $observacoes : null,
            ]);

            $novoId = (int) $pdo->lastInsertId();
            http_response_code(201);
            return [
                'id'       => $novoId,
                'mensagem' => "Equipamento #{$novoId} cadastrado com sucesso.",
            ];
        } catch (Throwable $e) {
            http_response_code(400);
            return [
                'erro'    => 'Erro ao cadastrar equipamento. Verifique se o cliente existe.',
                'detalhe' => $e->getMessage(),
            ];
        }
    }
}