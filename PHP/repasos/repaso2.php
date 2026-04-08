<?php

    // Ejrcicio 2: if/else y switch / Categorizacion de cliente

    declare(strict_types=1);

    $cliente = "Juan Perez";
    $montoCompra = 2500000;
    $tipoPago = "efectivo"; // efectivom, tarjeta, transferencia


    // If-elese para descuento por monto
    if ($montoCompra >= 3000000){
        $descuento = 15;

    }elseif ($montoCompra >= 1500000){
        $descuento = 10;

    }else {
        $descuento = 5;
    }


    // Switch para metodo de pago
    // $ajuste depende de tipPago, agregar descuento segun el metodo de pago
    switch ($tipoPago) {
        case "tarjeta":
            $ajuste = 2;
            break;
        case "transferencia":
            $ajuste = -1;
            break;
        default:
            $ajuste = 0;
    }
    
    $total = $montoCompra * (1 - $descuento/100) *(1 + $ajuste/100);
    echo "Cliente: $cliente\n";
    echo "Total a pagar: Gs. " . number_format($total, 0, ',' , '.') . "\n";
?>