<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';

header('Content-Type: application/json');

if (!esAdministrador()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;
$stock = $data['stock'] ?? 0;

try {
    $stmt = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
    $stmt->execute([$stock, $id]);
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
