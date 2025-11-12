<?php // Etiqueta de apertura de PHP
/**
 * ============================================
 * ARCHIVO: buscar.php
 * DESCRIPCIÓN: Página de resultados de búsqueda
 * FUNCIONALIDAD: Busca productos en la base de datos por nombre o descripción
 * ============================================
 */

// ============================================
// INICIAR SESIÓN Y CONEXIÓN
// ============================================
// Iniciar sesión solo si no está iniciada (para evitar errores)
if (session_status() === PHP_SESSION_NONE) { // Verificar si la sesión no está iniciada
    session_start(); // Iniciar la sesión PHP
}
require_once __DIR__ . '/conexion.php'; // Incluir archivo de conexión a la base de datos
require_once __DIR__ . '/verificar_sesion.php'; // Incluir archivo para verificar sesión
header('Content-Type: text/html; charset=UTF-8');

// ============================================
// CONFIGURACIÓN DE RUTAS
// ============================================
// Detectar ruta de imágenes según ubicación del archivo
$ruta_imagenes = '../imagenes/'; // Ruta relativa a la carpeta de imágenes (desde php/)

// ============================================
// OBTENER TÉRMINO DE BÚSQUEDA
// ============================================
$termino = isset($_GET['q']) ? trim($_GET['q']) : ''; // Obtener término de búsqueda desde GET y eliminar espacios
$productos = []; // Array para almacenar los productos encontrados
$mensaje = ''; // Variable para almacenar mensajes al usuario

