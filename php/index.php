<?php
require_once __DIR__ . '/conexion.php';
header('Content-Type: text/html; charset=UTF-8');
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');

function escapar(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Normaliza la ruta de las imágenes para que siempre apunten correctamente
 */
function normalizarRutaImagen(?string $ruta): string {
    $rutaImagenesBase = '../imagenes/';

    if (empty($ruta)) {
        return $rutaImagenesBase . 'default.jpg';
    }

    $rutaLimpia = trim($ruta);

    if (preg_match('/^https?:\/\//i', $rutaLimpia)) {
        return $rutaLimpia;
    }

    if (strpos($rutaLimpia, '../') === 0) {
        $rutaLimpia = substr($rutaLimpia, 3);
    }

    if (strpos($rutaLimpia, './') === 0) {
        $rutaLimpia = substr($rutaLimpia, 2);
    }

    if (strpos($rutaLimpia, 'imagenes/') === 0) {
        $rutaLimpia = substr($rutaLimpia, strlen('imagenes/'));
    }

    return $rutaImagenesBase . $rutaLimpia;
}

/**
 * Verifica si la tabla productos tiene la columna "activo"
 */
function productosTieneColumnaActivo(PDO $conn): bool {
    static $tieneColumna = null;

    if ($tieneColumna !== null) {
        return $tieneColumna;
    }

    try {
        $stmt = $conn->query("SHOW COLUMNS FROM productos LIKE 'activo'");
        $tieneColumna = $stmt !== false && $stmt->fetch() !== false;
    } catch (PDOException $e) {
        $tieneColumna = false;
    }

    return $tieneColumna;
}

/**
 * Obtiene productos para una sección específica con un límite determinado
 */
function obtenerProductosPorSeccion(PDO $conn, string $seccion, ?int $limite = null): array {
    $productos = [];

    try {
        $tieneActivo = productosTieneColumnaActivo($conn);
        $seccionFiltro = '%' . strtoupper(trim($seccion)) . '%';

        $sql = "
            SELECT id, nombre, descripcion, precio, imagen, seccion 
            FROM productos 
            WHERE UPPER(TRIM(seccion)) LIKE :seccion
        ";

        if ($tieneActivo) {
            $sql .= " AND (activo = 1 OR activo IS NULL)";
        }

        $sql .= " ORDER BY id DESC";

        if ($limite !== null) {
            $sql .= " LIMIT :limite";
        }

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':seccion', $seccionFiltro, PDO::PARAM_STR);

        if ($limite !== null) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        }

        $stmt->execute();
        $productos = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error al obtener productos para la sección {$seccion}: " . $e->getMessage());
    }

    return $productos;
}

$seccionesConfiguradas = [
    'novedades' => 'Novedades',
    'ofertas' => 'Ofertas',
    'destacados' => 'Destacados',
];

