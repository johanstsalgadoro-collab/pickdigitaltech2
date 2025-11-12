<?php
/**
 * ============================================
 * ARCHIVO: header.php
 * DESCRIPCIÓN: Header dinámico del sitio web
 * FUNCIONALIDAD: 
 * - Muestra logo, barra de búsqueda, carrito
 * - Muestra botones de login/registro si no hay sesión
 * - Muestra menú de perfil si hay sesión activa
 * - Ajusta rutas de imágenes según ubicación del archivo
 * ============================================
 */

require_once __DIR__ . '/verificar_sesion.php'; // Incluir archivo para verificar sesión (solo una vez)
$usuario = obtenerUsuario(); // Obtener información del usuario actual desde la sesión

// Detectar si estamos en la raíz o en la carpeta php para ajustar rutas de imágenes
// Si la ruta contiene '/php/', usar '../imagenes/', sino usar 'imagenes/'
$ruta_imagenes = (strpos($_SERVER['PHP_SELF'], '/php/') !== false) ? '../imagenes/' : 'imagenes/';
?>
<!-- Etiqueta HTML5 para el encabezado de la página -->
<header>
    <!-- Contenedor del logo: imagen del logo con ruta dinámica y texto alternativo -->
    <div class="logo">
        <img src="<?php echo $ruta_imagenes; ?>logo pickdigitaltech.jpg" alt="Logo de Pick Digital Tech">
    </div>
    <!-- Contenedor de la barra de búsqueda -->
    <div class="search-bar">
        <!-- Formulario de búsqueda con método GET que envía a buscar.php -->
        <form method="GET" action="buscar.php" style="display: flex; width: 100%;">
            <!-- Campo de texto para la búsqueda: nombre del campo (se enviará como parámetro 'q' en la URL), texto de ayuda que aparece cuando el campo está vacío, ID único para identificar el elemento, estilos inline para el input, campo obligatorio (no se puede enviar vacío) -->
            <input type="text" 
                   name="q" 
                   placeholder="¿Qué estás buscando?" 
                   id="search"
                   style="flex: 1; padding: 12px 20px; border-radius: 25px 0 0 25px; border: 2px solid rgba(255, 255, 255, 0.3); background-color: rgba(255, 255, 255, 0.95); font-size: 14px; border-right: none;"
                   required>
            <!-- Botón de tipo submit para enviar el formulario: estilos inline para el botón, cambiar fondo a blanco al pasar el mouse, restaurar fondo al quitar el mouse, texto que aparece al pasar el mouse sobre el botón -->
            <button type="submit" 
                    style="padding: 12px 20px; background: rgba(255, 255, 255, 0.95); border: 2px solid rgba(255, 255, 255, 0.3); border-left: none; border-radius: 0 25px 25px 0; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.3s;"
                    onmouseover="this.style.background='#fff'"
                    onmouseout="this.style.background='rgba(255, 255, 255, 0.95)'"
                    title="Buscar">
                <!-- Icono SVG de búsqueda: ruta del icono de lupa con color azul -->
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" fill="#6c9fd5"/>
                </svg>
            </button>
        </form>
    </div>
    <!-- Contenedor de elementos del lado derecho (carrito, login, perfil) -->
    <div class="header-right">
        <!-- Contenedor del carrito de compras: botón que redirige a la página del carrito al hacer clic, imagen del icono del carrito con ruta dinámica, contenedor para mostrar el número de productos en el carrito (se actualiza con JavaScript) -->
        <div class="cart">
            <button class="cart-btn" onclick="window.location.href='carrito.php'">
                <img src="<?php echo $ruta_imagenes; ?>carito.jpg" alt="Carrito de compras">
                <span class="cart-counter" id="cart-counter-header"></span>
            </button>
        </div>
        
        <?php if ($usuario): ?>
            <!-- Usuario logueado: mostrar perfil -->
            <!-- Contenedor del menú de perfil de usuario: botón que muestra el perfil y abre/cierra el menú -->
            <div class="user-profile-menu">
                <button class="user-profile-btn" onclick="toggleUserMenu()" title="<?php echo htmlspecialchars($usuario['nombre'] ?? 'Usuario'); ?>">
                    <?php 
                    // Obtener la foto de perfil del usuario (null si no tiene)
                    $foto_perfil = $usuario['foto_perfil'] ?? null;
                    // Obtener el nombre completo (o 'Usuario' por defecto)
                    $nombre_completo = $usuario['nombre'] ?? 'Usuario';
                    // Si el usuario tiene foto de perfil
                    if ($foto_perfil && !empty($foto_perfil) && $foto_perfil !== 'null'):
                        // Ajustar ruta de la foto
                        $ruta_foto = $foto_perfil; // Guardar la ruta original
                        // Si ya tiene ../, quitarlo primero
                        if (strpos($ruta_foto, '../') === 0) { // Si la ruta empieza con ../
                            $ruta_foto = substr($ruta_foto, 3); // Eliminar los primeros 3 caracteres (../)
                        }
                        // Si no empieza con imagenes/, agregarlo
                        if (strpos($ruta_foto, 'imagenes/') !== 0) { // Si la ruta no empieza con imagenes/
                            $ruta_foto = 'imagenes/perfiles/' . basename($ruta_foto); // Agregar la ruta de perfiles
                        }
                        // Agregar ruta relativa según ubicación
                        $ruta_foto = $ruta_imagenes . str_replace('imagenes/', '', $ruta_foto); // Construir ruta completa
                    ?>
                        <!-- Mostrar imagen de perfil con ruta corregida: si la imagen falla, ocultarla y mostrar iniciales -->
                        <img src="<?php echo htmlspecialchars($ruta_foto); ?>" alt="Foto de perfil" class="user-profile-img" 
                             onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                        <!-- Contenedor de iniciales (oculto por defecto si hay foto): mostrar las primeras 2 letras del nombre en mayúsculas -->
                        <div class="user-profile-initials" style="display: none;">
                            <?php echo strtoupper(substr($nombre_completo, 0, 2)); ?>
                        </div>
                    <?php else: ?>
                        <!-- Si no hay foto de perfil: contenedor de iniciales (visible si no hay foto), mostrar las primeras 2 letras del nombre en mayúsculas -->
                        <div class="user-profile-initials">
                            <?php echo strtoupper(substr($nombre_completo, 0, 2)); ?>
                        </div>
                    <?php endif; ?>
                    <!-- Mostrar el nombre completo del usuario -->
                    <span class="user-profile-name"><?php echo htmlspecialchars($nombre_completo); ?></span>
                    <!-- Icono SVG de flecha hacia abajo: ruta del icono de flecha -->
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 10L12 15L17 10H7Z" fill="white"/>
                    </svg>
                </button>
                <!-- Menú desplegable del usuario (oculto por defecto): enlace a la página de perfil del usuario -->
                <div class="user-menu-dropdown" id="userMenu">
                    <a href="perfil_usuario.php">Mi Perfil</a>
                    <?php if (esAdministrador()): ?>
                        <!-- Si el usuario es administrador: mostrar enlace al panel de administración -->
                        <a href="panel_admin.php">Panel Administrador</a>
                    <?php endif; ?>
                    <!-- Enlace para cerrar sesión -->
                    <a href="logout.php">Cerrar Sesión</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Usuario no logueado: mostrar botones de login y registro -->
            <!-- Contenedor del botón de login: botón que redirige a la página de login -->
            <div class="login">
                <button class="login-icon-btn" onclick="window.location.href='login.php'" title="Iniciar Sesión">
                    <!-- Icono SVG de usuario: ruta del icono de usuario -->
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="white"/>
                    </svg>
                </button>
            </div>
            <!-- Contenedor del botón de registro: botón que redirige a la página de registro -->
            <div class="register">
                <button class="register-btn" onclick="window.location.href='registro.php'">Registrarse</button>
            </div>
        <?php endif; ?>
    </div>
</header>

<!-- Inicio de script JavaScript -->
<script>
// Función para abrir/cerrar el menú de usuario
function toggleUserMenu() {
    const menu = document.getElementById('userMenu'); // Obtener el elemento del menú por su ID
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block'; // Alternar entre mostrar (block) y ocultar (none) el menú
}

// Cerrar menú al hacer clic fuera
// Agregar listener de eventos de clic en todo el documento
document.addEventListener('click', function(event) {
    const menu = document.getElementById('userMenu'); // Obtener el elemento del menú
    const btn = document.querySelector('.user-profile-btn'); // Obtener el botón del perfil
    // Si el clic fue fuera del botón y del menú, ocultar el menú
    if (menu && btn && !btn.contains(event.target) && !menu.contains(event.target)) {
        menu.style.display = 'none'; // Ocultar el menú
    }
});
</script>
<!-- Fin del script JavaScript -->
