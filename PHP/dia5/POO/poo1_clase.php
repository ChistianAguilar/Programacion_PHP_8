<?php

    // Clase simple

    // Una clase es una plantilla para crear objetos
    // Definie propiedades (variables) y métodos (funciones)

    class Persona{
        public $nombre;
        public $edad;

        public function saludar(){
            return "Hola, soy {$this-> nombre} y tengo {$this->edad} años";
            // $this hace referencia a variables 
        }
    }

    // Crear un objeto (istanica) de la calse
    $persona = new Persona();
    $persona->nombre = "Leba";
    $persona->edad = 20;
    echo $persona->saludar();


?>