<?php

    // Variable
    $num = -12;
    echo ("Condicional");
    echo "<br>";
    // Condicioal 
    if ($num > 0){
        echo ("El número es positivo "."($num)");

    }elseif ($num < 0){
        echo( "Núemero es negativo "."($num)");

    }else{
        echo("El número es cero "."($num)");
    }

    echo "<br>";
    echo "<hr>";

// ----------------------------------------------------------------------------
    
echo ("Ejemplo for ");
    echo "<br>";

    //  inicio,  fin,      pasos
    for($x = 0 ; $x < 100; $x+=1){
        if($x % 2 == 0){
            echo (" | ".$x);
        }
    }

    echo "<br>";
    echo "<hr>";

// ----------------------------------------------------------------------------
    
    echo "Ejemplo de While";
    echo "<br>";

    $fila = 1;
    while($fila < 10){
        echo "<button> click aquí ".$fila."</button>";
        echo "<br>";
        $fila++;
    }   

?>