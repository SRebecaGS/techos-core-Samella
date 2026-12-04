<?php

namespace App\Models;

use InvalidArgumentException;

class OrdemServico
{
    public const STATUS_VALIDOS = ['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA'];

    private int $id;
    private int $clienteId;
    private int $equipamentoId;
    private string $descricaoDefeito;
    private string $status;
    private float $valorServico;

    public function __construct(
        int $id,
        int $clienteId,
        int $equipamentoId,
        string $descricaoDefeito,
        string $status = 'ABERTA',
        float $valorServico = 0.0
    ) {
        if ($clienteId <= 0 || $equipamentoId <= 0 || trim($descricaoDefeito) === '') {
            throw new InvalidArgumentException('Cliente, equipamento e descrição do defeito são obrigatórios.');
        }

        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->equipamentoId = $equipamentoId;
        $this->descricaoDefeito = trim($descricaoDefeito);
        $this->alterarStatus($status);
        $this->valorServico = $valorServico;
    }

    public function alterarStatus(string $novoStatus): void
    {
        $statusUpper = strtoupper(trim($novoStatus));
        if (!in_array($statusUpper, self::STATUS_VALIDOS, true)) {
            throw new InvalidArgumentException('Status de Ordem de Serviço inválido.');
        }
        $this->status = $statusUpper;
    }

    public function toArray(): array
    {
        return [
            'id'                => $this->id,
            'cliente_id'        => $this->clienteId,
            'equipamento_id'    => $this->equipamentoId,
            'descricao_defeito' => $this->descricaoDefeito,
            'status'            => $this->status,
            'valor_servico'     => $this->valorServico,
        ];
    }
}
