<?php
include('conectar.php');
$conn = conectar();

// Verificar conexión
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Validar y obtener datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$edad = trim($_POST['edad'] ?? '');
$clave = trim($_POST['clave'] ?? '');



// Validaciones
if(empty($nombre) || empty($edad) || empty($clave)) {
    die("Error: Todos los campos son obligatorios.");
}

// Validar rangos
if($edad < 15 || $edad > 50) {
    die("Error: La edad debe estar entre 15 y 50 años.");
}

// Preparar consulta SQL con sentencias preparadas
$sql = "INSERT INTO tblpacientes (nombre, edad, clave) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if(!$stmt) {
    die("Error preparando la consulta: " . mysqli_error($conn));
}

// Vincular parámetros (s = string, i = integer)
mysqli_stmt_bind_param($stmt, "sii", $nombre, $edad, $clave);

// Ejecutar consulta
if(mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Paciente registrado con éxito!');
        window.location.href='inicio.html';
    </script>";
} else {
    $error = mysqli_error($conn);
    echo "<script>
        alert('Error al registrar alumno: ".addslashes($error)."');
    </script>";
}

// Cerrar conexiones
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>