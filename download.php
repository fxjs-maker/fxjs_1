<?php
session_start();
require "conexion.php";

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit("No autorizado");
}

$cod = $_GET['cod'] ?? '';

$recursos = [
    'cc1' => 'xml/PrimeCC.xml',
    'cc2' => 'xml/DARKCC.xml',
    // ... el resto igual
];

if (!isset($recursos[$cod])) {
    http_response_code(404);
    exit("Recurso no encontrado");
}

$archivo = $recursos[$cod];
$ruta = __DIR__ . '/' . $archivo;

if (!file_exists($ruta)) {
    http_response_code(404);
    exit("Archivo no encontrado");
}

$usuario_id = $_SESSION['usuario_id'];
$filesize = filesize($ruta);

// ¡¡¡ESTO ES LO IMPORTANTE!!!
ignore_user_abort(true); // No matar el script si el usuario cierra la conexión

// Registrar descarga solo si se envió TODO el archivo
register_shutdown_function(function() use ($conn, $usuario_id, $cod, $filesize) {
    // Si la conexión se cerró normalmente = descarga completa
    if (connection_status() === CONNECTION_NORMAL) {
        $stmt = $conn->prepare("INSERT IGNORE INTO descargas (usuario_id, recurso_codigo) VALUES (?, ?)");
        $stmt->bind_param("is", $usuario_id, $cod);
        $stmt->execute();
    }
    // Si el usuario canceló → connection_status() != 0 → no se inserta
});

// Headers para forzar descarga
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . $filesize);

// Enviar archivo en chunks (mejor control que readfile())
$fh = fopen($ruta, 'rb');
if ($fh) {
    while (!feof($fh) && connection_status() === CONNECTION_NORMAL) {
        echo fread($fh, 8192); // 8KB chunks
        flush(); // Forzar envío inmediato
    }
    fclose($fh);
}
exit;