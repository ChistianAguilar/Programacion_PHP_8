<?php

    // Composición

    // Relación fuerte:Una clase CREA y POSEE otra clase
    // Si se destruye el ojeto contenedor, se destruye lo contenido
    // "El Motor no puede existir si el Coche"


    class Motor{
        public function encender(){
            return "Motor encendido";
        }
    }


    class Coche{
        private $motor;

        public function __construct(){
            // El motor se crea Dentre del coche
            // NO existe fuera del coche
            $this->motor = new Motor();

        }

        public function arrancar(){
            return $this->motor->encender(). " - Coche listo para rodar";
        }
    }


    // Al cerar el coche, auromáticamente se crea su motor
    $coche = new Coche();
    echo $coche->arrancar();

?>