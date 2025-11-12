<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');

if (!esAdministrador()) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? 0;
$mensaje = '';

try {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        header('Location: panel_admin.php');
        exit;
    }

    $tieneActivo = false;
    try {
        $stmt = $conn->query("SHOW COLUMNS FROM categorias LIKE 'activo'");
        $tieneActivo = $stmt !== false && $stmt->fetch() !== false;
    } catch (PDOException $e) {
        $tieneActivo = false;
    }

    $sqlCategorias = "SELECT * FROM categorias";
    if ($tieneActivo) {
        $sqlCategorias .= " WHERE activo = 1";
    }
    $sqlCategorias .= " ORDER BY nombre";

    $stmt = $conn->query($sqlCategorias);
    $categorias = $stmt->fetchAll();
} catch(PDOException $e) {
    header('Location: panel_admin.php');
    exit;
}

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria'];
    $seccion = $_POST['seccion'];
    $imagen = $_POST['imagen'];
    
    try {
        $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria = ?, seccion = ?, imagen = ? WHERE id = ?");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria, $seccion, $imagen, $id]);
        $mensaje = 'Producto actualizado correctamente';
        header('Location: panel_admin.php?msg=actualizado');
        exit;
    } catch(PDOException $e) {
        $mensaje = 'Error al actualizar producto';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main style="max-width: 800px; margin: 40px auto; padding: 30px;">
        <h2>Editar Producto</h2>
        <a href="panel_admin.php" style="display: inline-block; margin-bottom: 20px; color: #6c9fd5; text-decoration: none;">← Volver al Panel</a>
        
        <form method="POST" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="input-group">
                <label>Nombre *</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>
            <div class="input-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="3"><?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?></textarea>
            </div>
            <div class="form-row">
                <div class="input-group">
                    <label>Precio *</label>
                    <input type="number" name="precio" step="0.01" value="<?php echo $producto['precio']; ?>" required>
                </div>
                <div class="input-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="input-group">
                    <label>Categoría *</label>
                    <select name="categoria" required>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['nombre']); ?>" <?php echo ($producto['categoria'] == $cat['nombre']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Sección *</label>
                    <select name="seccion" required>
                        <option value="Novedades" <?php echo ($producto['seccion'] == 'Novedades') ? 'selected' : ''; ?>>Novedades</option>
                        <option value="Ofertas" <?php echo ($producto['seccion'] == 'Ofertas') ? 'selected' : ''; ?>>Ofertas</option>
                        <option value="Destacados" <?php echo ($producto['seccion'] == 'Destacados') ? 'selected' : ''; ?>>Destacados</option>
                        <option value="Tecnología" <?php echo ($producto['seccion'] == 'Tecnología') ? 'selected' : ''; ?>>Tecnología</option>
                        <option value="Juguetes" <?php echo ($producto['seccion'] == 'Juguetes') ? 'selected' : ''; ?>>Juguetes</option>
                        <option value="Belleza" <?php echo ($producto['seccion'] == 'Belleza') ? 'selected' : ''; ?>>Belleza</option>
                    </select>
                </div>
            </div>
            <div class="input-group">
                <label>Imagen</label>
                <input type="text" name="imagen" value="<?php echo htmlspecialchars($producto['imagen'] ?? ''); ?>" placeholder="../imagenes/producto.jpg">
                <?php if ($producto['imagen']): ?>
                    <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="Vista previa" style="max-width: 200px; margin-top: 10px; border-radius: 8px;">
                <?php endif; ?>
            </div>
            <button type="submit" class="register-btn" style="margin-top: 20px;">Guardar Cambios</button>
        </form>
    </main>
</body>
</html>
