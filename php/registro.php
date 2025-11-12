<?php
session_start();
require_once __DIR__ . '/conexion.php';
header('Content-Type: text/html; charset=UTF-8');

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_id'])) {
    header('Location: /pickdigitaltech2/php/index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['phone'] ?? '');
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    $direccion = trim($_POST['address'] ?? '');
    
    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = 'Por favor completa todos los campos obligatorios';
    } elseif ($password !== $confirm_password) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($password) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres';
    } else {
        try {
            // Verificar si el email ya existe
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Este email ya está registrado';
            } else {
                // Encriptar contraseña
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Insertar usuario
                $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, email, password, telefono, direccion, rol) VALUES (?, ?, ?, ?, ?, 'cliente')");
                $stmt->execute([$nombre, $email, $password_hash, $telefono, $direccion]);
                
                // Iniciar sesión automáticamente
                $usuario_id = $conn->lastInsertId();
                $_SESSION['usuario_id'] = $usuario_id;
                $_SESSION['usuario_nombre'] = $nombre;
                $_SESSION['usuario_email'] = $email;
                $_SESSION['rol'] = 'cliente';
                $_SESSION['foto_perfil'] = null;
                
                // Redirigir al inicio
                header('Location: /pickdigitaltech2/php/index.php');
                exit;
            }
        } catch(PDOException $e) {
            $error = 'Error al registrar usuario. Por favor intenta más tarde.';
            error_log("Error en registro: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cuenta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="../imagenes/logo pickdigitaltech.jpg" alt="Logo de Pick Digital Tech">
        </div>
        <div class="search-bar">
            <form method="GET" action="/pickdigitaltech2/php/buscar.php" style="display: flex; width: 100%;">
                <input type="text" 
                       name="q" 
                       placeholder="¿Qué estás buscando?" 
                       id="search"
                       style="flex: 1; padding: 12px 20px; border-radius: 25px 0 0 25px; border: 2px solid rgba(255, 255, 255, 0.3); background-color: rgba(255, 255, 255, 0.95); font-size: 14px; border-right: none;"
                       required>
                <button type="submit" 
                        style="padding: 12px 20px; background: rgba(255, 255, 255, 0.95); border: 2px solid rgba(255, 255, 255, 0.3); border-left: none; border-radius: 0 25px 25px 0; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.3s;"
                        onmouseover="this.style.background='#fff'"
                        onmouseout="this.style.background='rgba(255, 255, 255, 0.95)'"
                        title="Buscar">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" fill="#6c9fd5"/>
                    </svg>
                </button>
            </form>
        </div>
        <div class="header-right">
            <div class="cart">
                <button class="cart-btn" onclick="window.location.href='/pickdigitaltech2/php/carrito.php'">
                    <img src="../imagenes/carito.jpg" alt="Carrito de compras">
                </button>
            </div>
            <div class="login">
                <button class="login-icon-btn" onclick="window.location.href='login.php'" title="Iniciar Sesión">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="white"/>
                    </svg>
                </button>
            </div>
            <div class="register">
                <button class="register-btn" onclick="window.location.href='registro.html'">Registrarse</button>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="../index.html">Inicio</a></li>
            <li><a href="../productos.html">Productos</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

    <main style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
        <section class="register-section">
            <div class="register-container">
                <div class="register-header">
                    <div class="register-icon-wrapper">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="#6c9fd5"/>
                            <circle cx="12" cy="12" r="10" stroke="#6c9fd5" stroke-width="2" fill="none"/>
                            <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12Z" fill="#6c9fd5"/>
                        </svg>
                    </div>
                    <h2>Crear cuenta</h2>
                    <p class="register-subtitle">Únete a nosotros y comienza a comprar</p>
                </div>
                
                <?php if ($error): ?>
                    <div style="background-color: #f44336; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form action="registro.php" method="POST" class="register-form" id="register-form">
                    <div class="input-group">
                        <label for="fullname">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="#6c9fd5"/>
                            </svg>
                            Nombre completo
                        </label>
                        <input type="text" id="fullname" name="fullname" placeholder="Juan Pérez" required 
                               pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]+" 
                               title="Solo se permiten letras y espacios"
                               value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="email">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="#6c9fd5"/>
                            </svg>
                            Correo electrónico
                        </label>
                        <input type="email" id="email" name="email" placeholder="tu@correo.com" required 
                               pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|co)$" 
                               title="El correo debe tener formato válido y finalizar en .com o .co"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="phone">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.69 14.9 16.08 14.82 16.43 14.93C17.55 15.3 18.75 15.5 20 15.5C20.55 15.5 21 15.95 21 16.5V20C21 20.55 20.55 21 20 21C10.61 21 3 13.39 3 4C3 3.45 3.45 3 4 3H7.5C8.05 3 8.5 3.45 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z" fill="#6c9fd5"/>
                            </svg>
                            Teléfono <span style="color: #999; font-weight: normal;">(opcional)</span>
                        </label>
                        <input type="tel" id="phone" name="phone" placeholder="3001234567" 
                               pattern="[0-9]{7,10}" 
                               title="Solo números, 7 a 10 dígitos"
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 8H17V6C17 3.24 14.76 1 12 1S7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 3C13.66 3 15 4.34 15 6V8H9V6C9 4.34 10.34 3 12 3ZM18 20H6V10H18V20Z" fill="#6c9fd5"/>
                            </svg>
                            Contraseña
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required 
                                   pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$" 
                                   title="Debe tener al menos 8 caracteres, una letra, un número y un carácter especial">
                            <button type="button" id="toggle-password" class="toggle-password-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7S17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15S15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#666"/>
                                </svg>
                            </button>
                        </div>
                        <small class="password-help">Mínimo 8 caracteres, 1 letra, 1 número y 1 carácter especial</small>
                    </div>

                    <div class="input-group">
                        <label for="confirm-password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z" fill="#6c9fd5"/>
                            </svg>
                            Confirmar contraseña
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirma tu contraseña" required>
                            <button type="button" id="toggle-confirm-password" class="toggle-password-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7S17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15S15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#666"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="address">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" fill="#6c9fd5"/>
                            </svg>
                            Dirección <span style="color: #999; font-weight: normal;">(opcional)</span>
                        </label>
                        <input type="text" id="address" name="address" placeholder="Tu dirección"
                               value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                    </div>

                    <div class="terms-checkbox">
                        <label>
                            <input type="checkbox" id="terms" name="terms" required>
                            <span>Acepto los <a href="#" style="color: #6c9fd5;">términos y condiciones</a> y la <a href="#" style="color: #6c9fd5;">política de privacidad</a></span>
                        </label>
                    </div>

                    <button type="submit" class="register-btn">
                        <span>Crear cuenta</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 7L18 12L13 17V14H4V10H13V7Z" fill="white"/>
                        </svg>
                    </button>

                    <div class="divider">
                        <span>o</span>
                    </div>

                    <p class="login-link">
                        ¿Ya tienes una cuenta? 
                        <a href="login.php">Inicia sesión aquí</a>
                    </p>
                </form>
            </div>
        </section>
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

    <script src="../js/script.js"></script>
</body>
</html>