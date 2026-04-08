<?php

    // Ejercicio 3: Arrays y bucles - Inventario de producto
    declare(strict_types=1);

    $productos = [

        ["nombre" => "Arroz 1Kg", "precio" => 8500, "stock" => 50],
        ["nombre" => "Aceite 900ml" , "precio" => 18000, "stock" => 30],
        ["nombre" => "Azucar 1Kg", "precio" => 6500, "stock" => 45]

    ];


    echo "=== INVENTARIO ===<br>";
    for ($i = 0; $i < count($productos); $i++){
        echo ($i+1) . ". {$productos[$i]['nombre']} - ";
        echo "Gs. " . number_format($productos[$i]['precio'], 0, ',' , '.') . " - ";
        echo "Stock: {$productos[$i]['stock']}<br>";
        
    }

    echo "<br>=== PRODUCTO CON STOCK BAJO ===<br>";
    foreach ($productos as $prod) {
        if ($prod['stock'] < 40){
            echo "{$prod['nombre']} - Solo {$prod['stock']} unidades<br>";
            
        }
    }
?>