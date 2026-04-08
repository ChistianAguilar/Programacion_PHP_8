<?php

    // Asosciación

    // Relación donde dos objeto se conocen pero existen independentemente
    // Ninguno depende del otro para existir

    class Estudiante{
        public $nombre;

        public function __construct($nombre){
            $this->nombre = $nombre;
        }
    }


    class Curso{
        public $nombreCurso;

        public function __construct($nombreCurso){
            $this->nombreCurso = $nombreCurso;
        }

        public function inscribir($estudiante){
            return "{$estudiante->nombre} se inscribió en {$this->nombreCurso}";
        }

    }


    // Ambos objetos existen independientemente
    $estudiante = new Estudiante("Leba");
    $curso = new Curso("Informatica");


    // Se relacionan temporalmente
    echo $curso->inscribir($estudiante);

?>