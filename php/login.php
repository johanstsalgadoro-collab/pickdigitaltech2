<?php
session_start();
require_once __DIR__ . '/conexion.php';
header('Content-Type: text/html; charset=UTF-8');

// Si ya está logueado, redirigir según su rol
if (isset($_SESSION['usuario_id'])) {
    if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') {
        header('Location: /pickdigitaltech2/php/panel_admin.php');
    } else {
        header('Location: /pickdigitaltech2/php/index.php');
    }
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Por favor completa todos los campos';
    } else {
        try {
            $stmt = $conn->prepare("SELECT id, nombre_completo, email, password, rol, foto_perfil FROM usuarios WHERE email = ? AND activo = 1");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            if ($usuario && password_verify($password, $usuario['password'])) {
                // Iniciar sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre_completo'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['rol'] = $usuario['rol'];
                $_SESSION['foto_perfil'] = $usuario['foto_perfil'];
                
                // Recordar usuario si está marcado
                if (isset($_POST['remember-me'])) {
                    setcookie('usuario_email', $email, time() + (86400 * 30), '/'); // 30 días
                }
                
                // Redirigir según rol o a la página solicitada
                if ($usuario['rol'] === 'administrador') {
                    header('Location: /pickdigitaltech2/php/panel_admin.php');
                } else {
                    // Si hay una URL de redirección guardada, usarla
                    if (isset($_SESSION['redirect_after_login'])) {
                        $redirect_url = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        header('Location: ' . $redirect_url);
                    } else {
                        header('Location: /pickdigitaltech2/php/index.php');
                    }
                }
                exit;
            } else {
                $error = 'Email o contraseña incorrectos';
            }
        } catch(PDOException $e) {
            $error = 'Error al iniciar sesión. Por favor intenta más tarde.';
            error_log("Error en login: " . $e->getMessage());
        }
    }
}

// Si hay cookie de recordar, pre-llenar el email
$remembered_email = isset($_COOKIE['usuario_email']) ? $_COOKIE['usuario_email'] : '';

// Verificar si viene de una redirección por login requerido
$mensaje_login = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'login_required') {
    $mensaje_login = 'Debes iniciar sesión para realizar un pedido.';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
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
                <button class="register-btn" onclick="window.location.href='/pickdigitaltech2/php/registro.php'">Registrarse</button>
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
        <section class="login-section">
            <div class="login-container">
                <div class="login-header">
                    <div class="login-icon-wrapper">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="#6c9fd5"/>
                        </svg>
                    </div>
                    <h2>Bienvenido de nuevo</h2>
                    <p class="login-subtitle">Inicia sesión para continuar</p>
                </div>
                
                <?php if ($mensaje_login): ?>
                    <div style="background-color: #ffc107; color: #856404; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 2px solid #ffc107;">
                        <strong>⚠️ <?php echo htmlspecialchars($mensaje_login); ?></strong>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div style="background-color: #f44336; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form action="login.php" method="POST" class="login-form" id="login-form">
                    <div class="input-group">
                        <label for="email">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="#6c9fd5"/>
                            </svg>
                            Correo electrónico
                        </label>
                        <input type="email" id="email" name="email" placeholder="tu@correo.com" required value="<?php echo htmlspecialchars($remembered_email); ?>">
                    </div>

                    <div class="input-group">
                        <label for="password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 8H17V6C17 3.24 14.76 1 12 1S7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 3C13.66 3 15 4.34 15 6V8H9V6C9 4.34 10.34 3 12 3ZM18 20H6V10H18V20Z" fill="#6c9fd5"/>
                            </svg>
                            Contraseña
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password" name="password" placeholder="Tu contraseña" required>
                            <button type="button" id="toggle-password" class="toggle-password-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7S17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15S15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#666"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" id="remember-me" name="remember-me">
                            <span>Recordarme</span>
                        </label>
                        <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button type="submit" class="login-btn">
                        <span>Iniciar sesión</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 7L18 12L13 17V14H4V10H13V7Z" fill="white"/>
                        </svg>
                    </button>

                    <div class="divider">
                        <span>o</span>
                    </div>

                    <p class="register-link">
                        ¿No tienes una cuenta? 
                        <a href="registro.php">Regístrate aquí</a>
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

