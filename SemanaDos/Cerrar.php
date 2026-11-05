<?php
// cerrar.php — VERSIÓN CON ERRORES: hay que corregir el try/catch

class ReglaNegocioException extends RuntimeException {}

function cerrarSolicitud(array $solicitud): void
{
    if (empty($solicitud["resolucion"])) {
        throw new ReglaNegocioException(
            "La solicitud #{$solicitud['id']} no puede cerrarse sin resolución."
        );
    }
}

function obtenerSolicitud(int $id): array
{
    // Simula una falla técnica de base de datos
    throw new RuntimeException(
        "SQLSTATE[HY000] Access denied for user 'admin'@'localhost' "
        . "(using password: YES) in /var/www/html/db.php on line 42"
    );
}

// El usuario envía el id por POST
 $id = (int) ($_POST["id"] ?? 0);

 /*
try {
    $solicitud = obtenerSolicitud($id);
    cerrarSolicitud($solicitud);
    echo "Solicitud cerrada correctamente.";
} catch (Throwable $e) {
    echo $e->getMessage();
}
*/

echo "<h3>Ejercicio cinco</h3>";

//Nuevo try/catch
try {
    $solicitud = obtenerSolicitud($id);
    cerrarSolicitud($solicitud);
    echo "La solicitud fue cerrada correctamente.";
    http_response_code(200);
    echo json_encode(["ok" => true]);
} catch (ReglaNegocioException $e) {
    http_response_code(422); // Error 422 - error de entidad no procesable (el usuario ingreso un dato invalido)
    echo json_encode(["ok" => false, "mensaje" => $e->getMessage()]);
} catch (Throwable $e) {
    error_log("[TECNICO]" . $e); // Se hace el log del error
    http_response_code(500); // Error 500 - error interno del servidor
    echo json_encode(["ok" => false, "mensaje" => "Hubo un error interno. Estamos trabajando en ello."]);
}


echo "<h3>Errores que tiene el codigo: </h3>"; 
echo "1. Al realizar obtenerSolicitud se termina mostrando al usuario información sensible, el usuario, contraseña y la ubicación del error.<br>";
echo "2. No se filtran las muestras de errores, el codigo le muestra por igual al usuario los errores de las reglas de negocio y los técnicos (mediante el throwable).<br>";
echo "3. No hay un log que registre que el error técnico tuvo lugar, por lo que el mismo se ve perdido ante quienes manejan el sistema.";
echo "4. <br>";

echo "<h3>Las excepciones que pueden lanzarse son: </h3>";
echo "1. La falla de la base de datos, la cuál es un error técnico. <br>";
echo "2. Que la solicitud no puede ser cerrada debido a que falta su resolución, el cuál es un error de negocio. <br>";

?>