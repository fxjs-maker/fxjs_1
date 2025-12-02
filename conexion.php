<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);  // Para errores estrictos
$servername = "localhost";
$nombre = "root";
$password = "";
$dbnombre = "fxjs_db";

$conn = new mysqli($servername, $nombre, $password, $dbnombre);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>