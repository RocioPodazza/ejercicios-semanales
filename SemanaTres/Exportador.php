<?php
interface Exportador {
    public function exportar(array $datos): string;
}

class ExportadorCSV implements Exportador {
    public function exportar (array $datos): string {
        return "Se exporta el CSV con los siguientes datos: <br>" . json_encode($datos);
    }
}

class ExportadorJson implements Exportador {
    public function exportar (array $datos): string {
        return "Se exporta el Json con los siguientes datos: <br>" . json_encode($datos);
    }
}

class ReporteSolicitudes {
    private Exportador $exportador;

    public function __construct(Exportador $exportador) {
        $this->exportador = $exportador;    
    }

    public function exportarReporte (array $datos) {
        return $this->exportador->exportar($datos);
    }
}

// Ejemplo de uso 
$solicitudes = [["id" => 1, "titulo" => "Impresora rota", "estado" => "abierta", "prioridad" => "critica"],
                ["id" => 2, "titulo" => "Consulta de boleta", "estado" => "cerrada", "prioridad" => "media"],
                ["id" => 3, "titulo" => "Servicio caido", "estado" => "abierta", "prioridad" => "critica"]];

echo "<h3>Ejercicio cuatro</h3>";
// Con CVS
$reporteCVS = new ReporteSolicitudes(new ExportadorCSV());
echo $reporteCVS->exportarReporte($solicitudes);

echo "<br><br>";

// Con JSON 
$reporteJson = new ReporteSolicitudes(new ExportadorJson());
echo $reporteJson->exportarReporte($solicitudes);
?>