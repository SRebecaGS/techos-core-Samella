<?php

namespace App\Models;

class Atendente extends Usuario
{
    public function __construct(int $id, string $nome, string $email)
    {
        parent::__construct($id, $nome, $email, 'ATENDENTE');
    }

    public function obterPermissoes(): array
    {
        return ['cadastrar_cliente', 'cadastrar_equipamento', 'abrir_os', 'visualizar_os'];
    }
}
