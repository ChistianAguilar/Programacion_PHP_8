<?php
// Configuración DB (ajusta según tu setup)
$server = "localhost";
$usuario = "root";  // o tu usuario
$pass = "Cr1sab3l";        // tu contraseña
$db = "traductor_db";

$conn = mysqli_connect($server, $usuario, $pass, $db);
if (!$conn) {
    die("Error conexión: " . mysqli_connect_error());
}

$traduccion = "";
$palabra = "";

// Verificar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $palabra = strtolower(trim($_POST["palabra"]));
    
    // Consulta preparada (segura contra SQL injection)
    $stmt = $conn->prepare("SELECT ingles FROM traduccuiones WHERE LOWER(espanol) = ?");
    $stmt->bind_param("s", $palabra);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $traduccion = $row['ingles'];
    } else {
        $traduccion = "Palabra no encontrada";
    }
    $stmt->close();
}
mysqli_close($conn);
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
    <h2>Traductor básico con MariaDB</h2>

    <form method="POST">
        <label class= "elLavel" >Ingrese una palabra en español: </label><br><br>
        <input type="text" name="palabra" value="<?php echo htmlspecialchars($palabra); ?>" required> <br> <br>
        <button class = "boton1" type="submit">Traducir</button>
    </form>

    <br>

    <?php if ($traduccion != ""): ?>
        <h3>Traducción: <?php echo htmlspecialchars($traduccion); ?></h3>
    <?php endif; ?>
    
</body>
</html>
