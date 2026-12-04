<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Patterns\DatabaseSingleton;
use PDO;
use Throwable;

class ClienteController
{
    public static function listar(): array
    {
        try {
            $pdo = DatabaseSingleton::getInstancia()->getConexao();
            $stmt = $pdo->query('SELECT id, nome, telefone, documento, endereco FROM clientes ORDER BY id DESC');
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return is_array($rows) ? $rows : [];
        } catch (Throwable $e) {
            http_response_code(500);
            return [
                'erro'    => 'Erro ao listar clientes.',
                'detalhe' => $e->getMessage(),
            ];
        }
    }

    public static function criar(array $body): array
    {
        $nome = trim((string) ($body['nome'] ?? ''));
        $telefone = trim((string) ($body['telefone'] ?? ''));
        $documento = trim((string) ($body['documento'] ?? ''));
        $endereco = trim((string) ($body['endereco'] ?? ''));

        if ($nome === '') {
            http_response_code(400);
            return ['erro' => 'O nome do cliente é obrigatório.'];
        }

        try {
            $pdo = DatabaseSingleton::getInstancia()->getConexao();
            $stmt = $pdo->prepare(
                'INSERT INTO clientes (nome, telefone, documento, endereco) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([
                $nome,
                $telefone !== '' ? $telefone : null,
                $documento !== '' ? $documento : null,
                $endereco !== '' ? $endereco : null,
            ]);

            $novoId = (int) $pdo->lastInsertId();
            http_response_code(201);

            return [
                'id'       => $novoId,
                'mensagem' => "Cliente #{$novoId} cadastrado com sucesso.",
            ];
        } catch (Throwable $e) {
            http_response_code(400);
            return [
                'erro'    => 'Erro ao cadastrar cliente.',
                'detalhe' => $e->getMessage(),
            ];
        }
    }
}