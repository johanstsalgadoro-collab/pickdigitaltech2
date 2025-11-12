<?php // Etiqueta de apertura de PHP
// ============================================
// ARCHIVO: conexion.php
// DESCRIPCIÓN: Archivo de conexión a la base de datos MySQL
// FUNCIONALIDAD: Establece conexión PDO con la base de datos pickdigitaltech
// ============================================

// ============================================
// CONFIGURACIÓN DE LA BASE DE DATOS
// ============================================
$host = 'localhost';        // Servidor de base de datos (usualmente localhost en XAMPP)
$dbname = 'pickdigitaltech'; // Nombre de la base de datos que se va a usar
$username = 'root';         // Usuario de MySQL (por defecto en XAMPP es 'root')
$password = '';             // Contraseña de MySQL (por defecto en XAMPP está vacía)

// ============================================
// INTENTAR CONECTAR A LA BASE DE DATOS
// ============================================
try { // Iniciar bloque try-catch para manejar errores
    // Crear conexión usando PDO (más seguro que mysqli)
    // PDO permite usar prepared statements que previenen inyección SQL
    // charset=utf8mb4 permite usar caracteres especiales y emojis
    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ];

    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $opciones);
    $conn->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Mensaje de conexión exitosa (solo para desarrollo, comentar en producción)
    // echo "Conexión exitosa a la base de datos";
    
} catch(PDOException $e) { // Capturar excepciones de PDO
    // En caso de error, mostrar mensaje (solo para desarrollo)
    // En producción, registrar el error en un archivo de log
    die("Error de conexión: " . $e->getMessage()); // Detener la ejecución y mostrar el error
    
    // Para producción, usa esto en su lugar:
    // error_log("Error de conexión a la base de datos: " . $e->getMessage()); // Registrar error en log
    // die("Error al conectar con la base de datos. Por favor intenta más tarde."); // Mensaje genérico al usuario
}
?>
