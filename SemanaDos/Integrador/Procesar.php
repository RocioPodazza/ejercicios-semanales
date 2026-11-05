<?php

$solicitudes = [["id" => 1, "titulo" => "Impresora rota", "estado" => "abierta", "prioridad" => "critica"],
                ["id" => 2, "titulo" => "Consulta de boleta", "estado" => "cerrada", "prioridad" => "media"],
                ["id" => 3, "titulo" => "Servicio caido", "estado" => "abierta", "prioridad" => "critica"]];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $titulo = datoCorrecto($_POST["titulo"] ?? "");
        $descripcion = datoCorrecto($_POST["descripcion"] ?? "");

        $buscada = ["titulo" => $titulo, "descripcion" => $descripcion];

        echo "Los datos ingresados son: ";
        print_r($buscada);
        echo "<br><br>";

        //Busco la solicitud ingresada entre las existentes
        $solicitud_buscada = array_search($buscada["titulo"], array_column($solicitudes, "titulo"));

        if ($solicitud_buscada !== false) {
            echo "La solicitud buscada es: <br>";
            print_r ($solicitudes[$solicitud_buscada]);
        } else {
            echo "El titulo buscado: '" . $buscada["titulo"] . "', no se encuentra entre las solicitudes existentes";
        }
        echo "<br><br>";

        //Busco las solicitudes abiertas con array_filter
        echo "Las solicitudes abiertas son: <br>";
        $solicitudes_filtradas = array_filter($solicitudes, fn($solicitud) => $solicitud["estado"] === "abierta");
        if (!empty($solicitudes_filtradas)) {
            foreach ($solicitudes_filtradas as $solicitud) {
                print_r($solicitud);
                echo "<br>";
            }
        } else {
            echo "No hay solicitudes abiertas actualmente.";
        }

    } catch (Exception $e) {
        echo json_encode(["ok" => false, "mensaje" => $e->getMessage()]);
    } catch (Throwable $e) {
        error_log("[TECNICO]" . $e);
        http_response_code(500);
        echo "Hubo un error interno. Estamos trabajando en ello.";

        }
}

/*
function solicitudesAbiertas($solicitudes) {
    $abiertas = [];
    for ($solicitud = 0; $solicitud < count($solicitudes); $solicitud++) {
        if ($solicitudes[$solicitud]["estado"] === "abierta") {
            $abiertas[] += $solicitudes[$solicitud];
            print_r($solicitudes[$solicitud]);
        }
    }
}*/

function datoCorrecto($datos) {
    $datos = trim($datos);
    $datos = htmlspecialchars($datos);
    return $datos;
}


?>