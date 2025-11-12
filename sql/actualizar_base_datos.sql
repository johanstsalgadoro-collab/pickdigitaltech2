-- Script para actualizar la base de datos existente
-- Ejecutar este script si ya tienes la base de datos creada

USE pickdigitaltech;

-- Agregar campos nuevos a la tabla usuarios si no existen
ALTER TABLE usuarios 
ADD COLUMN IF NOT EXISTS direccion TEXT AFTER telefono,
ADD COLUMN IF NOT EXISTS barrio VARCHAR(100) AFTER direccion,
ADD COLUMN IF NOT EXISTS ciudad VARCHAR(100) AFTER barrio,
ADD COLUMN IF NOT EXISTS foto_perfil VARCHAR(255) DEFAULT NULL AFTER ciudad,
ADD COLUMN IF NOT EXISTS rol ENUM('cliente', 'administrador') DEFAULT 'cliente' AFTER foto_perfil,
ADD COLUMN IF NOT EXISTS fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER fecha_registro;

-- Agregar índice de rol si no existe
CREATE INDEX IF NOT EXISTS idx_rol ON usuarios(rol);

-- Agregar campo seccion a productos si no existe
ALTER TABLE productos 
ADD COLUMN IF NOT EXISTS seccion VARCHAR(50) DEFAULT 'Novedades' AFTER categoria,
ADD COLUMN IF NOT EXISTS fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER fecha_creacion;

-- Actualizar o crear usuario administrador
INSERT INTO usuarios (nombre_completo, email, password, telefono, rol) 
VALUES ('Administrador', 'Yaspicks@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '3001234567', 'administrador')
ON DUPLICATE KEY UPDATE rol = 'administrador';

-- Nota: La contraseña por defecto es: Admin123!
-- Cambia la contraseña después del primer acceso
