<?php

namespace MesaAyuda\Infrastructure;

use MesaAyuda\Domain\Notificador;

class NotificadorEmail implements Notificador
{
    public function enviar(string $mensaje): void
    {
        echo "Email - Notificación enviada: " . $mensaje . " <br>";
    }
}
