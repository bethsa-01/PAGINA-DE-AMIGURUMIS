<?php
// Recibir datos con GET y asegurar que sean enteros
$ddias = isset($_GET['ddias']) ? (int)$_GET['ddias'] : 0;
$dhoras = isset($_GET['dhoras']) ? (int)$_GET['dhoras'] : 0;
$dmin = isset($_GET['dmin']) ? (int)$_GET['dmin'] : 0;

$dificultad = isset($_GET['dificultad']) ? (int)$_GET['dificultad'] : 0;
$queda = isset($_GET['queda']) ? (int)$_GET['queda'] : 0;
$calidadestambre = isset($_GET['calidadestambre']) ? (int)$_GET['calidadestambre'] : 0;
$precio = isset($_GET['precio']) ? (int)$_GET['precio'] : 0;

// Evitar división por cero
$dmin_safe = max(100000, $dmin);

// Cálculo corregido
$calculo = (
    ((60 / $dmin_safe) * ($queda * 0.7) + ($dificultad * 0.3)) * 0.4
) + (
    ($dhoras * (($queda*0.5) + ($dificultad*0.5))) * 0.4
) + (
    (($ddias*24) * (($queda*0.5) + ($dificultad*0.5))) * 0.4
) + (
    ($precio * $calidadestambre) / 100
) -12;
//$calculo = ((60 / $dmin_safe) * ($queda * 0.7) + ($dificultad * 0.3))*.4 ;

// Redondear resultado
$calculo = round($calculo, 2);

// Redirigir con el resultado como GET
header("Location: calculadora.php?precio=$calculo");
exit();
?>
