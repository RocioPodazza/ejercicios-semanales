<?php
namespace MesaAyuda\Entity;

interface Notificador {
    public function enviar(string $mensaje):void;
}

?>