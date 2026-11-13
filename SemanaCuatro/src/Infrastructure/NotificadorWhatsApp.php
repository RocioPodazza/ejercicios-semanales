<?php

namespace MesaAyuda\Infrastructure;

use MesaAyuda\Domain\Notificador;

class NotificadorWhatsApp implements Notificador
{
    public function enviar(string $mensaje): void
    {
        echo "WhatsApp - Notificación enviada: " . $mensaje . " <br>";
    }
}
