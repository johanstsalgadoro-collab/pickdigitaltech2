<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';

header('Content-Type: application/json');

if (!esAdministrador()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$precio = $_POST['precio'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$categoria = $_POST['categoria'] ?? '';
$seccion = $_POST['seccion'] ?? 'Novedades';
$imagen = $_POST['imagen'] ?? '';

if (empty($nombre) || empty($precio) || empty($categoria)) {
    echo json_encode(['success' => false, 'message' => 'Faltan campos requeridos']);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, categoria, seccion, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria, $seccion, $imagen]);
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
