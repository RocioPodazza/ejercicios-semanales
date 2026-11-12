<?php

namespace MesaAyuda\Entity;

use MesaAyuda\Entity\Notificador;

class NotificadorEmail implements Notificador
{
    public function enviar(string $mensaje): void
    {
        echo "Email - Notificación enviada: " . $mensaje . " <br>";
    }
}
