<?php
class ReglaNegocioException extends RuntimeException {}

class Solicitud {
    private int $id;
    private string $titulo;
    private string $estado;
    private ?string $resolucion;

    public function __construct(int $id, string $titulo) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->estado = "Abirta";
        $this->resolucion = null;
    }

    public function getId() {
        return $this->id;
    }

    public function getEstado() {
        return $this->estado;
    }

    public function asignarResolucion(string $resolucion) {
        $this->resolucion = trim($resolucion);
    }

    public function cerrar() {
        if ($this->resolucion === null || trim($this->resolucion === "" )) {
            throw new ReglaNegocioException("Error de negocio: No se puede cerrar la solucitud si no tiene resolucion.");
        }
        $this->estado = "Cerrada";
    }
}

interface Notificador {
    public function enviar(string $mensaje):void;
}


class NotificadorEmail implements Notificador {
    public function enviar(string $mensaje):void {
        echo "Email - Notificación enviada: " . $mensaje . " <br>";
    }
}

class NotificadorWhatsApp implements Notificador {
    public function enviar(string $mensaje):void {
        echo "WhatsApp - Notificación enviada: " . $mensaje . " <br>";
    }
}

class CierreSolicitudService {
    private Notificador $notificador;

    public function __construct(Notificador $notificador) {
        $this->notificador = $notificador;
    }

    public function ProcesarCierre(Solicitud $solicitud, string $resolucion) {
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

//Solicitudes
$solicitudUno = new Solicitud(101, "Impresora rota");
$solicitudDos = new Solicitud(105, "Servicio caido");
$solicitudTres = new Solicitud(100, "Consulta de boleta");

$serviceEmail = new CierreSolicitudService(new NotificadorEmail());
$serviceEmail->ProcesarCierre($solicitudUno, "Se cambio el rodillo de la impresora, ya se encuentra funcional.");

$serviceWhatsApp = new CierreSolicitudService(new NotificadorWhatsApp());
$serviceWhatsApp->ProcesarCierre($solicitudDos, "Se arreglo la falla en el servicio.");

$serviceEmail = new CierreSolicitudService(new NotificadorEmail());
$serviceEmail->ProcesarCierre($solicitudTres, " ");

?>