<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');

if (!esAdministrador()) {
    header('Location: index.php');
    exit;
}

$mensaje = '';
$tipo_mensaje = '';

// Obtener productos
try {
    $tieneFechaCreacion = false;
    try {
        $stmt = $conn->query("SHOW COLUMNS FROM productos LIKE 'fecha_creacion'");
        $tieneFechaCreacion = $stmt !== false && $stmt->fetch() !== false;
    } catch (PDOException $e) {
        $tieneFechaCreacion = false;
    }

    $ordenProductos = $tieneFechaCreacion ? 'fecha_creacion DESC' : 'id DESC';
    $stmt = $conn->query("SELECT * FROM productos ORDER BY {$ordenProductos}");
    $productos = $stmt->fetchAll();
    
    // Obtener categorías
    $tieneActivoCategorias = false;
    try {
        $stmt = $conn->query("SHOW COLUMNS FROM categorias LIKE 'activo'");
        $tieneActivoCategorias = $stmt !== false && $stmt->fetch() !== false;
    } catch (PDOException $e) {
        $tieneActivoCategorias = false;
    }

    $sqlCategorias = "SELECT * FROM categorias";
    if ($tieneActivoCategorias) {
        $sqlCategorias .= " WHERE activo = 1";
    }
    $sqlCategorias .= " ORDER BY nombre";

    $stmt = $conn->query($sqlCategorias);
    $categorias = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Error al obtener productos: " . $e->getMessage());
    $productos = [];
    $categorias = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Pick Digital Tech</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container { max-width: 1400px; margin: 40px auto; padding: 30px; }
        .admin-tabs { display: flex; gap: 10px; margin-bottom: 30px; border-bottom: 2px solid #e1e8ed; }
        .admin-tab { padding: 15px 25px; background: transparent; border: none; cursor: pointer; font-size: 16px; font-weight: 600; color: #666; border-bottom: 3px solid transparent; transition: all 0.3s; }
        .admin-tab.active { color: #6c9fd5; border-bottom-color: #6c9fd5; }
        .admin-tab:hover { color: #6c9fd5; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .product-card-admin { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .product-card-admin img { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px; }
        .btn-edit, .btn-delete, .btn-add { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; margin: 5px; }
        .btn-edit { background: #6c9fd5; color: white; }
        .btn-delete { background: #f44336; color: white; }
        .btn-add { background: #4caf50; color: white; }
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 30px; border-radius: 16px; width: 90%; max-width: 600px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white; padding: 25px; border-radius: 12px; text-align: center; }
        .stat-card h3 { margin: 0 0 10px 0; font-size: 32px; }
        .stat-card p { margin: 0; opacity: 0.9; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="panel_admin.php">Admin</a></li>
        </ul>
    </nav>

    <main class="admin-container">
        <h2 style="font-size: 36px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; margin-bottom: 40px; font-weight: 700;">
            Panel Administrador
        </h2>
        
        <?php
        // Obtener estadísticas
        try {
            $stmt = $conn->query("SELECT COUNT(*) as total FROM productos");
            $total_productos = $stmt->fetch()['total'];
            
            $stmt = $conn->query("SELECT SUM(stock) as total FROM productos");
            $total_stock = $stmt->fetch()['total'] ?? 0;
            
            $stmt = $conn->query("SELECT COUNT(*) as total FROM pedidos");
            $total_pedidos = $stmt->fetch()['total'];
        } catch(PDOException $e) {
            $total_productos = 0;
            $total_stock = 0;
            $total_pedidos = 0;
        }
        ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_productos; ?></h3>
                <p>Productos</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_stock; ?></h3>
                <p>Stock Total</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_pedidos; ?></h3>
                <p>Pedidos</p>
            </div>
        </div>
        
        <?php
        // Obtener pedidos
        try {
            $stmt = $conn->query("
                SELECT p.*, 
                       COUNT(d.id) as cantidad_productos,
                       GROUP_CONCAT(d.nombre_producto SEPARATOR ', ') as productos
                FROM pedidos p
                LEFT JOIN detalle_pedidos d ON p.id = d.pedido_id
                GROUP BY p.id
                ORDER BY p.fecha_pedido DESC
            ");
            $pedidos = $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Error al obtener pedidos: " . $e->getMessage());
            $pedidos = [];
        }
        
        // Obtener pedidos pendientes
        try {
            $stmt = $conn->query("SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'");
            $pedidos_pendientes = $stmt->fetch()['total'];
        } catch(PDOException $e) {
            $pedidos_pendientes = 0;
        }
        ?>
        
        <div class="admin-tabs">
            <button class="admin-tab active" onclick="showTab('pedidos')">Pedidos <?php if ($pedidos_pendientes > 0): ?><span style="background: #f44336; color: white; border-radius: 50%; padding: 2px 8px; font-size: 12px; margin-left: 5px;"><?php echo $pedidos_pendientes; ?></span><?php endif; ?></button>
            <button class="admin-tab" onclick="showTab('productos')">Gestión de Productos</button>
            <button class="admin-tab" onclick="showTab('inventario')">Inventario</button>
            <button class="admin-tab" onclick="showTab('nuevo')">Agregar Producto</button>
        </div>
        
        <!-- Tab: Pedidos -->
        <div id="tab-pedidos" class="tab-content active">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white;">
                            <th style="padding: 15px; text-align: left;">N° Factura</th>
                            <th style="padding: 15px; text-align: left;">Cliente</th>
                            <th style="padding: 15px; text-align: left;">Fecha</th>
                            <th style="padding: 15px; text-align: center;">Total</th>
                            <th style="padding: 15px; text-align: center;">Estado</th>
                            <th style="padding: 15px; text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pedidos)): ?>
                            <tr>
                                <td colspan="6" style="padding: 40px; text-align: center; color: #999;">
                                    No hay pedidos registrados
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 15px;">
                                        <strong><?php echo htmlspecialchars($pedido['numero_factura']); ?></strong>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div><?php echo htmlspecialchars($pedido['nombre_cliente']); ?></div>
                                        <small style="color: #999;"><?php echo htmlspecialchars($pedido['email_cliente']); ?></small>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?>
                                    </td>
                                    <td style="padding: 15px; text-align: center; font-weight: bold; color: #6c9fd5;">
                                        $<?php echo number_format($pedido['total'], 0, ',', '.'); ?>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <select id="estado_<?php echo $pedido['id']; ?>" 
                                                onchange="actualizarEstado(<?php echo $pedido['id']; ?>, this.value)"
                                                style="padding: 5px 10px; border-radius: 4px; border: 1px solid #ddd;">
                                            <option value="pendiente" <?php echo $pedido['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                            <option value="procesando" <?php echo $pedido['estado'] == 'procesando' ? 'selected' : ''; ?>>Procesando</option>
                                            <option value="enviado" <?php echo $pedido['estado'] == 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                                            <option value="entregado" <?php echo $pedido['estado'] == 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                                            <option value="cancelado" <?php echo $pedido['estado'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                        </select>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <button class="btn-edit" onclick="verDetallePedido(<?php echo $pedido['id']; ?>)">Ver Detalle</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        
        <!-- Tab: Gestión de Productos -->
        <div id="tab-productos" class="tab-content">
            <div class="product-grid">
                <?php foreach ($productos as $producto): ?>
                    <div class="product-card-admin">
                        <img src="<?php echo htmlspecialchars($producto['imagen'] ?? '../imagenes/default.jpg'); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'%3E%3Crect fill=\'%23ddd\' width=\'300\' height=\'200\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3ESin imagen%3C/text%3E%3C/svg%3E';">
                        <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                        <p><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 0, ',', '.'); ?></p>
                        <p><strong>Stock:</strong> <?php echo $producto['stock']; ?></p>
                        <p><strong>Categoría:</strong> <?php echo htmlspecialchars($producto['categoria'] ?? 'N/A'); ?></p>
                        <p><strong>Sección:</strong> <?php echo htmlspecialchars($producto['seccion'] ?? 'Novedades'); ?></p>
                        <button class="btn-edit" onclick="editarProducto(<?php echo $producto['id']; ?>)">Editar</button>
                        <button class="btn-delete" onclick="eliminarProducto(<?php echo $producto['id']; ?>)">Eliminar</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Tab: Inventario -->
        <div id="tab-inventario" class="tab-content">
            <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <thead>
                    <tr style="background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white;">
                        <th style="padding: 15px; text-align: left;">Producto</th>
                        <th style="padding: 15px; text-align: left;">Categoría</th>
                        <th style="padding: 15px; text-align: center;">Stock Actual</th>
                        <th style="padding: 15px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px;"><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($producto['categoria'] ?? 'N/A'); ?></td>
                            <td style="padding: 15px; text-align: center;">
                                <input type="number" id="stock_<?php echo $producto['id']; ?>" value="<?php echo $producto['stock']; ?>" 
                                       style="width: 80px; padding: 5px; border: 1px solid #ddd; border-radius: 4px; text-align: center;">
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <button class="btn-edit" onclick="actualizarStock(<?php echo $producto['id']; ?>)">Actualizar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Tab: Agregar Producto -->
        <div id="tab-nuevo" class="tab-content">
            <form id="formNuevoProducto" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div class="input-group">
                    <label>Nombre del Producto *</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="input-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label>Precio *</label>
                        <input type="number" name="precio" step="0.01" required>
                    </div>
                    <div class="input-group">
                        <label>Stock *</label>
                        <input type="number" name="stock" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label>Categoría *</label>
                        <select name="categoria" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['nombre']); ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Sección *</label>
                        <select name="seccion" required>
                            <option value="Novedades">Novedades</option>
                            <option value="Ofertas">Ofertas</option>
                            <option value="Destacados">Destacados</option>
                            <option value="Tecnología">Tecnología</option>
                            <option value="Juguetes">Juguetes</option>
                            <option value="Belleza">Belleza</option>
                        </select>
                    </div>
                </div>
                <div class="input-group">
                    <label>Imagen (URL o ruta)</label>
                    <input type="text" name="imagen" placeholder="../imagenes/producto.jpg">
                </div>
                <button type="submit" class="btn-add" style="width: 100%; padding: 15px; margin-top: 20px;">
                    Agregar Producto
                </button>
            </form>
        </div>
    </main>

    <script>
    function showTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.admin-tab').forEach(tab => tab.classList.remove('active'));
        document.getElementById('tab-' + tabName).classList.add('active');
        event.target.classList.add('active');
    }
    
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
                location.reload();
            } else {
                alert('Error al actualizar el estado');
                location.reload();
            }
        });
    }
    
    function verDetallePedido(pedidoId) {
        window.location.href = 'detalle_pedido.php?id=' + pedidoId;
    }
    
    function actualizarStock(productoId) {
        const stock = document.getElementById('stock_' + productoId).value;
        fetch('actualizar_stock.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: productoId, stock: stock})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Stock actualizado correctamente');
                location.reload();
            } else {
                alert('Error al actualizar stock');
            }
        });
    }
    
    function editarProducto(id) {
        window.location.href = 'editar_producto.php?id=' + id;
    }
    
    function eliminarProducto(id) {
        if (confirm('¿Estás seguro de eliminar este producto?')) {
            fetch('eliminar_producto.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: id})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Producto eliminado');
                    location.reload();
                }
            });
        }
    }
    
    document.getElementById('formNuevoProducto').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('agregar_producto.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Producto agregado correctamente');
                this.reset();
                showTab('productos');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    });
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
