<?php

namespace MesaAyuda\Domain;

interface Notificador
{
    public function enviar(string $mensaje): void;
}
