<?php
//Saludo
print "<h1>Bienvenido!</h1>";
print "<p>El día de hoy es: " . date('d/m/Y') . "</p>";

//Urgencia
$titulo = "Error";
$urgencia = 9;
$esUrgente = True;
$etiquetas = ["red", "acceso"];

var_dump($titulo);
var_dump($urgencia);
var_dump($esUrgente);
var_dump($etiquetas);

$urgencia = 3;

echo "<p>Cambió la urgencia a $urgencia</p>";
var_dump($urgencia);

//Turno
$turno = "mañana";

switch ($turno) {
    case "mañana":
        echo "<p>¡Buenos días!</p>";
        break;
    case "tarde":
        echo "<p>¡Buenas tardes!</p>";
        break;
    default:
        echo "<p>¡Buenas noches!</p>";
        break;
}

//Lista de urgencias
$urgencias = [9,6,2,5,4];

foreach ($urgencias as $u) {
    echo $u . PHP_EOL;
}

echo "<br>";

for ($x = 1; $x <= 5; $x++) {
    echo $x . PHP_EOL;
}

echo "<br>";
//Ordenar urgencia
function calcularPrioridad(int $urgencia) {
    if ($urgencia >= 8) {
        echo "<p>La urgencia es alta</p>";
    } elseif ($urgencia >= 5) {
        echo "<p>La urgencia es media</p>";
    } else {
        echo "<p>La urgencia es baja</p>";
    }
}

calcularPrioridad(9);
calcularPrioridad(8);
calcularPrioridad(5);
calcularPrioridad(4);


?>