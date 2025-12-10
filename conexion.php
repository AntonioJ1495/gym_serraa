<?php
function conectar() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "gym_acrobatico";

    $conn = mysqli_connect($host, $user, $pass, $db);

    if (!$conn) {
        die("Error de conexión: " . mysqli_connect_error());
    } else {
        echo "Conexión establecida correctamente a la base de datos.";
    }

    return $conn;
}
?>