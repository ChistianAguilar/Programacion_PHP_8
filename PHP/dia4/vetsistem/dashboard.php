<?php

    session_start();

    // Verifica si existe el susario
    if(isset ($_POST["user"])){
        $usuario = $_POST["user"];
        $_SESSION['usuario'] = $usuario;
        
    }

    // Si existe el usuario se ejecuta esto 
    if(isset($_SESSION['usuario'])){
        $usuario = $_SESSION['usuario'];
        echo "<h1>Usted a inisiado como: </h1>"."<h1>--> $usuario <--</h1>";
        echo "<h1> Bienvenido </h1>";

        // Boton para ir al lagout.php
        echo "
        <form action = 'logout.php'>
            <button type = 'submit'> Salir </button>
        </form>
        ";
    }

?>

<!-- Estilo para la página -->
<link rel="stylesheet" href="styles_login.css">