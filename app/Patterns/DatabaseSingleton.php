<?php

namespace App\Patterns;

use PDO;
use PDOException;
use RuntimeException;

class DatabaseSingleton
{
    private static ?DatabaseSingleton $instancia = null;
    private PDO $conexao;

    private function __construct()
    {
        $env = $this->carregarEnv(__DIR__ . '/../../.env');
        $host = $env['DB_HOST'] ?? '127.0.0.1';
        $port = $env['DB_PORT'] ?? '3306';
        $db   = $env['DB_NAME'] ?? 'techos_silva';
        $user = $env['DB_USER'] ?? 'root';
        $pass = $env['DB_PASS'] ?? '';

        try {
            $this->conexao = new PDO(
                "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            throw new RuntimeException('Falha na conexão com o MySQL: ' . $e->getMessage());
        }
    }

    public static function getInstancia(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    public function getConexao(): PDO
    {
        return $this->conexao;
    }

    private function carregarEnv(string $caminho): array
    {
        if (!file_exists($caminho)) {
            return [];
        }
        $dados = [];
        foreach (file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
            if (str_starts_with(trim($linha), '#') || !str_contains($linha, '=')) {
                continue;
            }
            [$chave, $valor] = explode('=', $linha, 2);
            $dados[trim($chave)] = trim($valor);
        }
        return $dados;
    }
}