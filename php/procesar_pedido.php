<?php
/**
 * Procesa y guarda un pedido en la base de datos
 */
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar que el usuario esté logueado
if (!estaLogueado()) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para realizar un pedido']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validar datos requeridos
    if (empty($data['nombre']) || empty($data['email']) || empty($data['telefono']) || 
        empty($data['direccion']) || empty($data['barrio']) || empty($data['ciudad']) || 
        empty($data['metodo_pago']) || empty($data['productos']) || empty($data['total'])) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos']);
        exit;
    }
    
    // Obtener usuario_id (ya verificado que está logueado)
    $usuario_id = $_SESSION['usuario_id'];
    
    // Generar número de factura único
    $numero_factura = 'FAC-' . date('Ymd') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
    
    // Verificar que el número de factura sea único
    $stmt = $conn->prepare("SELECT id FROM pedidos WHERE numero_factura = ?");
    $stmt->execute([$numero_factura]);
    while ($stmt->fetch()) {
        $numero_factura = 'FAC-' . date('Ymd') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $stmt->execute([$numero_factura]);
    }
    
    // Iniciar transacción
    $conn->beginTransaction();
    
    // Insertar pedido
    $stmt = $conn->prepare("
        INSERT INTO pedidos (
            usuario_id, numero_factura, nombre_cliente, email_cliente, telefono_cliente,
            direccion, barrio, ciudad, descripcion_lugar, metodo_pago, total, estado
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')
    ");
    
    $stmt->execute([
        $usuario_id,
        $numero_factura,
        $data['nombre'],
        $data['email'],
        $data['telefono'],
        $data['direccion'],
        $data['barrio'],
        $data['ciudad'],
        $data['descripcion'] ?? null,
        $data['metodo_pago'],
        $data['total']
    ]);
    
    $pedido_id = $conn->lastInsertId();
    
    // Insertar detalles del pedido
    $stmt_detalle = $conn->prepare("
        INSERT INTO detalle_pedidos (
            pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($data['productos'] as $producto) {
        $producto_id = null;
        
        // Intentar encontrar el producto por nombre
        if (!empty($producto['nombre'])) {
            $stmt_producto = $conn->prepare("SELECT id FROM productos WHERE nombre = ? LIMIT 1");
            $stmt_producto->execute([$producto['nombre']]);
            $producto_result = $stmt_producto->fetch();
            if ($producto_result) {
                $producto_id = $producto_result['id'];
            }
        }
        
        $stmt_detalle->execute([
            $pedido_id,
            $producto_id,
            $producto['nombre'],
            $producto['precio'],
            $producto['cantidad'],
            $producto['subtotal']
        ]);
    }
    
    // Confirmar transacción
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Pedido guardado correctamente',
        'pedido_id' => $pedido_id,
        'numero_factura' => $numero_factura
    ]);
    
} catch(PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log("Error al procesar pedido: " . $e->getMessage());
    error_log("Datos recibidos: " . print_r($data ?? [], true));
    echo json_encode(['success' => false, 'message' => 'Error al procesar el pedido: ' . $e->getMessage()]);
} catch(Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log("Error general al procesar pedido: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al procesar el pedido: ' . $e->getMessage()]);
}

?>

