<?php
$conn = mysqli_connect("localhost", "root", "Cr1sab3l", "traductor_db");
if ($conn) {
    echo "¡CONECTADO! Usuario: " . mysqli_get_server_info($conn);
} else {
    echo "Error: " . mysqli_connect_error();
}
?>
