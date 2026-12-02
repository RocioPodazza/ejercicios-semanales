<?php
// src/Repository/SolicitudRepository.php — stub provisto por la cátedra
namespace App\Repository;

final class SolicitudRepository
{
/** @var array<int, array<string, string>> */
private array $datos = [
201 => ['id' => '201', 'titulo' => 'Impresora no enciende', 'estado' => 'abierta'],
202 => ['id' => '202', 'titulo' => 'Servidor caido',        'estado' => 'abierta'],
];

public function buscar(int $id): ?array
{
    return $this->datos[$id] ?? null;
}

}