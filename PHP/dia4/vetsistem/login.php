<?php

  session_start();  

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vetsystem</title>
    <link rel="stylesheet" href="styles_login.css">

</head>
<body>

    <h1>Accede a tu cuenta</h1>

    <div class= "div-1">
        <!-- Formulario para registro -->
        <form method="post" action = dashboard.php>

        <!-- Campo para rellenar -->
            <input type="text" name = "user" placeholder="Tu nombre" required autofocus/>

        <br>
        <br>

        <!-- Boton para acceder -->
            <button type="submit" > Acceder </button>

        </form>
    </div>

</body>
</html>