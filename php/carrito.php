<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');
/**
 * ============================================
 * ARCHIVO: carrito.php
 * DESCRIPCIÓN: Página del carrito de compras
 * FUNCIONALIDAD: Muestra los productos agregados al carrito y permite gestionarlos
 * ============================================
 */

// ============================================
// VERIFICAR SESIÓN
// ============================================
$usuario = obtenerUsuario(); // Obtener información del usuario actual desde la sesión
$estaLogueado = estaLogueado(); // Verificar si hay un usuario logueado
?>
<!DOCTYPE html> <!-- Declaración del tipo de documento HTML5 -->
<html lang="es"> <!-- Etiqueta raíz del documento HTML, idioma español -->
<head> <!-- Sección de metadatos y enlaces del documento -->
    <meta charset="UTF-8"> <!-- Codificación de caracteres UTF-8 para soportar caracteres especiales -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Configuración responsive para dispositivos móviles -->
    <title>Carrito de Compras</title> <!-- Título que aparece en la pestaña del navegador -->
    <link rel="stylesheet" href="../css/style.css"> <!-- Enlace al archivo CSS de estilos (ruta relativa desde php/) -->
</head>
<body> <!-- Inicio del cuerpo visible de la página -->
    <?php include 'header.php'; ?> <!-- Incluir el archivo header.php que contiene el encabezado dinámico -->

    <!-- ============================================
         BARRA DE NAVEGACIÓN PRINCIPAL
         ============================================ -->
    <nav> <!-- Barra de navegación -->
        <ul> <!-- Lista de navegación -->
            <li><a href="index.php">Inicio</a></li> <!-- Enlace a la página de inicio -->
            <li><a href="productos.php">Productos</a></li> <!-- Enlace a la página de productos -->
            <li><a href="carrito.php">Carrito</a></li> <!-- Enlace a la página del carrito -->
        </ul>
    </nav>

    <!-- ============================================
         CONTENIDO DEL CARRITO
         ============================================ -->
    <main> <!-- Contenedor principal del contenido -->
        <h2>Carrito de Compras</h2> <!-- Título de la página -->
        <div id="cart-items"> <!-- Contenedor donde se mostrarán los productos del carrito (se llena con JavaScript) -->
            <!-- Los productos del carrito se cargarán aquí mediante JavaScript -->
        </div>
        
        <div class="cart-summary"> <!-- Resumen del carrito (total y botón de pago) -->
            <div class="cart-total"> <!-- Contenedor del total -->
                <strong>Total: <span id="cart-total">$0</span></strong> <!-- Mostrar total (se actualiza con JavaScript) -->
            </div>
            <?php if ($estaLogueado): ?> <!-- Si el usuario está logueado -->
                    <button type="button" class="checkout-btn" onclick="window.location.href='pagos.php'" style="display: inline-block; text-align: center; text-decoration: none; padding: 12px 30px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; transition: all 0.3s ease;">Ir a Pagar</button> <!-- Botón para ir a la página de pagos -->
            <?php else: ?> <!-- Si el usuario NO está logueado -->
                <div style="text-align: center; padding: 20px; background-color: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; margin-top: 20px;"> <!-- Contenedor de advertencia -->
                    <p style="color: #856404; font-size: 16px; margin-bottom: 15px;"> <!-- Párrafo con mensaje de advertencia -->
                        <strong>⚠️ Debes iniciar sesión para realizar un pedido</strong> <!-- Texto de advertencia -->
                    </p>
                    <p style="color: #856404; margin-bottom: 15px;"> <!-- Párrafo con instrucciones -->
                        Por favor, inicia sesión o regístrate para continuar con tu compra. <!-- Mensaje instructivo -->
                    </p>
                    <div style="display: flex; gap: 10px; justify-content: center;"> <!-- Contenedor de botones -->
                        <button class="checkout-btn" onclick="window.location.href='login.php'" style="background: #6c9fd5;"> <!-- Botón para ir a login -->
                            Iniciar Sesión <!-- Texto del botón -->
                        </button>
                        <button class="checkout-btn" onclick="window.location.href='registro.php'" style="background: #4f79b8;">
                            Registrarse
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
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

    <!-- Script para manejar el carrito -->
    <script src="../js/script.js"></script>
    <script>
        // Cargar el carrito cuando la página se carga
        window.addEventListener('DOMContentLoaded', function() {
            loadCart();
        });
    </script>
</body>
</html>

