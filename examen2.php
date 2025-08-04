<?php
$estudiantes = [
    [ "nombre" => "Elena", "nota" => 95 ], 
    [ "nombre" => "Miguel", "nota" => 82 ],
    [ "nombre" => "Ana", "nota" => 88 ], 
    [ "nombre" => "Carlos", "nota" => 76 ],  
    [ "nombre" => "Sofía", "nota" => 100 ] 
];

$notas = [
[ "materia" => "Matemáticas", "nota" => 95 ],
[ "materia" => "Lengua", "nota" => 88 ],
[ "materia" => "Ciencias", "nota" => 92 ],
[ "materia" => "Historia", "nota" => 85 ],
[ "materia" => "Geografía", "nota" => 90 ]

];

foreach ($estudiantes as $estudiante) {
    echo "El estudiante " . $estudiante["nombre"] . " tiene una nota de " . $estudiante["nota"] . "\n";
}
echo "\n";
echo "Notas de las materias:\n";
foreach ($notas as $nota) {
    echo "La materia " . $nota["materia"] . " tiene una nota de " . $nota["nota"] . "\n";
}
?>