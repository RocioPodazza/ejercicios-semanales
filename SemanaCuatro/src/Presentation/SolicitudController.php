<?php

namespace MesaAyuda\Presentation;

use MesaAyuda\Application\CerrarSolicitudService;
use MesaAyuda\Domain\ReglaNegocioException;
use MesaAyuda\Domain\Solicitud;
use MesaAyuda\Infrastructure\SolicitudesRepository;
use Throwable;

class SolicitudController
{
    public function __construct(private CerrarSolicitudService $service, private SolicitudesRepository $repository)
    {
    }

    public function index(): void
    {
        //Controller - le pide al repositorio las solicitudes abiertas
        $solicitudesAbiertas = $this->repository->obtenerAbiertas();

        //Vista - tabla con el listado de solicitudes abiertas
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<thead><tr><th>ID</th><th>Asunto</th><th>Estado</th></tr></thead>";
        echo "<tbody>";

        foreach ($solicitudesAbiertas as $solicitud) {
            $id = htmlspecialchars((string)$solicitud['id']);
            $asunto = htmlspecialchars($solicitud['asunto']);
            $estado = htmlspecialchars($solicitud['estado']);

            echo "<tr><td>{$id}</td><td>{$asunto}</td><td>{$estado}</td></tr>";
        }

        echo "</tbody></table>";
        echo "<br><h3>Cerrar una solicitud</h3>";
        echo "<form method='POST' action='/EjerciciosSemanales/SemanaCuatro/index.php/solicitudes/cerrar'>";
        echo "ID: <input type='number' name='id' value='101' required> ";
        echo "Resolución: <input type='text' name='resolucion' value='Solucionado' required> ";
        echo "<button type='submit'>Cerrar solicitud</button>";
        echo "</form>";
    }

    public function cerrar(array $postData): void
    {
        try {
            $id = (int) ($postData["id"] ?? 0);
            $resolucion = trim($postData["resolucion"] ?? "");

            // Busca la solicitud por id
            $solicitud = $this->repository->buscarPorId($id);
            if ($solicitud === null) {
                http_response_code(404);
                echo "No se encontró la solicitud con ID {$id}.";
                return;
            }
            // Se pasa la solicitud para ser cerrda
            $this->service->procesarCierre($solicitud, $resolucion);
            http_response_code(200);
        //Regla de negocio incumplida
        } catch (ReglaNegocioException $e) {
            http_response_code(422);
            echo $e->getMessage();
        //Problema interno
        } catch (Throwable $e) {
            error_log("[TECNICO] " . $e->getMessage());
            http_response_code(500);
            echo "Ocurrió un error inesperado.";
            echo "ERROR REAL: " . $e->getMessage() . " en " . $e->getFile() . " línea " . $e->getLine();
        }
    }
}
