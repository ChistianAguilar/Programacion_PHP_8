<?php

    // Agregación

    // Relación débil: Una clase USA otra clase
    // Los objetos pueden existir independientemente
    // "Los Empleados pueden existir sin el Departamento"


    class Empleado {
        public $nombre;

        public function __construct($nombre){
            $this->nombre = $nombre; // $this hace referencia a variables
        }
    }

    class Departamento{
        public $nombreDep;
        private $empleados = [];

        public function __construct($nombreDep){
            $this->nombreDep = $nombreDep;
        }

        public function agregarEmpleado($empleado){
            // El empleado ya existe, solo lo agregamos
            $this->empleados[] = $empleado;
        }

        public function listarEmpleados(){
            $lista = "Empleados de {$this->nombreDep}:\n";
            foreach ($this->empleados as $emp) { // foreach recorre empleados
                $lista .= "- {$emp->nombre}\n"; // el ".=" es el concatenador es como "+="
            }
            return $lista;
        }
    }


    // Los empleados se crean independientemente
    $emp1 = new Empleado("Carlos");
    $emp2 = new Empleado("Ana");
    $emp3 = new Empleado("Leba");

    // Luego se agregan al departamento
    $departamento = new Departamento ("Ventas");
    $departamento->agregarEmpleado($emp1);
    $departamento->agregarEmpleado($emp2);
    $departamento->agregarEmpleado($emp3);

    echo $departamento->listarEmpleados();

    // Los empledos siguen eistiendo aunque se elimine el departamento


?>