$fallbackSecciones = [
    'novedades' => [
        [
            'id' => 1001,
            'nombre' => 'Rizadora Ondas De Sirena WAER',
            'descripcion' => 'Rizadora profesional para crear ondas de sirena perfectas. Incluye diferentes accesorios y temperatura ajustable.',
            'precio' => 55000,
            'imagen' => '../imagenes/risador ondas de sirena.jpg',
        ],
        [
            'id' => 1002,
            'nombre' => 'Irrigador Oral Portátil',
            'descripcion' => 'Irrigador dental portátil con tecnología de agua a presión. Ideal para una limpieza dental completa y saludable.',
            'precio' => 45000,
            'imagen' => '../imagenes/irrigador bucal .jpg',
        ],
        [
            'id' => 1003,
            'nombre' => 'Combo Waer Aguacate 2 en 1',
            'descripcion' => 'Combo especial de productos de belleza con base de aguacate. Hidratación y cuidado intensivo.',
            'precio' => 95000,
            'imagen' => '../imagenes/combo war 2 en 1.jpg',
        ],
        [
            'id' => 1004,
            'nombre' => 'AirPods Max Inmantadas',
            'descripcion' => 'Audífonos inalámbricos de alta calidad con cancelación de ruido activa. Sonido premium y comodidad superior.',
            'precio' => 140000,
            'imagen' => '../imagenes/diademas inmantadas .jpg',
        ],
    ],
    'ofertas' => [
        [
            'id' => 2001,
            'nombre' => 'Hidrolavadora 6 Chorros Portátil',
            'descripcion' => 'Hidrolavadora potente y portátil con 6 chorros ajustables. Perfecta para limpieza profunda en exteriores.',
            'precio' => 110000,
            'imagen' => '../imagenes/product5.jpg',
        ],
        [
            'id' => 2002,
            'nombre' => 'Irrigador Oral Portátil',
            'descripcion' => 'Irrigador dental portátil con tecnología de agua a presión. Ideal para una limpieza dental completa y saludable.',
            'precio' => 45000,
            'imagen' => '../imagenes/irrigador bucal .jpg',
        ],
        [
            'id' => 2003,
            'nombre' => 'Watch Onn Original Streaming',
            'descripcion' => 'Reloj inteligente con funciones de streaming y conectividad avanzada.',
            'precio' => 150000,
            'imagen' => '../imagenes/product7.jpg',
        ],
        [
            'id' => 2004,
            'nombre' => 'AirPods Serie 4 Alta Calidad',
            'descripcion' => 'Audífonos inalámbricos de última generación con excelente calidad de sonido y batería de larga duración.',
            'precio' => 99900,
            'imagen' => '../imagenes/air pods serie 4 alta .jpg',
        ],
    ],
    'destacados' => [
        [
            'id' => 3001,
            'nombre' => 'Hidrolavadora 6 Chorros Portátil',
            'descripcion' => 'Hidrolavadora potente y portátil con 6 chorros ajustables. Perfecta para limpieza profunda en exteriores.',
            'precio' => 110000,
            'imagen' => '../imagenes/product9.jpg',
        ],
        [
            'id' => 3002,
            'nombre' => 'AirPods Max Inmantadas',
            'descripcion' => 'Audífonos inalámbricos de alta calidad con cancelación de ruido activa. Sonido premium y comodidad superior.',
            'precio' => 140000,
            'imagen' => '../imagenes/diademas inmantadas .jpg',
        ],
        [
            'id' => 3003,
            'nombre' => 'Rizadora Ondas De Sirena WAER',
            'descripcion' => 'Rizadora profesional para crear ondas de sirena perfectas. Incluye diferentes accesorios y temperatura ajustable.',
            'precio' => 55000,
            'imagen' => '../imagenes/risador ondas de sirena.jpg',
        ],
        [
            'id' => 3004,
            'nombre' => 'Combo Waer Aguacate 2 en 1',
            'descripcion' => 'Combo especial de productos de belleza con base de aguacate. Hidratación y cuidado intensivo.',
            'precio' => 95000,
            'imagen' => '../imagenes/combo war 2 en 1.jpg',
        ],
    ],
];

$productosPorSeccion = [];
$errorCargaProductos = '';

