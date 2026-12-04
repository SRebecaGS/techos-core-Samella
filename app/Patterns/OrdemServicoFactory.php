<?php

namespace App\Patterns;

use App\Models\OrdemServico;

class OrdemServicoFactory
{
    public static function criar(array $dados): OrdemServico
    {
        return new OrdemServico(
            (int) ($dados['id'] ?? 0),
            (int) ($dados['clienteId'] ?? 0),
            (int) ($dados['equipamentoId'] ?? 0),
            (string) ($dados['descricaoDefeito'] ?? ''),
            (string) ($dados['status'] ?? 'ABERTA'),
            (float) ($dados['valorServico'] ?? 0.0)
        );
    }
}
