<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');

if (!estaLogueado()) {
    // Guardar la URL actual para redirigir después del login
    $_SESSION['redirect_after_login'] = 'pagos.php';
    header('Location: login.php?msg=login_required');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información de Pago - Pick Digital Tech</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Barra de navegación -->
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
        </ul>
    </nav>

    <!-- Contenido principal -->
    <main style="max-width: 800px; margin: 30px auto; padding: 20px;">
        <h2 style="text-align: center; color: #6c9fd5; margin-bottom: 30px;">Información de Pago</h2>
        
        <!-- Resumen del pedido -->
        <div id="order-summary" class="order-summary" style="background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); margin-bottom: 30px;">
            <h3 style="color: #6c9fd5; margin-bottom: 15px;">Resumen del Pedido</h3>
            <div id="order-items"></div>
            <div style="border-top: 2px solid #eee; margin-top: 15px; padding-top: 15px;">
                <div style="display: flex; justify-content: space-between; font-size: 20px; font-weight: bold;">
                    <span>Total:</span>
                    <span id="order-total" style="color: #6c9fd5;">$0</span>
                </div>
            </div>
        </div>

        <!-- Formulario de pago -->
        <form id="payment-form" class="payment-form" style="background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
            <h3 style="color: #6c9fd5; margin-bottom: 20px;">Datos de Entrega y Pago</h3>
            
            <div class="form-row">
                <div class="input-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" 
                           pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" 
                           title="Solo se permiten letras y espacios. No se permiten números ni caracteres especiales."
                           required 
                           placeholder="Ej: Juan Pérez">
                    <small class="error-message" id="nombre-error"></small>
                </div>
                
                <div class="input-group">
                    <label for="telefono">Teléfono *</label>
                    <input type="tel" id="telefono" name="telefono" 
                           pattern="[0-9]{7,10}" 
                           title="Ingrese un número de teléfono válido (7 a 10 dígitos)"
                           required 
                           placeholder="Ej: 3001234567">
                    <small class="error-message" id="telefono-error"></small>
                </div>
            </div>

            <div class="input-group">
                <label for="email">Correo Electrónico *</label>
                <input type="email" id="email" name="email" 
                       pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" 
                       title="Ingrese un correo electrónico válido (ejemplo@dominio.com)"
                       required 
                       placeholder="Ej: ejemplo@correo.com">
                <small class="error-message" id="email-error"></small>
            </div>

            <div class="input-group">
                <label for="direccion">Dirección *</label>
                <input type="text" id="direccion" name="direccion" 
                       title="Formato colombiano: Calle/Carrera/Avenida + número + # + número (Ej: Calle 123 #45-67 o Carrera 7 #45-12)"
                       required 
                       placeholder="Ej: Calle 123 #45-67 o Carrera 7 #45-12">
                <small class="help-text">Formato: Calle/Carrera/Avenida + número + # + número (Ej: Calle 123 #45-67)</small>
                <small class="error-message" id="direccion-error"></small>
            </div>

            <div class="form-row">
                <div class="input-group">
                    <label for="barrio">Barrio *</label>
                    <input type="text" id="barrio" name="barrio" 
                           pattern="[A-Za-záéíóúÁÉÍÓÚñÑ0-9\s]+" 
                           title="Ingrese el nombre del barrio"
                           required 
                           placeholder="Ej: El Poblado">
                    <small class="error-message" id="barrio-error"></small>
                </div>
                
                <div class="input-group">
                    <label for="ciudad">Ciudad *</label>
                    <input type="text" id="ciudad" name="ciudad" 
                           pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" 
                           title="Solo se permiten letras. No se permiten números ni caracteres especiales."
                           required 
                           placeholder="Ej: Bogotá">
                    <small class="error-message" id="ciudad-error"></small>
                </div>
            </div>

            <div class="input-group">
                <label for="descripcion">Descripción del Lugar (Referencias)</label>
                <textarea id="descripcion" name="descripcion" rows="3" 
                          maxlength="200" 
                          placeholder="Ej: Casa color azul, portón negro, al lado de la farmacia... (Opcional)"></textarea>
                <small class="help-text">Opcional - Máximo 200 caracteres</small>
            </div>

            <div class="input-group">
                <label for="metodo-pago">Método de Pago *</label>
                <select id="metodo-pago" name="metodo-pago" required>
                    <option value="">Seleccione un método de pago</option>
                    <option value="efectivo">Efectivo (Contraentrega)</option>
                    <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                    <option value="paypal">PayPal</option>
                    <option value="transferencia">Transferencia Bancaria</option>
                </select>
            </div>

            <div id="payment-method-info" style="display: none; background-color: #f0f8ff; padding: 15px; border-radius: 5px; margin-top: 15px;">
                <p id="payment-info-text" style="color: #6c9fd5; margin: 0;"></p>
            </div>

            <div style="margin-top: 30px; text-align: center;">
                <button type="submit" class="checkout-btn" style="width: auto; padding: 15px 40px;">Procesar Pago</button>
                <a href="carrito.php" style="display: inline-block; margin-left: 15px; color: #6c9fd5; text-decoration: none;">← Volver al Carrito</a>
            </div>
        </form>

        <!-- Factura (se mostrará después del pago) -->
        <div id="invoice" style="display: none; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); margin-top: 30px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="color: #6c9fd5;">Factura de Compra</h2>
                <p id="invoice-date"></p>
            </div>
            <div id="invoice-content"></div>
            <div style="text-align: center; margin-top: 30px;">
                <button onclick="window.print()" class="checkout-btn" style="width: auto; padding: 15px 40px;">Imprimir Factura</button>
                <button onclick="window.location.href='index.php'" class="add-to-cart-btn" style="width: auto; padding: 15px 40px; margin-left: 15px;">Ir al Inicio</button>
            </div>
        </div>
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
    <script src="../js/pagos.js"></script>
</body>
</html>

