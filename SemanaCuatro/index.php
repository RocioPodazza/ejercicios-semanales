<?php

require_once __DIR__ . '/vendor/autoload.php';
use MesaAyuda\Entity\Solicitud;
use MesaAyuda\Entity\NotificadorEmail;
use MesaAyuda\Service\CierreSolicitudService;
use MesaAyuda\Exception\ReglaNegocioException;

try {
    $solicitudUno = new Solicitud(101, "Impresora rota");
    $solicitudDos = new Solicitud(105, "Servicio caido");

    $serviceEmail = new CierreSolicitudService(new NotificadorEmail());
    $serviceEmail->ProcesarCierre($solicitudUno, "Se cambio el rodillo de la impresora, ya se encuentra funcional.");

    $serviceEmail = new CierreSolicitudService(new NotificadorEmail());
    $serviceEmail->ProcesarCierre($solicitudDos, " ");
} catch (ReglaNegocioException $e) {
    echo "Error de negocio: " . $e->getMessage() . "\n";
}
