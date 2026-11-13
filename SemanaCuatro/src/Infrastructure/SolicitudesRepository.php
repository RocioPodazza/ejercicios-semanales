<?php

namespace MesaAyuda\Infrastructure;

use MesaAyuda\Domain\Solicitud;

class SolicitudesRepository
{
    private array $solicitudes;

    public function __construct()
    {
        $this->solicitudes = [
            ['id' => 101, 'asunto' => 'No funciona la impresora', 'estado' => 'abierta'],
            ['id' => 102, 'asunto' => 'Resetear contraseña de correo', 'estado' => 'abierta'],
            ['id' => 103, 'asunto' => 'Instalar paquete Office', 'estado' => 'cerrada'],
            ['id' => 104, 'asunto' => 'Monitor parpadea', 'estado' => 'abierta'],
        ];
    }

    public function obtenerAbiertas(): array
    {
        return array_filter($this->solicitudes, fn($solicitud) => $solicitud['estado'] === 'abierta');
    }

    public function buscarPorId(int $id): ?Solicitud
    {
        foreach ($this->solicitudes as $solicitud) {
            if ($solicitud['id'] === $id) {
                $entidad = new Solicitud($solicitud['id'], $solicitud['asunto']);
                return $entidad;
            }
        }
        return null;
    }
}
