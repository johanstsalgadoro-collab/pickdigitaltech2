<?php
/**
 * Actualiza el estado de un pedido
 */
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';

if (!esAdministrador()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['id']) || empty($data['estado'])) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos']);
        exit;
    }
    
    $estados_validos = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];
    if (!in_array($data['estado'], $estados_validos)) {
        echo json_encode(['success' => false, 'message' => 'Estado no válido']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->execute([$data['estado'], $data['id']]);
    
    echo json_encode(['success' => true, 'message' => 'Estado actualizado correctamente']);
    
} catch(PDOException $e) {
    error_log("Error al actualizar estado del pedido: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al actualizar el estado']);
}

?>







