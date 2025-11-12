<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');

function escapar(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Normaliza la ruta de una imagen para que funcione correctamente desde /php
 */
function normalizarRutaImagen(?string $ruta): string {
    $baseImagenes = '../imagenes/';

    if (empty($ruta)) {
        return $baseImagenes . 'default.jpg';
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

    return $baseImagenes . $rutaLimpia;
}

/**
 * Determina si la tabla productos tiene la columna activo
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
        error_log("No se pudo verificar la columna activo en productos: " . $e->getMessage());
    }

    return $tieneColumna;
}

/**
 * Obtiene productos para una sección concreta, ignorando mayúsculas/minúsculas y espacios.
 */
function obtenerProductosPorSeccionCatalogo(PDO $conn, string $seccion, ?int $limite = null): array {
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

        $sql .= " ORDER BY nombre ASC";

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
        error_log("Error al obtener productos del catálogo para la sección {$seccion}: " . $e->getMessage());
    }

    return $productos;
}

$seccionesPrincipales = [
    [
        'nombre' => 'Tecnología',
        'id' => 'tecnologia',
    ],
    [
        'nombre' => 'Juguetes',
        'id' => 'juguetes',
    ],
    [
        'nombre' => 'Belleza',
        'id' => 'belleza',
    ],
];

$productosPorSeccion = [];
foreach ($seccionesPrincipales as $config) {
    $productosPorSeccion[$config['nombre']] = obtenerProductosPorSeccionCatalogo(
        $conn,
        $config['nombre']
    );
}

$hayProductos = array_reduce(
    $productosPorSeccion,
    fn (bool $carry, array $items) => $carry || !empty($items),
    false
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .products-grid {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }

        @media (min-width: 1200px) {
            .products-grid.grid-5 {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        .products-section .product-card {
            height: 100%;
        }
    </style>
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
        <?php if (!$hayProductos): ?>
            <div style="max-width: 900px; margin: 40px auto; padding: 25px; border-radius: 12px; border: 1px solid #ffeeba; background: #fff3cd; color: #856404; text-align: center;">
                <p style="font-size: 18px; margin-bottom: 8px;">No hay productos para mostrar en este momento.</p>
                <p style="font-size: 14px;">Puedes agregarlos desde el Panel Administrador.</p>
                <?php if (esAdministrador()): ?>
                    <a href="panel_admin.php" style="display: inline-block; margin-top: 15px; padding: 10px 22px; border-radius: 25px; background: #6c9fd5; color: #fff; font-weight: 600; text-decoration: none;">
                        Ir al Panel Administrador
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php foreach ($seccionesPrincipales as $config): ?>
            <?php $productos = $productosPorSeccion[$config['nombre']] ?? []; ?>
            <?php if (empty($productos)) { continue; } ?>

            <section class="products-section" id="<?php echo escapar($config['id']); ?>">
                <h2 class="section-title"><?php echo escapar($config['nombre']); ?></h2>

                <div class="products-grid grid-5">
                    <?php foreach ($productos as $producto): ?>
                        <?php
                            $imagen = normalizarRutaImagen($producto['imagen'] ?? '');
                            $descripcion = $producto['descripcion'] ?? '';
                        ?>
                        <div class="product-card">
                            <img
                                src="<?php echo escapar($imagen); ?>"
                                alt="<?php echo escapar($producto['nombre'] ?? 'Producto'); ?>"
                                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'%3E%3Crect fill=\'%23ddd\' width=\'300\' height=\'200\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3ESin imagen%3C/text%3E%3C/svg%3E';"
                            >
                            <p><?php echo escapar($producto['nombre'] ?? 'Producto'); ?></p>
                            <span>$<?php echo number_format((float) ($producto['precio'] ?? 0), 0, ',', '.'); ?></span>
                            <div class="product-buttons">
                                <button
                                    class="add-to-cart-btn"
                                    data-product-id="<?php echo (int) ($producto['id'] ?? 0); ?>"
                                    data-product-name="<?php echo escapar($producto['nombre'] ?? 'Producto'); ?>"
                                    data-product-price="<?php echo (float) ($producto['precio'] ?? 0); ?>"
                                    data-product-image="<?php echo escapar($imagen); ?>"
                                    data-product-description="<?php echo escapar($descripcion); ?>"
                                >
                                    Agregar
                                </button>
                                <button
                                    class="details-btn"
                                    data-product-id="<?php echo (int) ($producto['id'] ?? 0); ?>"
                                    data-product-name="<?php echo escapar($producto['nombre'] ?? 'Producto'); ?>"
                                    data-product-price="<?php echo (float) ($producto['precio'] ?? 0); ?>"
                                    data-product-image="<?php echo escapar($imagen); ?>"
                                    data-product-description="<?php echo escapar($descripcion); ?>"
                                >
                                    Detalles
                                </button>
                            </div>
                            <span class="product-counter" id="counter-<?php echo (int) ($producto['id'] ?? 0); ?>"></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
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
                    <p>cuida tu imagen con nuestros productos.</p>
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
        document.addEventListener('DOMContentLoaded', function() {
            updateAllProductCounters();
        });
    </script>
</body>
</html>

