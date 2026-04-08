<?php
    // Días de la semana
    $dia[0] = "Domingo";
    $dia[1] = "Lunes";
    $dia[2] = "Marter";
    $dia[3] = "Miércoles";
    $dia[4] = "Jueves";
    $dia[5] = "Viernes";
    $dia[6] = "Sábado";


    // Meses
    $meses[0] = "Enero";
    $meses[1] = "Febrero";
    $meses[2] = "Marzo";
    $meses[3] = "Abril";
    $meses[4] = "Mayo";
    $meses[5] = "Junio";
    $meses[6] = "Julio";
    $meses[7] = "Agosto";
    $meses[8] = "Septiembre";
    $meses[9] = "Octubre";
    $meses[10] = "Noviembre";
    $meses[11] = "Diciembre";

    // Productos
    $producto = [

        "papa" => "19000 Kg",
        "tomate" => "10000 Kg",
        "cebolla" => "10000 Kg",
        "lechuga" => "5000 Kg",

    ];


    // Imprimer las cosas

    echo "<hr>";
    echo "Hoy es: ".$dia[4];
    echo "<br>";
    echo "<hr>";

    echo "Hoy es: ".$dia[5]," de ". $meses[2];
    echo "<br>";
    echo "<hr>";

    echo "El precio de la papa es: ".$producto["papa"];
    echo "<br>";
    echo "<hr>";

?>