try {
    foreach ($seccionesConfiguradas as $clave => $nombre) {
        $productosPorSeccion[$clave] = obtenerProductosPorSeccion($conn, $nombre);

        if (empty($productosPorSeccion[$clave]) && isset($fallbackSecciones[$clave])) {
            $productosPorSeccion[$clave] = $fallbackSecciones[$clave];
        }
    }
} catch (Exception $e) {
    $errorCargaProductos = 'No fue posible cargar los productos desde la base de datos. Verifica la conexión.';
    error_log("Error general al cargar productos en inicio: " . $e->getMessage());
    foreach ($seccionesConfiguradas as $clave => $_) {
        if (isset($fallbackSecciones[$clave])) {
            $productosPorSeccion[$clave] = $fallbackSecciones[$clave];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pick Digital Tech - Inicio</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

    <main>
        <?php if (!empty($errorCargaProductos)): ?>
            <div style="max-width: 900px; margin: 40px auto; padding: 20px; background: #fff3cd; border-radius: 12px; border: 1px solid #ffeeba; color: #856404; text-align: center;">
                <?php echo escapar($errorCargaProductos); ?>
            </div>
        <?php endif; ?>

        <?php foreach ($seccionesConfiguradas as $clave => $tituloSeccion): ?>
            <section class="products-section" id="<?php echo escapar($clave); ?>">
                <h2 class="section-title"><?php echo escapar($tituloSeccion); ?></h2>

                <?php if (!empty($productosPorSeccion[$clave])): ?>
                    <?php foreach ($productosPorSeccion[$clave] as $producto): ?>
                        <?php
                            $imagenProducto = normalizarRutaImagen($producto['imagen'] ?? '');
                            $descripcion = $producto['descripcion'] ?? '';
                        ?>
                        <div class="product-card">
                            <img
                                src="<?php echo escapar($imagenProducto); ?>"
                                alt="<?php echo escapar($producto['nombre'] ?? 'Producto'); ?>"
                                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'%3E%3Crect fill=\'%23ddd\' width=\'300\' height=\'200\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3ESin imagen%3C/text%3E%3C/svg%3E';"
                            >
                            <p><?php echo escapar($producto['nombre']); ?></p>
                            <span>$<?php echo number_format((float) ($producto['precio'] ?? 0), 0, ',', '.'); ?></span>
                            <div class="product-buttons">
                                <button
                                    class="add-to-cart-btn"
                                    data-product-id="<?php echo (int) $producto['id']; ?>"
                                    data-product-name="<?php echo escapar($producto['nombre']); ?>"
                                    data-product-price="<?php echo (float) $producto['precio']; ?>"
                                    data-product-image="<?php echo escapar($imagenProducto); ?>"
                                    data-product-description="<?php echo escapar($descripcion); ?>"
                                >
                                    Agregar
                                </button>
                                <button
                                    class="details-btn"
                                    data-product-id="<?php echo (int) $producto['id']; ?>"
                                    data-product-name="<?php echo escapar($producto['nombre']); ?>"
                                    data-product-price="<?php echo (float) $producto['precio']; ?>"
                                    data-product-image="<?php echo escapar($imagenProducto); ?>"
                                    data-product-description="<?php echo escapar($descripcion); ?>"
                                >
                                    Detalles
                                </button>
                            </div>
                            <span class="product-counter" id="counter-<?php echo (int) $producto['id']; ?>"></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="background: #f8f9fa; border-radius: 12px; padding: 30px; text-align: center; color: #6c757d;">
                        <p>No hay productos disponibles en esta sección por el momento.</p>
                        <?php if (esAdministrador()): ?>
                            <a href="panel_admin.php" style="color: #6c9fd5; font-weight: 600;">Ir al panel para agregar productos</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </main>

    <footer>
        <!-- Sección: Categorías de productos -->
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
                    <p>cuida tu imagen con nuestros productos.</p>
                </div>
            </div>
        </section>

        <!-- Información general del footer -->
        <section class="footer-info">
            <p>¡Envío gratis en todas tus compras!</p>
            <p>Paga como quieras. Recibe y paga en la puerta de tu casa.</p>
        </section>

        <!-- Sección: Información de contacto -->
        <section id="contacto" class="contact-section">
            <h3>Contacto</h3>
            <div class="contact-info">
                <p><strong>Instagram:</strong> <a href="https://www.instagram.com/tu_instagram" target="_blank">tu_instagram</a></p>
                <p><strong>Correo Electrónico:</strong> <a href="mailto:tu_correo@ejemplo.com">tu_correo@ejemplo.com</a></p>
                <p><strong>WhatsApp:</strong> <a href="https://wa.me/123456789" target="_blank">123 456 789</a></p>
            </div>
        </section>

        <!-- Sección: Métodos de pago aceptados -->
        <section class="methods">
            <p>Métodos de pago:</p>
            <img src="../imagenes/visa.webp" alt="Visa">
            <img src="../imagenes/mastercard.webp" alt="MasterCard">
            <img src="../imagenes/paypal.png" alt="PayPal">
        </section>
    </footer>

    <!-- ============================================
         SCRIPTS JAVASCRIPT
         ============================================ -->
    <!-- Script principal: Maneja carrito, productos, modal, etc. -->
    <script src="../js/script.js"></script>
    
    <!-- Script de inicialización: Verifica que los botones estén cargados -->
    <script>
        window.addEventListener('load', function() {
            console.log('Página cargada completamente');
            console.log('Botones agregar:', document.querySelectorAll('.add-to-cart-btn').length);
            console.log('Botones detalles:', document.querySelectorAll('.details-btn').length);
        });
    </script>
</body>
</html>

