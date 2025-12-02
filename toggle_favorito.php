<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

require "conexion.php";

$codigo = $_POST['codigo'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

if ($codigo === '') {
    echo json_encode(['success' => false]);
    exit;
}

// Ver si ya está en favoritos
$sql = "SELECT id FROM favoritos WHERE usuario_id = ? AND recurso_codigo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $usuario_id, $codigo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Quitar
    $sql = "DELETE FROM favoritos WHERE usuario_id = ? AND recurso_codigo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $codigo);
    $stmt->execute();
    echo json_encode(['success' => true, 'action' => 'removed']);
} else {
    // Añadir
    $sql = "INSERT INTO favoritos (usuario_id, recurso_codigo) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $codigo);
    $stmt->execute();
    echo json_encode(['success' => true, 'action' => 'added']);
}
?>