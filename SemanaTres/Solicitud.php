<?php

class ReglaNegocioException extends RuntimeException {}

class Solicitud {
    public int $id;
    public string $titulo;
    public string $estado;
    private string $prioridad;

    public function __construct(int $id, string $titulo) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->estado = "abierta";
        $this->prioridad = "media";
    }

    //Ejercicio uno
    public function descripcion(): string {
        return "{$this->id} - {$this->titulo} [{$this->estado}]";
    }

    public function estaAbierta(): bool {
        if ($this->estado == "abierta") {
            return true;
        } else {
            return false;
        }
    }

    //Ejercicio dos
    public function cambiarPrioridad(string $nueva) {
        if ($nueva == "baja" | $nueva == "media" | $nueva == "alta") {
            $this->prioridad = $nueva;
            return "La nueva prioridad establecida es: " . $nueva . "<br>";
        } else {
            throw new ReglaNegocioException("La priorodad ingresada es incorrecta, las prioridades aceptadas son 'baja', 'media' o 'alta'.");
        }
    }
}

$s1 = new Solicitud(1, "Impresora no enciende");
$s2 = new Solicitud(2, "Servidor caido");
$s3 = new Solicitud(3, "Consulta de boleta");

echo "<h3> Ejercicio Uno </h3>";
echo $s1->descripcion() . "<br>";
echo $s2->descripcion() . "<br>";
echo $s3->descripcion() . "<br>";

echo "<br>";

echo "<h3> Ejercicio Dos </h3>";
echo $s1->estaAbierta() . "<br>";
echo $s1->cambiarPrioridad("alta") . "<br>";

echo "<br>";

echo "<h3> Ejercicio tres </h3>";
echo "Clasificación entre herencia y composición. <br>";
echo "    a) Solicitud y SolicitudUrgente: es un caso de herencia, una SolicitudUrgente hereda los campos de Solicitud sumando propios, que especifiquen su urgencia. <br>";
echo "    b) Usuario y carrito: es un caso de composición, un Usuario tiene un Carrito. Son dos clases independientes con sus propios campos, siendo que el Carrito es parte de la composición del Usuario. <br>";
echo "    c) NotificadorEmail y Notificador: es un caso de herencia, el NotificadorEmail continua siendo un Notificador que se especifica en emails. <br>";
echo "    d) Reporte y GeneradorPDF: es un caso de composición, un Reporte tiene un GeneradorPDF que permite exportar su contenido. Siendo dos cosas independientes. <br>";


?>