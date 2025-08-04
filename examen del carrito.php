<?php
$catalogo =[
    [ "nombre" => "Laptop", "precio" => 1200 , "stock" => 5 ],
    [ "nombre" => "Smartphone", "precio" => 800 , "stock" => 10 ],
    [ "nombre" => "Tablet", "precio" => 600 , "stock" => 8 ],
    [ "nombre" => "Monitor", "precio" => 300 , "stock" => 15 ],
    [ "nombre" => "Teclado", "precio" => 50 , "stock" => 20 ]
]

function agregar_producto($catalogo,$nombre,$precio,$stock) {
    $catalogo[]= [
        "nombre" => $nombre,
        "precio" => $precio,
        "stock" => $stock
    ];
}

function buscar_producto($catalogo, $nombre_buscado) {
    foreach ($catalogo as $producto) {
      if(strtolower ($producto["nombre"]) == strtolower($nombre_buscado)) {
            return $producto;

}
}
    return null;
}

function calcular_total_valor_stock($catalogo) {
    $total = 0;
    foreach ($catalogo as $producto) {
        $total += $producto["precio"] * $producto["stock"];
    }
    return $total;
}
?>