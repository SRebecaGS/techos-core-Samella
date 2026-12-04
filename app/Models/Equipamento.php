<?php

namespace App\Models;

use InvalidArgumentException;

class Equipamento
{
    private int $id;
    private int $clienteId;
    private string $modelo;
    private ?string $numeroSerie;

    public function __construct(int $id, int $clienteId, string $modelo, ?string $numeroSerie = null)
    {
        if ($clienteId <= 0 || trim($modelo) === '') {
            throw new InvalidArgumentException('Cliente e modelo do equipamento são obrigatórios.');
        }
        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->modelo = trim($modelo);
        $this->numeroSerie = $numeroSerie;
    }

    public function getId(): int { return $this->id; }
    public function getClienteId(): int { return $this->clienteId; }
    public function getModelo(): string { return $this->modelo; }
    public function getNumeroSerie(): ?string { return $this->numeroSerie; }
}
