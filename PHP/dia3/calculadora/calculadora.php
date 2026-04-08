<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculadora</title>
    <link rel="stylesheet" href="calculadora.css">

</head>

<body>

    <?php
    // Procesar el formulario cuando se envía
    $resultado = null; // Variable para almacenar el resultado
    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['n1'])) {
        $n1 = (float) $_GET['n1']; // Convertir a número
        $n2 = (float) $_GET['n2'];
        $op = $_GET['op'];

        /* Calcular según la operación seleccionada
           s = sumar, r = restar, m = multiplicar, d = dividir */
        if ($op == 's') {
            $resultado = $n1 + $n2;
        } elseif ($op == 'r') {
            $resultado = $n1 - $n2;
        } elseif ($op == 'm') {
            $resultado = $n1 * $n2;
        } elseif ($op == 'd' && $n2 != 0) {
            $resultado = $n1 / $n2;
        } else {
            $resultado = "Error: operación no válida o división por cero";
        }
    }
    ?>

    <h1>calculadora casio</h1>

    <form method="get">

        <input type="text" name="n1" placeholder="Número 1" value="<?php echo isset($_GET['n1']) ? $_GET['n1'] : ''; ?>" required>
        <input type="text" name="n2" placeholder="Número 2" value="<?php echo isset($_GET['n2']) ? $_GET['n2'] : ''; ?>" required>
        
        
        <select name="op">
            <option value="s" <?php echo (isset($_GET['op']) && $_GET['op'] == 's') ? 'selected' : ''; ?>>Sumar</option>
            <option value="r" <?php echo (isset($_GET['op']) && $_GET['op'] == 'r') ? 'selected' : ''; ?>>Restar</option>
            <option value="m" <?php echo (isset($_GET['op']) && $_GET['op'] == 'm') ? 'selected' : ''; ?>>Multiplicar</option>
            <option value="d" <?php echo (isset($_GET['op']) && $_GET['op'] == 'd') ? 'selected' : ''; ?>>Dividir</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    // Mostrar el resultado si existe
    if ($resultado !== null) {
        echo "<p>Resultado: $resultado</p>";
    }
    ?>


</body>
</html>