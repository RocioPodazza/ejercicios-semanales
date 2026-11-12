<?php

namespace MesaAyuda\Infraestructure;

use MesaAyuda\Domain\Notificador;

class NotificadorEmail implements Notificador
{
    public function enviar(string $mensaje): void
    {
        echo "Email - Notificación enviada: " . $mensaje . " <br>";
    }
}
