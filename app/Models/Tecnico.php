<?php

namespace App\Models;

class Tecnico extends Usuario
{
    private string $especialidade;

    public function __construct(int $id, string $nome, string $email, string $especialidade = 'Geral')
    {
        parent::__construct($id, $nome, $email, 'TECNICO');
        $this->especialidade = $especialidade;
    }

    public function getEspecialidade(): string { return $this->especialidade; }

    public function obterPermissoes(): array
    {
        return ['visualizar_os', 'assumir_os', 'concluir_os'];
    }
}