// ============================================
// REALIZAR BÚSQUEDA
// ============================================
if (!empty($termino)) { // Si hay un término de búsqueda
    try { // Intentar realizar la búsqueda
        // Buscar productos por nombre o descripción
        $termino_busqueda = '%' . $termino . '%'; // Agregar comodines % para búsqueda parcial (LIKE)
        
        // Primero intentar con la condición activo
        // Preparar consulta SQL con prepared statement (previene inyección SQL)
        // Seleccionar columnas necesarias desde la tabla productos
        // Buscar en nombre o descripción (LIKE para búsqueda parcial)
        // Solo productos activos o sin valor en activo, ordenar por nombre ascendente
        $stmt = $conn->prepare("
            SELECT id, nombre, descripcion, precio, imagen, categoria, seccion, stock 
            FROM productos 
            WHERE (nombre LIKE ? OR descripcion LIKE ?) 
            AND (activo = 1 OR activo IS NULL)
            ORDER BY nombre ASC
        ");
        $stmt->execute([$termino_busqueda, $termino_busqueda]); // Ejecutar consulta con los parámetros
        $productos = $stmt->fetchAll(); // Obtener todos los resultados como array asociativo
        
        // Si no hay resultados, buscar sin la condición activo (por si la columna no existe o tiene valores NULL)
        if (empty($productos)) { // Si no se encontraron productos
            // Preparar nueva consulta sin condición activo
            // Seleccionar columnas desde la tabla productos, buscar en nombre o descripción, ordenar por nombre ascendente
            $stmt = $conn->prepare("
                SELECT id, nombre, descripcion, precio, imagen, categoria, seccion, stock 
                FROM productos 
                WHERE (nombre LIKE ? OR descripcion LIKE ?) 
                ORDER BY nombre ASC
            ");
            $stmt->execute([$termino_busqueda, $termino_busqueda]); // Ejecutar consulta
            $productos = $stmt->fetchAll(); // Obtener todos los resultados
        }
        
        // Verificar si se encontraron productos
        if (empty($productos)) { // Si aún no hay productos
            $mensaje = 'No se encontraron productos que coincidan con tu búsqueda: "' . htmlspecialchars($termino) . '".'; // Mensaje de no resultados
        }
    } catch(PDOException $e) { // Capturar excepciones de PDO
        error_log("Error al buscar productos: " . $e->getMessage()); // Registrar error en el log del servidor
        // Mostrar mensaje de error más amigable
        $mensaje = 'Error al realizar la búsqueda. Por favor verifica que la base de datos esté configurada correctamente.'; // Mensaje genérico al usuario
        // En desarrollo, puedes descomentar la siguiente línea para ver el error completo:
        // $mensaje = 'Error: ' . $e->getMessage(); // Mostrar error completo (solo para desarrollo)
    }
} else { // Si no hay término de búsqueda
    $mensaje = 'Por favor ingresa un término de búsqueda.'; // Mensaje solicitando término de búsqueda
}
?>
<!DOCTYPE html> <!-- Declaración del tipo de documento HTML5 -->
<html lang="es"> <!-- Etiqueta raíz del documento HTML, idioma español -->
<head> <!-- Sección de metadatos y enlaces del documento -->
    <meta charset="UTF-8"> <!-- Codificación de caracteres UTF-8 para soportar caracteres especiales -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Configuración responsive para dispositivos móviles -->
    <title>Resultados de Búsqueda<?php echo !empty($termino) ? ' - ' . htmlspecialchars($termino) : ''; ?> - Pick Digital Tech</title> <!-- Título dinámico que incluye el término de búsqueda -->
    <link rel="stylesheet" href="../css/style.css"> <!-- Enlace al archivo CSS de estilos (ruta relativa desde php/) -->
</head>
<body> <!-- Inicio del cuerpo visible de la página -->
    <?php include 'header.php'; ?> <!-- Incluir el archivo header.php que contiene el encabezado dinámico -->

    <!-- Barra de navegación -->
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
        </ul>
    </nav>

    <!-- Contenido principal -->
    <main style="max-width: 1200px; margin: 40px auto; padding: 20px;">
        <div style="margin-bottom: 30px;">
            <h2 style="color: #6c9fd5; font-size: 28px; margin-bottom: 10px;">
                <?php if (!empty($termino)): ?>
                    Resultados de búsqueda para: "<strong><?php echo htmlspecialchars($termino); ?></strong>"
                <?php else: ?>
                    Buscar Productos
                <?php endif; ?>
            </h2>
            <p style="color: #666; margin-bottom: 20px;">
                <?php if (!empty($productos)): ?>
                    Se encontraron <?php echo count($productos); ?> producto(s)
                <?php endif; ?>
            </p>
            
            <!-- Barra de búsqueda -->
            <form method="GET" action="buscar.php" style="display: flex; gap: 10px; max-width: 600px; margin-bottom: 30px;">
                <input type="text" 
                       name="q" 
                       value="<?php echo htmlspecialchars($termino); ?>" 
                       placeholder="Buscar productos..." 
                       style="flex: 1; padding: 12px 20px; border: 2px solid #ddd; border-radius: 25px; font-size: 16px;"
                       required>
                <button type="submit" 
                        style="padding: 12px 30px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white; border: none; border-radius: 25px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.05)'"
                        onmouseout="this.style.transform='scale(1)'">
                    Buscar
                </button>
            </form>
        </div>

        <?php if (!empty($mensaje) && empty($productos)): ?>
            <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 12px; padding: 30px; text-align: center; margin: 40px 0;">
                <p style="color: #856404; font-size: 18px; margin: 0;">
                    <?php echo htmlspecialchars($mensaje); ?>
                </p>
                <?php if (strpos($mensaje, 'Error') !== false): ?>
                    <p style="color: #856404; font-size: 14px; margin-top: 10px;">
                        Verifica que la base de datos esté configurada correctamente y que exista la tabla 'productos'.
                    </p>
                <?php endif; ?>
                <a href="productos.php" 
                   style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #6c9fd5; color: white; text-decoration: none; border-radius: 25px; font-weight: 600;">
                    Ver Todos los Productos
                </a>
            </div>
        <?php endif; ?>

        <?php if (!empty($productos)): ?>
            <div class="products-section" style="margin-top: 30px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
                    <?php foreach ($productos as $producto): ?>
                        <div class="product-card">
                            <?php 
                            $imagen_producto = $producto['imagen'] ?? 'default.jpg';
                            // Si la imagen no tiene ruta completa, agregar ruta relativa
                            if (strpos($imagen_producto, 'imagenes/') === false && strpos($imagen_producto, '../') === false && strpos($imagen_producto, 'http') === false) {
                                $imagen_producto = $ruta_imagenes . $imagen_producto;
                            } elseif (strpos($imagen_producto, 'imagenes/') === 0) {
                                $imagen_producto = $ruta_imagenes . str_replace('imagenes/', '', $imagen_producto);
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($imagen_producto); ?>" 
                                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'%3E%3Crect fill=\'%23ddd\' width=\'300\' height=\'200\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3ESin imagen%3C/text%3E%3C/svg%3E';"
                                 style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 15px;">
                            <p style="font-size: 18px; font-weight: 600; color: #2c3e50; margin-bottom: 10px;">
                                <?php echo htmlspecialchars($producto['nombre']); ?>
                            </p>
                            <?php if (!empty($producto['descripcion'])): ?>
                                <p style="font-size: 14px; color: #666; margin-bottom: 10px; line-height: 1.5;">
                                    <?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)) . (strlen($producto['descripcion']) > 100 ? '...' : ''); ?>
                                </p>
                            <?php endif; ?>
                            <span style="font-size: 24px; font-weight: bold; color: #6c9fd5; display: block; margin-bottom: 15px;">
                                $<?php echo number_format($producto['precio'], 0, ',', '.'); ?>
                            </span>
                            <div class="product-buttons">
                                <?php 
                                $imagen_data = $producto['imagen'] ?? '';
                                if (!empty($imagen_data) && strpos($imagen_data, 'imagenes/') === false && strpos($imagen_data, '../') === false && strpos($imagen_data, 'http') === false) {
                                    $imagen_data = $ruta_imagenes . $imagen_data;
                                } elseif (strpos($imagen_data, 'imagenes/') === 0) {
                                    $imagen_data = $ruta_imagenes . str_replace('imagenes/', '', $imagen_data);
                                }
                                ?>
                                <button class="add-to-cart-btn" 
                                        data-product-id="<?php echo $producto['id']; ?>"
                                        data-product-name="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                        data-product-price="<?php echo $producto['precio']; ?>"
                                        data-product-image="<?php echo htmlspecialchars($imagen_data); ?>"
                                        data-product-description="<?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?>">
                                    Agregar
                                </button>
                                <button class="details-btn"
                                        data-product-id="<?php echo $producto['id']; ?>"
                                        data-product-name="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                        data-product-price="<?php echo $producto['precio']; ?>"
                                        data-product-description="<?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?>"
                                        data-product-image="<?php echo htmlspecialchars($imagen_data); ?>">
                                    Detalles
                                </button>
                            </div>
                            <span class="product-counter" id="counter-<?php echo $producto['id']; ?>"></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($productos)): ?>
            <div style="margin-top: 40px; text-align: center;">
                <a href="productos.php" 
                   style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white; text-decoration: none; border-radius: 25px; font-weight: 600; transition: transform 0.2s;"
                   onmouseover="this.style.transform='scale(1.05)'"
                   onmouseout="this.style.transform='scale(1)'">
                    Ver Todos los Productos
                </a>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <section class="categories">
            <div class="category left">
                <div class="category-box">
                    <h3>Tecnología</h3>
                    <p>Conéctate al futuro con lo último en tecnología.</p>
                </div>
            </div>
            <div class="category right">
                <div class="category-box">
                    <h3>Juguetes</h3>
                    <p>Haz de cada juego una aventura.</p>
                </div>
            </div>
            <div class="category right">
                <div class="category-box">
                    <h3>Belleza</h3>
                    <p>Cuida tu imagen con nuestros productos.</p>
                </div>
            </div>
        </section>
        <section class="footer-info">
            <p>¡Envío gratis en todas tus compras!</p>
            <p>Paga como quieras. Recibe y paga en la puerta de tu casa.</p>
        </section>
        <section id="contacto" class="contact-section">
            <h3>Contacto</h3>
            <div class="contact-info">
                <p><strong>Instagram:</strong> <a href="https://www.instagram.com/tu_instagram" target="_blank">tu_instagram</a></p>
                <p><strong>Correo Electrónico:</strong> <a href="mailto:tu_correo@ejemplo.com">tu_correo@ejemplo.com</a></p>
                <p><strong>WhatsApp:</strong> <a href="https://wa.me/123456789" target="_blank">123 456 789</a></p>
            </div>
        </section>
        <section class="methods">
            <p>Métodos de pago:</p>
            <img src="../imagenes/visa.webp" alt="Visa">
            <img src="../imagenes/mastercard.webp" alt="MasterCard">
            <img src="../imagenes/paypal.png" alt="PayPal">
        </section>
    </footer>

    <script src="../js/script.js"></script>
    <script>
        // Inicializar contadores de productos al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            updateAllProductCounters();
        });
    </script>
</body>
</html>

