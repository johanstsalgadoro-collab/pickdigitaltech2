-- ============================================
-- BASE DE DATOS PARA PICK DIGITAL TECH
-- ============================================
-- Ejecutar este script en phpMyAdmin de XAMPP
-- ============================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS pickdigitaltech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE pickdigitaltech;

-- ============================================
-- TABLA: usuarios
-- Almacena los usuarios registrados
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    barrio VARCHAR(100),
    ciudad VARCHAR(100),
    foto_perfil VARCHAR(255) DEFAULT NULL,
    rol ENUM('cliente', 'administrador') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: productos
-- Almacena los productos de la tienda
-- ============================================
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    imagen VARCHAR(255),
    categoria VARCHAR(50),
    seccion VARCHAR(50) DEFAULT 'Novedades', -- Sección donde aparece: Novedades, Ofertas, Destacados, Tecnología, Juguetes, Belleza
    stock INT DEFAULT 0,
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_categoria (categoria),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: pedidos
-- Almacena los pedidos realizados
-- ============================================
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    numero_factura VARCHAR(50) UNIQUE NOT NULL,
    nombre_cliente VARCHAR(100) NOT NULL,
    email_cliente VARCHAR(100) NOT NULL,
    telefono_cliente VARCHAR(20) NOT NULL,
    direccion TEXT NOT NULL,
    barrio VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    descripcion_lugar TEXT,
    metodo_pago VARCHAR(50) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'procesando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_numero_factura (numero_factura),
    INDEX idx_estado (estado),
    INDEX idx_fecha_pedido (fecha_pedido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: detalle_pedidos
-- Almacena los productos de cada pedido
-- ============================================
CREATE TABLE IF NOT EXISTS detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT,
    nombre_producto VARCHAR(200) NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE SET NULL,
    INDEX idx_pedido_id (pedido_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: categorias
-- Almacena las categorías de productos
-- ============================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERTAR CATEGORÍAS INICIALES
-- ============================================
INSERT INTO categorias (nombre, descripcion) VALUES
('Tecnología', 'Conéctate al futuro con lo último en tecnología.'),
('Juguetes', 'Haz de cada juego una aventura.'),
('Belleza', 'Cuida tu imagen con nuestros productos.');

-- ============================================
-- INSERTAR PRODUCTOS DE EJEMPLO
-- ============================================
INSERT INTO productos (nombre, descripcion, precio, imagen, categoria, stock) VALUES
('Rizadora Ondas De Sirena WAER', 'Rizadora profesional para crear ondas de sirena perfectas. Incluye diferentes accesorios y temperatura ajustable.', 55000, 'imagenes/risador ondas de sirena.jpg', 'Belleza', 50),
('Irrigador Oral Portátil', 'Irrigador dental portátil con tecnología de agua a presión. Ideal para una limpieza dental completa y saludable.', 45000, 'imagenes/irrigador bucal .jpg', 'Belleza', 30),
('Combo Waer Aguacate 2 en 1', 'Combo especial de productos de belleza con base de aguacate. Hidratación y cuidado intensivo.', 95000, 'imagenes/combo war 2 en 1.jpg', 'Belleza', 25),
('AirPods Max Inmantadas', 'Audífonos inalámbricos de alta calidad con cancelación de ruido activa. Sonido premium y comodidad superior.', 140000, 'imagenes/diademas inmantadas .jpg', 'Tecnología', 40),
('AirPods Serie 4 Alta Calidad', 'Audífonos inalámbricos de última generación con excelente calidad de sonido y batería de larga duración.', 99900, 'imagenes/air pods serie 4 alta .jpg', 'Tecnología', 60),
('Hidrolavadora 6 Chorros Portátil', 'Hidrolavadora potente y portátil con 6 chorros ajustables. Perfecta para limpieza profunda en exteriores.', 110000, 'product5.jpg', 'Tecnología', 20);

-- ============================================
-- VISTAS ÚTILES
-- ============================================

-- Vista: Resumen de pedidos por estado
CREATE OR REPLACE VIEW vista_resumen_pedidos AS
SELECT 
    estado,
    COUNT(*) as total_pedidos,
    SUM(total) as total_ventas
FROM pedidos
GROUP BY estado;

-- Vista: Productos más vendidos
CREATE OR REPLACE VIEW vista_productos_vendidos AS
SELECT 
    dp.nombre_producto,
    SUM(dp.cantidad) as total_vendido,
    SUM(dp.subtotal) as ingresos_totales
FROM detalle_pedidos dp
JOIN pedidos p ON dp.pedido_id = p.id
WHERE p.estado != 'cancelado'
GROUP BY dp.nombre_producto
ORDER BY total_vendido DESC;

-- ============================================
-- PROCEDIMIENTOS ALMACENADOS
-- ============================================

-- Procedimiento: Crear nuevo pedido
DELIMITER //
CREATE PROCEDURE sp_crear_pedido(
    IN p_usuario_id INT,
    IN p_nombre_cliente VARCHAR(100),
    IN p_email_cliente VARCHAR(100),
    IN p_telefono_cliente VARCHAR(20),
    IN p_direccion TEXT,
    IN p_barrio VARCHAR(100),
    IN p_ciudad VARCHAR(100),
    IN p_descripcion_lugar TEXT,
    IN p_metodo_pago VARCHAR(50),
    IN p_total DECIMAL(10, 2),
    OUT p_pedido_id INT,
    OUT p_numero_factura VARCHAR(50)
)
BEGIN
    DECLARE v_numero_factura VARCHAR(50);
    
    -- Generar número de factura único
    SET v_numero_factura = CONCAT('FAC-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(FLOOR(RAND() * 10000), 4, '0'));
    
    -- Insertar el pedido
    INSERT INTO pedidos (
        usuario_id, numero_factura, nombre_cliente, email_cliente, telefono_cliente,
        direccion, barrio, ciudad, descripcion_lugar, metodo_pago, total
    ) VALUES (
        p_usuario_id, v_numero_factura, p_nombre_cliente, p_email_cliente, p_telefono_cliente,
        p_direccion, p_barrio, p_ciudad, p_descripcion_lugar, p_metodo_pago, p_total
    );
    
    SET p_pedido_id = LAST_INSERT_ID();
    SET p_numero_factura = v_numero_factura;
END //
DELIMITER ;

-- ============================================
-- TRIGGERS
-- ============================================

-- Trigger: Actualizar stock cuando se crea un detalle de pedido
DELIMITER //
CREATE TRIGGER tr_actualizar_stock_after_insert
AFTER INSERT ON detalle_pedidos
FOR EACH ROW
BEGIN
    IF NEW.producto_id IS NOT NULL THEN
        UPDATE productos 
        SET stock = stock - NEW.cantidad 
        WHERE id = NEW.producto_id;
    END IF;
END //
DELIMITER ;

-- ============================================
-- USUARIO ADMINISTRADOR POR DEFECTO
-- ============================================
-- Contraseña: Admin123! (encriptada con password_hash de PHP)
-- Para cambiar la contraseña, usa: password_hash('tu_contraseña', PASSWORD_DEFAULT)
-- Email: Yaspicks@gmail.com
INSERT INTO usuarios (nombre_completo, email, password, telefono, rol) VALUES
('Administrador', 'Yaspicks@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '3001234567', 'administrador');

-- ============================================
-- FIN DEL SCRIPT
-- ============================================
-- NOTAS:
-- 1. Ejecuta este script completo en phpMyAdmin
-- 2. La contraseña del admin por defecto es: Admin123!
-- 3. Cambia la contraseña del admin después del primer acceso
-- 4. Ajusta los productos según tus necesidades
-- ============================================

