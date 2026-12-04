<?php

declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

register_shutdown_function(function (): void {
    $erro = error_get_last();
    if ($erro !== null && in_array($erro['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
        }

        echo json_encode([
            'erro'    => 'Erro fatal no servidor PHP.',
            'detalhe' => $erro['message'],
            'arquivo' => basename($erro['file']) . ':' . $erro['line'],
        ], JSON_UNESCAPED_UNICODE);
    }
});

spl_autoload_register(function (string $classe): void {
    $prefixo = 'App\\';
    if (!str_starts_with($classe, $prefixo)) {
        return;
    }

    $caminhoRelativo = str_replace('\\', '/', substr($classe, strlen($prefixo)));
    $bases = [
        dirname(__DIR__) . '/app/',
        __DIR__ . '/app/',
        dirname(__DIR__, 2) . '/app/',
    ];

    foreach ($bases as $base) {
        $arquivo = $base . $caminhoRelativo . '.php';
        if (is_file($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

use App\Controllers\AuthController;
use App\Controllers\ClienteController;
use App\Controllers\EquipamentoController;
use App\Controllers\OrdemServicoController;

if (!class_exists(ClienteController::class, false)) {
    $caminhosCliente = [
        dirname(__DIR__) . '/app/Controllers/ClienteController.php',
        __DIR__ . '/app/Controllers/ClienteController.php',
        dirname(__DIR__, 2) . '/app/Controllers/ClienteController.php',
    ];

    foreach ($caminhosCliente as $caminhoCliente) {
        if (is_file($caminhoCliente)) {
            require_once $caminhoCliente;
            break;
        }
    }
}

function lerCorpoJson(): array
{
    $bruto = file_get_contents('php://input');
    if ($bruto === false || trim($bruto) === '') {
        return [];
    }

    $dados = json_decode($bruto, true);
    if (!is_array($dados)) {
        http_response_code(400);
        echo json_encode(['erro' => 'JSON inválido no corpo da requisição.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    return $dados;
}

function exigirAutenticacao(): void
{
    if (empty($_SESSION['usuario'])) {
        http_response_code(401);
        echo json_encode(['erro' => 'Não autenticado.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function responderJson(mixed $payload, int $statusPadrao = 200): void
{
    if (http_response_code() === 200 && $statusPadrao !== 200) {
        http_response_code($statusPadrao);
    }

    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$rota = trim((string) ($_GET['rota'] ?? ''));
$metodo = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$body = in_array($metodo, ['POST', 'PUT', 'PATCH'], true) ? lerCorpoJson() : [];

try {
    switch ($rota) {
        case 'login':
            if ($metodo !== 'POST') {
                http_response_code(405);
                responderJson(['erro' => 'Método não permitido.']);
            }
            responderJson(AuthController::login($body));

        case 'logout':
            if ($metodo !== 'POST') {
                http_response_code(405);
                responderJson(['erro' => 'Método não permitido.']);
            }
            responderJson(AuthController::logout());

        case 'sessao':
            if ($metodo !== 'GET') {
                http_response_code(405);
                responderJson(['erro' => 'Método não permitido.']);
            }
            responderJson([
                'autenticado' => !empty($_SESSION['usuario']),
                'usuario'     => $_SESSION['usuario'] ?? null,
            ]);

        case 'clientes':
            exigirAutenticacao();
            if (!class_exists(ClienteController::class)) {
                http_response_code(500);
                responderJson([
                    'erro'      => 'ClienteController não encontrado.',
                    'caminhos'  => [
                        dirname(__DIR__) . '/app/Controllers/ClienteController.php',
                        __DIR__ . '/app/Controllers/ClienteController.php',
                        dirname(__DIR__, 2) . '/app/Controllers/ClienteController.php',
                    ],
                ]);
            }
            if ($metodo === 'GET') {
                responderJson(ClienteController::listar());
            }
            if ($metodo === 'POST') {
                responderJson(ClienteController::criar($body), 201);
            }
            http_response_code(405);
            responderJson(['erro' => 'Método não permitido.']);

        case 'equipamentos':
            exigirAutenticacao();
            if ($metodo === 'GET') {
                responderJson(EquipamentoController::listar());
            }
            if ($metodo === 'POST') {
                responderJson(EquipamentoController::criar($body), 201);
            }
            http_response_code(405);
            responderJson(['erro' => 'Método não permitido.']);

        case 'ordens':
            exigirAutenticacao();
            if ($metodo === 'GET') {
                $status = isset($_GET['status']) && $_GET['status'] !== '' ? (string) $_GET['status'] : null;
                responderJson(OrdemServicoController::listar($status));
            }
            if ($metodo === 'POST') {
                responderJson(OrdemServicoController::criar($body), 201);
            }
            http_response_code(405);
            responderJson(['erro' => 'Método não permitido.']);

        case 'ordens_status':
            exigirAutenticacao();
            if (!in_array($metodo, ['POST', 'PATCH'], true)) {
                http_response_code(405);
                responderJson(['erro' => 'Método não permitido.']);
            }
            $id = (int) ($_GET['id'] ?? 0);
            responderJson(OrdemServicoController::atualizarStatus($id, $body));

        default:
            http_response_code(404);
            responderJson(['erro' => 'Endpoint não encontrado.']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    responderJson([
        'erro'    => 'Erro interno no servidor.',
        'detalhe' => $e->getMessage(),
        'arquivo' => basename($e->getFile()) . ':' . $e->getLine(),
    ]);
}