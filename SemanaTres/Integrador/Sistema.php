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
        if ($this->resolucion === null || $this->resolucion === " ") {
            throw new ReglaNegocioException("Error de negocio: No se puede cerrar la solucitud si no tiene resolución.");
        }
        $this->estado = "Cerrada";
    }
}

interface Notificador {
    public function enviar(string $mensaje);
}

?>