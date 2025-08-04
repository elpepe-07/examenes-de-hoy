<?php
$frutas = ["Manzana", "Naranja", "Fresa", "Pera"  , "Plátano"];
echo "la primera fruta es  : " . $frutas[0] . "\n"; 
echo "la segunda fruta es : " . $frutas[1] . "\n"; 
echo "la tercera fruta es : " . $frutas[2] . "\n";
echo "la cuarta fruta es : " . $frutas[3] . "\n";
echo "la quinta fruta es : " . $frutas[4] . "\n";

$manzana = [
    "nombre"   => "manzana", // "nombre" es la clave, "Carlos" es el valor
    "precio" => 10,
    "stock"     => "disponible"
];
echo "MI fruta favorita es : " . $manzana["nombre"] . "vale " .$manzana["precio"]. "y estara en stock? ".$manzana["stock"].
"\n"; 
?>