<?php

    // Diccionario básico 
    $diccionario = [

        "hola" => "hello",
        "gracias" => "thank you",
        "perro" => "dog",
        "casa" => "house",
        "comida" => "food",

    ];

    // dos variables sueltas vacias
    $traduccion = "";
    $palabra = "";

    // Verificar si se envió el formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $palabra = strtolower(trim($_POST["palabra"]));

        if (array_key_exists($palabra, $diccionario)) {
            $traduccion = $diccionario[$palabra];

        }else {
            $traduccion = "Palabra no encontrada";

        }
    }

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traductor Español - Inglés</title>
    <link rel="stylesheet" href="styles_login.css">
</head>
<body>
    
    <h2> Traductor básico </h2>

    <form method="POST">
        <label> Ingrese una palabra en español: </label> <br> <br>
        <input type="text" name="palabra" value ="<?php echo htmlspecialchars($palabra); ?>" required>
        <button type= "submit" > Traductor </button>
    </form>

    <br>

    <?php if ($traduccion != ""): ?>

        <h3>Traducción: <?php echo htmlspecialchars($traduccion); ?> </h3>

    <?php endif; ?>

</body>
</html>