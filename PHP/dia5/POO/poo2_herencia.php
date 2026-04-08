<?php

    // Herencia

    // Una clase puede heredar propiedades y métodos de otra clase
    // Usa "extends" para heredar


    class Animal{
        public $nombre;

        public function comer(){
            return "{$this->nombre} está comiendo";

        }
    
    }


    // Perro hereda todo de animal y agrega suspropios métodos
    class Perro extends Animal{
        public function ladrar(){
            return "{$this->nombre} dice: ¡Guau guau!";
        }
    }


    $perro = new Perro();
    $perro->nombre ="Max";
    echo $perro->comer(). "\n"; // Método heredardo de Animal
    echo $perro->ladrar();  // Método propio de Perro

?>