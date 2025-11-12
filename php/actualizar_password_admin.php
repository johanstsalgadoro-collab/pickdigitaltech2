<?php
/**
 * Script para actualizar la contraseña del administrador
 * Ejecuta este archivo una vez desde el navegador: http://localhost/pickdigitaltech2/php/actualizar_password_admin.php
 */

require_once __DIR__ . '/conexion.php';

$email_admin = 'Yaspicks@gmail.com';
$password_plana = 'Admin123!';

// Generar hash de la contraseña
$password_hash = password_hash($password_plana, PASSWORD_DEFAULT);

try {
    // Verificar si el usuario existe
    $stmt = $conn->prepare("SELECT id, nombre_completo, email, rol FROM usuarios WHERE email = ?");
    $stmt->execute([$email_admin]);
    $usuario = $stmt->fetch();
    
    if ($usuario) {
        // Actualizar la contraseña
        $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE email = ?");
        $stmt->execute([$password_hash, $email_admin]);
        
        echo "<h2>✅ Contraseña del administrador actualizada correctamente</h2>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email_admin) . "</p>";
        echo "<p><strong>Contraseña:</strong> " . htmlspecialchars($password_plana) . "</p>";
        echo "<p><strong>Hash generado:</strong> " . htmlspecialchars($password_hash) . "</p>";
        echo "<p><strong>Rol:</strong> " . htmlspecialchars($usuario['rol']) . "</p>";
        echo "<hr>";
        echo "<p><a href='login.php'>Ir al login</a></p>";
    } else {
        // Si no existe, crear el usuario administrador
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, email, password, telefono, rol) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Administrador', $email_admin, $password_hash, '3001234567', 'administrador']);
        
        echo "<h2>✅ Usuario administrador creado correctamente</h2>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email_admin) . "</p>";
        echo "<p><strong>Contraseña:</strong> " . htmlspecialchars($password_plana) . "</p>";
        echo "<p><strong>Hash generado:</strong> " . htmlspecialchars($password_hash) . "</p>";
        echo "<hr>";
        echo "<p><a href='login.php'>Ir al login</a></p>";
    }
    
    // Verificar que la contraseña funciona
    echo "<hr>";
    echo "<h3>Verificación:</h3>";
    if (password_verify($password_plana, $password_hash)) {
        echo "<p style='color: green;'>✅ La contraseña se verifica correctamente</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: La contraseña no se verifica correctamente</p>";
    }
    
} catch(PDOException $e) {
    echo "<h2>❌ Error al actualizar la contraseña</h2>";
    echo "<p style='color: red;'>" . htmlspecialchars($e->getMessage()) . "</p>";
}

?>







