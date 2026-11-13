<?php

require_once __DIR__ . '/vendor/autoload.php';
use MesaAyuda\Domain\Solicitud;
use MesaAyuda\Infrastructure\NotificadorEmail;
use MesaAyuda\Application\CerrarSolicitudService;
use MesaAyuda\Domain\ReglaNegocioException;
use MesaAyuda\Infrastructure\SolicitudesRepository;
use MesaAyuda\Presentation\SolicitudController;

echo "<h3>Ejercicio uno y dos </h3>";

try {
    $solicitudUno = new Solicitud(101, "Impresora rota");
    $solicitudDos = new Solicitud(105, "Servicio caido");

    $serviceEmail = new CerrarSolicitudService(new NotificadorEmail());
    $serviceEmail->ProcesarCierre($solicitudUno, "Se cambio el rodillo de la impresora, ya se encuentra funcional.");

    $serviceEmail = new CerrarSolicitudService(new NotificadorEmail());
    $serviceEmail->ProcesarCierre($solicitudDos, " ");
} catch (ReglaNegocioException $e) {
    echo "Error de negocio: " . $e->getMessage() . "\n";
}

echo "<br>";
echo "<h3>Ejercicio cuatro</h3>";
echo "a) Un template twig pertenece a la capa de presentación debido a que el mismo se encarga de que el usuario se comunique con el sistema, funcinando como entrada. <br>";
echo "b) SolicitudRepositoryMySQL pertenece a la capa de infraestructura, es el medio de comunicacion del sistema con la base de datos. <br>";
echo "c) ReglaNegocioException pertenece a la capa de dominio ya que se encarga de establecer aquello que sobrepasa las reglas de negocio que se deben seguir. <br>";
echo "d) Un controller que lee un post pertenece a la capa de presebtación debido a que es la capa que se encarga de traducir lo que el usuario hace (en este caso el post) al sistema para que lo realice. <br>";
echo "e) Monolog, es una libreria de composer, pertenece a la capa de infraestructura ya que es quien se encarga de registrar los logs . <br>";

echo "<br>";
echo "<h3>Ejercicio cinco</h3>";

//GET /solicitudes
$uri    = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$uri    = str_replace('/EjerciciosSemanales/SemanaCuatro/index.php', '', $uri);
$metodo = $_SERVER["REQUEST_METHOD"];
$c = new SolicitudController(new CerrarSolicitudService(new NotificadorEmail()), new SolicitudesRepository());

if ($uri === "/solicitudes" && $metodo === "GET") {
    $c->index();
} elseif ($uri === "/solicitudes/cerrar" && $metodo === "POST") {
    $c->cerrar($_POST);
} else {
    http_response_code(404);
    echo "Pagina no encontrada";
}
