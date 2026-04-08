<?php

    session_start();

    // Destruye la sesión
    session_destroy();  

    // Se utiliza par redireccionar a un citio
    header("location:login.php");
    exit(); // Biene acompallado con el hader
?>