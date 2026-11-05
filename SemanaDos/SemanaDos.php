<?php

//Ejercicio uno
echo "<h3>Ejercicio uno</h3>";
$solicitudes = [["id" => 1, "titulo" => "Impresora rota", "estado" => "abierta", "prioridad" => "critica"],
                ["id" => 2, "titulo" => "Consulta de boleta", "estado" => "cerrada", "prioridad" => "media"],
                ["id" => 3, "titulo" => "Servicio caido", "estado" => "abierta", "prioridad" => "critica"]];

echo "Las solicitudes estan compuestas por: <br>";

foreach ($solicitudes[0] as $titulo => $valor) {
    echo $titulo . PHP_EOL;
}

echo "<br><br>";

date_default_timezone_set('America/Argentina/Buenos_Aires');

$solicitudes[0] += ["nombre" => "Martin", "apellido" => "Fernandez", "fecha" => date('d/m/Y'), "horario" =>  date('H:i:s')];
$solicitudes[1] += ["nombre" => "Victoria", "apellido" => "Paladino", "fecha" => date('d/m/Y'), "horario" =>  date('H:i:s')];
$solicitudes[2] += ["nombre" => "Marcos", "apellido" => "Jueguen", "fecha" => date('d/m/Y'), "horario" =>  date('H:i:s')];

echo "La solicitudes son: <br>";

for ($solicitud = 0; $solicitud < count($solicitudes); $solicitud++) {
    foreach ($solicitudes[$solicitud] as $titulo => $valor) {
        echo $titulo . ": " . $valor . "<br>";
    }
    echo "<br>";
}


//Ejercicio dos
echo "<h3>Ejercicio dos</h3>";
// Filtrar solicitudes abiertas
echo "Las solicitudes abiertas son: <br>";

$solicitudes_filtradas = array_filter($solicitudes, fn($solicitud) => $solicitud["estado"] === "abierta");

foreach ($solicitudes_filtradas as $solicitud) {
    foreach ($solicitud as $titulo => $valor) {
        echo $titulo . ": " . $valor . "<br>";
    }
    echo "<br>";
}

//Lista con formato "#101 - Impresora rota"
$lista = array_map(fn($s) => ($s["id"] . " - " . ($s["titulo"] ?? "Sin solicitud asociada")), $solicitudes_filtradas);

echo "La lista con formato: #101 - Impresora rota <br>";
foreach ($lista as $titulos) {
    echo $titulos . "<br>";
}

//Ana es parte del equipo
$ids = [101, 102, 103];
$tecnicos = ["Ana", "Luis", "Maria"];

$asignaciones = array_combine($ids, $tecnicos);
$existe = in_array("Ana", $tecnicos);


//Ejercicio tres 
echo "<h3>Ejercicio tres</h3>";
//Clasificación de los casos 
echo "a) Un correo sin @ es una validación de negocio, este se produce debido a una confusion o error del usuario debido a que la dirección de correo debe contener un nombre, seguido por un arroba y finalizado con un dominio. <br>";
echo "b) Cerrar una solicitud sin resolución es una validación de negocio debido a que el usuario debe notar que la solicitud tiene que ser resuelta para poder darla por finalizada. <br>"; 
echo "c) Que la tabla de la base de datos no exista es un error técnico, no hay nada que el usuario pueda realizar para arreglar el error. Si la tabla no existe es un problema grave del sistema que impedirá el correcto funcionamiento del sistema. <br>";
echo "d) Una prioridad con un valor invalido es una validación de negocio; el usuario puede, sin saberlo o por confusión, ingresar un valor incorrecto. Ante esto el sistema debe establecer que el valor es invalido y notificar cual es el rango al usuario para que pueda hacerlo correctamente. <br>";
"e) Si el disco del servidor esta lleno es un error técnico debido a que es un problema interno del sistema y no hay nada que el usuario pueda hacer para impedirlo. Habiendo un error en el calculo del alcance que el sistema tendría. <br>";

echo "<br>";


//Ejercicio cuatro
echo "<h3>Ejercicio cuatro</h3>";
class ReglaNegocioException extends RuntimeException {}

//Service
function cambiarPrioridad (array $s, string $nueva, bool $esSupervisor) {
    if ($s["prioridad"] === "critica" && $esSupervisor == false) {
        throw new ReglaNegocioException("La prioridad o el rol no son los necesarios para que ocurra una modificación");
    }

    $s["prioridad"] = $nueva; // se cambia la prioridad si el usuario es supervisor.
    echo "La solicitud fue actualizada, resultando: <br>";
    foreach ($s as $titulo => $valor) {
        echo $titulo . ": " . $valor . " - " . PHP_EOL;
    }
    echo "<br>";
}

//Controller
try {
    cambiarPrioridad($solicitudes[1], "baja", false);
    echo "Nueva prioridad establecida. <br>";
} catch (ReglaNegocioException $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

//Ejercicio seis
echo "<h3>Ejercicio seis</h3>";

echo "a) El login debe de realizarse mediante un post ya que realizar el inicio de sesión implica poner el usuario y contraseña (siendo la misma información sensible). De hacerlo con un get la información viajaria y se mostraria en la url, siendo esto un grave error. <br>";
echo "b) La busqueda de producto por nombre se puede realizar con get, esta no compromete ningun tipo de información sensible que no pueda ser mostrada en la url. Siendo un filtro especifico entre opciones que el usuario dispone. <br>";
echo "c) Cambiar la contraseña debe de realizarse mediante post, ya que la información que maneja es sumamente sensible para el usuario. Y busca realizar una modificación en esta información. <br>";
echo "d) Realizar un filtro por un rango de fechas se puede realizar mediante get; ya que, al igual que en el b, el filtro no implica manejo de información sensible. Y se busca recuperar o traer información ya existente. <br>";
"e) Subir un archivo debe realizarse mediante un post. Debido a que se esta enviando la información y también a la limitación del tamaño y formato de los archivos. <br>";

?>