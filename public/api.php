<?php

declare(strict_types=1);
session_start();

header('Content-Type: application/json; charset=utf-8');

spl_autoload_register(function (string $classe): void {
    $prefixo = 'App\\';
    if (str_starts_with($classe, $prefixo)) {
        $relativo = str_replace('\\', '/', substr($classe, strlen($prefixo)));
        $arquivo = __DIR__ . '/../app/' . $relativo . '.php';
        if (file_exists($arquivo)) {
            require_once $arquivo;
        }
    }
});

use App\Controllers\AuthController;
use App\Controllers\OrdemServicoController;

$rota = $_GET['rota'] ?? '';
$metodo = $_SERVER['REQUEST_METHOD'];
$rawInput = file_get_contents('php://input');
$body = $rawInput ? (json_decode($rawInput, true) ?? []) : [];

function exigirAutenticacao(): void
{
    if (empty($_SESSION['usuario'])) {
        http_response_code(401);
        echo json_encode(['erro' => 'Não autenticado. Faça login primeiro.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

try {
    if ($rota === 'login' && $metodo === 'POST') {
        echo json_encode(AuthController::login($body), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($rota === 'logout' && $metodo === 'POST') {
        echo json_encode(AuthController::logout(), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($rota === 'sessao' && $metodo === 'GET') {
        echo json_encode(['autenticado' => !empty($_SESSION['usuario']), 'usuario' => $_SESSION['usuario'] ?? null], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($rota === 'ordens' && $metodo === 'GET') {
        exigirAutenticacao();
        $status = $_GET['status'] ?? null;
        echo json_encode(OrdemServicoController::listar($status), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($rota === 'ordens' && $metodo === 'POST') {
        exigirAutenticacao();
        echo json_encode(OrdemServicoController::criar($body), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($rota === 'ordens_status' && ($metodo === 'PATCH' || $metodo === 'POST')) {
        exigirAutenticacao();
        $id = (int) ($_GET['id'] ?? 0);
        echo json_encode(OrdemServicoController::atualizarStatus($id, $body), JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(404);
    echo json_encode(['erro' => 'Endpoint não encontrado.'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['erro' => 'Erro interno no servidor.', 'detalhe' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
