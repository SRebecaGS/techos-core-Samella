<?php

namespace App\Models;

use InvalidArgumentException;

abstract class Usuario
{
    protected int $id;
    protected string $nome;
    protected string $email;
    protected string $perfil;

    public function __construct(int $id, string $nome, string $email, string $perfil)
    {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('O nome do usuário é obrigatório.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('E-mail inválido.');
        }

        $this->id = $id;
        $this->nome = trim($nome);
        $this->email = strtolower(trim($email));
        $this->perfil = strtoupper($perfil);
    }

    public function getId(): int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getEmail(): string { return $this->email; }
    public function getPerfil(): string { return $this->perfil; }

    abstract public function obterPermissoes(): array;
}
