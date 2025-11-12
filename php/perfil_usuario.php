<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/verificar_sesion.php';
header('Content-Type: text/html; charset=UTF-8');

if (!estaLogueado()) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$mensaje = '';
$tipo_mensaje = '';

// Obtener datos del usuario
try {
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        header('Location: /pickdigitaltech2/php/login.php');
        exit;
    }
} catch(PDOException $e) {
    error_log("Error al obtener usuario: " . $e->getMessage());
    header('Location: /pickdigitaltech2/php/login.php');
    exit;
}

// Procesar actualización de perfil
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar_perfil'])) {
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $barrio = trim($_POST['barrio']);
    $ciudad = trim($_POST['ciudad']);
    
    // Procesar foto de perfil
    $foto_perfil = $usuario['foto_perfil'];
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../imagenes/perfiles/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_extension), $allowed_extensions)) {
            $new_filename = 'perfil_' . $usuario_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
                if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $upload_path)) {
                // Eliminar foto anterior si existe
                if ($foto_perfil && file_exists('../' . $foto_perfil)) {
                    @unlink('../' . $foto_perfil);
                }
                // Guardar solo la ruta relativa sin ../
                $foto_perfil = 'imagenes/perfiles/' . $new_filename;
            }
        }
    }
    
    try {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo = ?, telefono = ?, direccion = ?, barrio = ?, ciudad = ?, foto_perfil = ? WHERE id = ?");
        $stmt->execute([$nombre, $telefono, $direccion, $barrio, $ciudad, $foto_perfil, $usuario_id]);
        
        // Actualizar sesión con los datos actualizados
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['foto_perfil'] = $foto_perfil ?: null;
        
        $mensaje = 'Perfil actualizado correctamente';
        $tipo_mensaje = 'success';
        
        // Recargar datos
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$usuario_id]);
        $usuario = $stmt->fetch();
    } catch(PDOException $e) {
        $mensaje = 'Error al actualizar el perfil';
        $tipo_mensaje = 'error';
        error_log("Error al actualizar perfil: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Pick Digital Tech</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

    <main style="max-width: 900px; margin: 40px auto; padding: 30px;">
        <h2 style="font-size: 36px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-align: center; margin-bottom: 40px; font-weight: 700;">
            Mi Perfil
        </h2>
        
        <?php if ($mensaje): ?>
            <div style="background-color: <?php echo $tipo_mensaje === 'success' ? '#4caf50' : '#f44336'; ?>; color: white; padding: 15px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-container" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); padding: 40px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);">
            <form method="POST" enctype="multipart/form-data" class="profile-form">
                <div style="text-align: center; margin-bottom: 40px;">
                    <div style="position: relative; display: inline-block;">
                        <?php 
                        $foto_usuario = $usuario['foto_perfil'] ?? null;
                        if ($foto_usuario && !empty($foto_usuario) && $foto_usuario !== 'null'): 
                            // Ajustar ruta de la foto
                            $ruta_foto_perfil = $foto_usuario;
                            if (strpos($ruta_foto_perfil, '../') === 0) {
                                $ruta_foto_perfil = substr($ruta_foto_perfil, 3);
                            }
                            if (strpos($ruta_foto_perfil, 'imagenes/') !== 0) {
                                $ruta_foto_perfil = 'imagenes/perfiles/' . basename($ruta_foto_perfil);
                            }
                            $ruta_foto_perfil = '../' . $ruta_foto_perfil;
                        ?>
                            <img src="<?php echo htmlspecialchars($ruta_foto_perfil); ?>" alt="Foto de perfil" 
                                 style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #6c9fd5; box-shadow: 0 4px 15px rgba(108, 159, 213, 0.3);"
                                 onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                            <div style="display: none; width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: bold; margin: 0 auto; border: 4px solid #6c9fd5; box-shadow: 0 4px 15px rgba(108, 159, 213, 0.3);">
                                <?php echo strtoupper(substr($usuario['nombre_completo'] ?? 'U', 0, 2)); ?>
                            </div>
                        <?php else: ?>
                            <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: bold; margin: 0 auto; border: 4px solid #6c9fd5; box-shadow: 0 4px 15px rgba(108, 159, 213, 0.3);">
                                <?php echo strtoupper(substr($usuario['nombre_completo'] ?? 'U', 0, 2)); ?>
                            </div>
                        <?php endif; ?>
                        <label for="foto_perfil" style="position: absolute; bottom: 0; right: 0; background: #6c9fd5; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 9V21C3 21.55 3.45 22 4 22H20C20.55 22 21 21.55 21 21V9L12 2L3 9ZM13 18H11V16H13V18ZM13 14H11V10H13V14Z" fill="white"/>
                            </svg>
                            <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*" style="display: none;" onchange="previewImage(this)">
                        </label>
                    </div>
                    <p style="margin-top: 15px; color: #666; font-size: 14px;">Haz clic en el icono para cambiar tu foto</p>
                </div>
                
                <div class="input-group" style="margin-bottom: 20px;">
                    <label for="nombre" style="color: #2c3e50; font-weight: 600; margin-bottom: 8px; display: block;">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre_completo'] ?? ''); ?>" required style="color: #2c3e50; padding: 12px; border: 2px solid #ddd; border-radius: 8px; width: 100%; font-size: 16px; background-color: #fff;">
                </div>
                
                <div class="input-group" style="margin-bottom: 20px;">
                    <label for="email" style="color: #2c3e50; font-weight: 600; margin-bottom: 8px; display: block;">Correo Electrónico</label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" disabled style="background-color: #f5f5f5; cursor: not-allowed; color: #666; padding: 12px; border: 2px solid #ddd; border-radius: 8px; width: 100%; font-size: 16px;">
                    <small style="color: #999; font-size: 12px; display: block; margin-top: 5px;">El correo electrónico no se puede modificar</small>
                </div>
                
                <div class="form-row" style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div class="input-group" style="flex: 1;">
                        <label for="telefono" style="color: #2c3e50; font-weight: 600; margin-bottom: 8px; display: block;">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>" placeholder="3001234567" style="color: #2c3e50; padding: 12px; border: 2px solid #ddd; border-radius: 8px; width: 100%; font-size: 16px; background-color: #fff;">
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label for="ciudad" style="color: #2c3e50; font-weight: 600; margin-bottom: 8px; display: block;">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($usuario['ciudad'] ?? ''); ?>" placeholder="Ej: Bogotá" style="color: #2c3e50; padding: 12px; border: 2px solid #ddd; border-radius: 8px; width: 100%; font-size: 16px; background-color: #fff;">
                    </div>
                </div>
                
                <div class="input-group" style="margin-bottom: 20px;">
                    <label for="direccion" style="color: #2c3e50; font-weight: 600; margin-bottom: 8px; display: block;">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($usuario['direccion'] ?? ''); ?>" placeholder="Ej: Calle 123 #45-67" style="color: #2c3e50; padding: 12px; border: 2px solid #ddd; border-radius: 8px; width: 100%; font-size: 16px; background-color: #fff;">
                </div>
                
                <div class="input-group" style="margin-bottom: 20px;">
                    <label for="barrio" style="color: #2c3e50; font-weight: 600; margin-bottom: 8px; display: block;">Barrio</label>
                    <input type="text" id="barrio" name="barrio" value="<?php echo htmlspecialchars($usuario['barrio'] ?? ''); ?>" placeholder="Ej: El Poblado" style="color: #2c3e50; padding: 12px; border: 2px solid #ddd; border-radius: 8px; width: 100%; font-size: 16px; background-color: #fff;">
                </div>
                
                <button type="submit" name="actualizar_perfil" class="register-btn" style="margin-top: 20px;">
                    <span>Guardar Cambios</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z" fill="white"/>
                    </svg>
                </button>
            </form>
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

    <script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = input.parentElement.parentElement.querySelector('img');
                if (img) {
                    img.src = e.target.result;
                } else {
                    const div = input.parentElement.parentElement.querySelector('div[style*="border-radius: 50%"]');
                    if (div) {
                        div.innerHTML = '<img src="' + e.target.result + '" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #6c9fd5;">';
                    }
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
