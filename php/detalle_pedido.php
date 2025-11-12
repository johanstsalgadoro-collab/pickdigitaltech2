<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');

if (!esAdministrador()) {
    header('Location: /pickdigitaltech2/php/index.php');
    exit;
}

$pedido_id = $_GET['id'] ?? null;

if (!$pedido_id) {
    header('Location: panel_admin.php');
    exit;
}

try {
    // Obtener pedido
    $stmt = $conn->prepare("SELECT * FROM pedidos WHERE id = ?");
    $stmt->execute([$pedido_id]);
    $pedido = $stmt->fetch();
    
    if (!$pedido) {
        header('Location: panel_admin.php');
        exit;
    }
    
    // Obtener detalles del pedido
    $stmt = $conn->prepare("SELECT * FROM detalle_pedidos WHERE pedido_id = ?");
    $stmt->execute([$pedido_id]);
    $detalles = $stmt->fetchAll();
    
} catch(PDOException $e) {
    error_log("Error al obtener pedido: " . $e->getMessage());
    header('Location: panel_admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Pedido - Pick Digital Tech</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .detail-container { max-width: 900px; margin: 40px auto; padding: 30px; }
        .detail-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .detail-section { margin-bottom: 25px; }
        .detail-section h3 { color: #6c9fd5; border-bottom: 2px solid #6c9fd5; padding-bottom: 10px; margin-bottom: 15px; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .detail-label { font-weight: 600; color: #666; }
        .detail-value { color: #333; }
        .products-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .products-table th { background: #6c9fd5; color: white; padding: 12px; text-align: left; }
        .products-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .btn-back { background: #6c9fd5; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
        </ul>
    </nav>

    <main class="detail-container">
        <div style="margin-bottom: 20px;">
            <a href="panel_admin.php" class="btn-back">← Volver al Panel</a>
        </div>
        
        <div class="detail-card">
            <div class="detail-section">
                <h3>Información del Pedido</h3>
                <div class="detail-row">
                    <span class="detail-label">Número de Factura:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['numero_factura']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Fecha:</span>
                    <span class="detail-value"><?php echo date('d/m/Y H:i:s', strtotime($pedido['fecha_pedido'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Estado:</span>
                    <span class="detail-value">
                        <select id="estado_pedido" onchange="actualizarEstado(<?php echo $pedido['id']; ?>, this.value)"
                                style="padding: 5px 10px; border-radius: 4px; border: 1px solid #ddd;">
                            <option value="pendiente" <?php echo $pedido['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="procesando" <?php echo $pedido['estado'] == 'procesando' ? 'selected' : ''; ?>>Procesando</option>
                            <option value="enviado" <?php echo $pedido['estado'] == 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                            <option value="entregado" <?php echo $pedido['estado'] == 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                            <option value="cancelado" <?php echo $pedido['estado'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </span>
                </div>
            </div>
            
            <div class="detail-section">
                <h3>Datos del Cliente</h3>
                <div class="detail-row">
                    <span class="detail-label">Nombre:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['nombre_cliente']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['email_cliente']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Teléfono:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['telefono_cliente']); ?></span>
                </div>
            </div>
            
            <div class="detail-section">
                <h3>Dirección de Entrega</h3>
                <div class="detail-row">
                    <span class="detail-label">Dirección:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['direccion']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Barrio:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['barrio']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Ciudad:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['ciudad']); ?></span>
                </div>
                <?php if ($pedido['descripcion_lugar']): ?>
                <div class="detail-row">
                    <span class="detail-label">Referencias:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($pedido['descripcion_lugar']); ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="detail-section">
                <h3>Productos del Pedido</h3>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($detalle['nombre_producto']); ?></td>
                                <td>$<?php echo number_format($detalle['precio_unitario'], 0, ',', '.'); ?></td>
                                <td><?php echo $detalle['cantidad']; ?></td>
                                <td>$<?php echo number_format($detalle['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: #f5f5f5; font-weight: bold;">
                            <td colspan="3" style="text-align: right; padding: 15px;">Total:</td>
                            <td style="padding: 15px; color: #6c9fd5; font-size: 18px;">
                                $<?php echo number_format($pedido['total'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="detail-section">
                <h3>Información de Pago</h3>
                <div class="detail-row">
                    <span class="detail-label">Método de Pago:</span>
                    <span class="detail-value"><?php echo htmlspecialchars(ucfirst($pedido['metodo_pago'])); ?></span>
                </div>
            </div>
        </div>
    </main>

    <script>
    function actualizarEstado(pedidoId, nuevoEstado) {
        fetch('actualizar_estado_pedido.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: pedidoId, estado: nuevoEstado})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Estado del pedido actualizado correctamente');
            } else {
                alert('Error al actualizar el estado');
                location.reload();
            }
        });
    }
    </script>
</body>
</html>


