<?php

namespace MesaAyuda\Application;

use MesaAyuda\Domain\Solicitud;
use MesaAyuda\Domain\Notificador;
use MesaAyuda\Domain\ReglaNegocioException;
use Throwable;

class CerrarSolicitudService
{
    private Notificador $notificador;

    public function __construct(Notificador $notificador)
    {
        $this->notificador = $notificador;
    }

    public function procesarCierre(Solicitud $solicitud, string $resolucion)
    {
        echo "Cierre de la solicitud N°" . $solicitud->getId() . "...<br>";
        try {
            $solicitud->asignarResolucion($resolucion);
            echo "Se agrego la resolucion con exito<br>";
            $solicitud->cerrar();
            echo "La solicitud fue cerrada con exito <br>";
        } catch (ReglaNegocioException $e) {
            echo json_encode(["ok" => false, "mensaje" => $e->getMessage()]);
        } catch (Throwable $e) {
            error_log("[TECNICO]" . $e);
            echo json_encode(["ok" => false, "mensaje" => "Hubo un error interno. Estamos trabajando en ello."]);
        }
        echo "<br>";
    }
}
