<?php
/**
 * ============================================
 * ARCHIVO: verificar_sesion.php
 * DESCRIPCIÓN: Utilidades para verificar y obtener información de sesión
 * FUNCIONALIDADES:
 * - Inicia sesión si no está iniciada
 * - Verifica si el usuario está logueado
 * - Verifica si el usuario es administrador
 * - Obtiene información del usuario actual
 * ============================================
 */

// ============================================
// INICIAR SESIÓN
// ============================================
// Iniciar sesión solo si no está iniciada (evita errores de sesión ya iniciada)
if (session_status() === PHP_SESSION_NONE) { // Verificar si la sesión no está iniciada
    session_start(); // Iniciar la sesión PHP
}

// ============================================
// FUNCIÓN: Verifica si hay un usuario logueado
// DESCRIPCIÓN: Comprueba si existe una sesión activa con un usuario
// RETORNA: bool - true si hay sesión activa, false en caso contrario
// ============================================
function estaLogueado() {
    return isset($_SESSION['usuario_id']); // Verificar si existe la variable de sesión 'usuario_id'
}

// ============================================
// FUNCIÓN: Verifica si el usuario actual es administrador
// DESCRIPCIÓN: Comprueba si el usuario logueado tiene rol de administrador
// RETORNA: bool - true si es administrador, false en caso contrario
// ============================================
function esAdministrador() {
    // Verificar que exista la variable 'rol' en la sesión y que sea igual a 'administrador'
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador';
}

// ============================================
// FUNCIÓN: Obtiene la información del usuario actual desde la sesión
// DESCRIPCIÓN: Retorna un array con los datos del usuario logueado
// RETORNA: array|null - Array con datos del usuario o null si no hay sesión
// ============================================
function obtenerUsuario() {
    if (estaLogueado()) { // Si hay un usuario logueado
        return [ // Retornar array asociativo con los datos del usuario
            'id' => $_SESSION['usuario_id'], // ID del usuario desde la sesión
            'nombre' => $_SESSION['usuario_nombre'] ?? '', // Nombre del usuario (cadena vacía si no existe)
            'email' => $_SESSION['usuario_email'] ?? '', // Email del usuario (cadena vacía si no existe)
            'rol' => $_SESSION['rol'] ?? 'cliente', // Rol del usuario (por defecto 'cliente' si no existe)
            'foto_perfil' => $_SESSION['foto_perfil'] ?? null // Foto de perfil (null si no existe)
        ];
    }
    return null; // Retornar null si no hay usuario logueado
}
?>
