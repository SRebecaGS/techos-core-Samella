<?php

namespace App\Controllers;

use App\Patterns\DatabaseSingleton;
use PDO;

class AuthController
{
    public static function login(array $body): array
    {
        $email = strtolower(trim($body['email'] ?? ''));
        $senha = (string) ($body['senha'] ?? '');

        if ($email === '' || $senha === '') {
            http_response_code(400);
            return ['erro' => 'E-mail e senha são obrigatórios.'];
        }

        $pdo = DatabaseSingleton::getInstancia()->getConexao();
        $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash, perfil FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
            http_response_code(401);
            return ['erro' => 'Credenciais inválidas.'];
        }

        $_SESSION['usuario'] = [
            'id'     => (int) $usuario['id'],
            'nome'   => $usuario['nome'],
            'email'  => $usuario['email'],
            'perfil' => $usuario['perfil'],
        ];

        return [
            'mensagem' => 'Login realizado com sucesso.',
            'usuario'  => $_SESSION['usuario'],
        ];
    }

    public static function logout(): array
    {
        $_SESSION = [];
        session_destroy();
        return ['mensagem' => 'Sessão encerrada.'];
    }
}
