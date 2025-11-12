-- ============================================
-- AGREGAR PRODUCTOS FALTANTES A LA BASE DE DATOS
-- Este script agrega todos los productos que están en la página de productos
-- pero que no están en la base de datos
-- ============================================

USE pickdigitaltech;

-- Verificar si ya existen y agregar solo los que no existen
-- Productos de Tecnología (10 productos)
INSERT IGNORE INTO productos (nombre, descripcion, precio, imagen, categoria, seccion, stock) VALUES
('Smartphone 4K', 'Smartphone de última generación con pantalla 4K, cámara profesional y batería de larga duración.', 600000, 'product1.jpg', 'Tecnología', 'Tecnología', 50),
('Tablet 10 pulgadas', 'Tablet de 10 pulgadas con pantalla HD, procesador potente y diseño ligero y elegante.', 350000, 'product2.jpg', 'Tecnología', 'Tecnología', 40),
('Smartwatch 2023', 'Reloj inteligente con monitoreo de salud, GPS integrado y resistencia al agua.', 250000, 'product3.jpg', 'Tecnología', 'Tecnología', 60),
('Consola de videojuegos', 'Consola de última generación con gráficos 4K, almacenamiento amplio y catálogo de juegos exclusivos.', 500000, 'product4.jpg', 'Tecnología', 'Tecnología', 30),
('Audífonos Bluetooth', 'Audífonos inalámbricos con cancelación de ruido, batería de 20 horas y calidad de sonido premium.', 120000, 'product5.jpg', 'Tecnología', 'Tecnología', 80),
('Cámara Digital 4K', 'Cámara digital profesional con grabación 4K, zoom óptico y estabilización de imagen.', 700000, 'product6.jpg', 'Tecnología', 'Tecnología', 25),
('Proyector LED Full HD', 'Proyector portátil con resolución Full HD, 3000 lúmenes y conectividad inalámbrica.', 450000, 'product7.jpg', 'Tecnología', 'Tecnología', 35),
('Teclado Mecánico Gaming', 'Teclado mecánico para gaming con retroiluminación RGB, switches mecánicos y diseño ergonómico.', 200000, 'product8.jpg', 'Tecnología', 'Tecnología', 45),
('Mouse Gamer RGB', 'Mouse gaming con sensor óptico de alta precisión, iluminación RGB y diseño ergonómico.', 90000, 'product9.jpg', 'Tecnología', 'Tecnología', 70),
('Disco Duro Externo 1TB', 'Disco duro externo portátil de 1TB, USB 3.0, diseño compacto y resistencia a golpes.', 180000, 'product10.jpg', 'Tecnología', 'Tecnología', 55),

-- Productos de Juguetes (10 productos)
('Robot Juguete Interactivo', 'Robot interactivo con inteligencia artificial, reconocimiento de voz y múltiples funciones educativas.', 150000, 'product11.jpg', 'Juguetes', 'Juguetes', 40),
('Juguete de Construcción', 'Set de construcción con múltiples piezas, compatible con otros sistemas y con guía de construcción.', 120000, 'product12.jpg', 'Juguetes', 'Juguetes', 50),
('Muñeca Interactiva', 'Muñeca interactiva que habla, canta y cuenta historias. Incluye accesorios y ropa intercambiable.', 80000, 'product13.jpg', 'Juguetes', 'Juguetes', 60),
('Juego de Mesa Familiar', 'Juego de mesa para toda la familia con múltiples modalidades y horas de diversión garantizada.', 50000, 'product14.jpg', 'Juguetes', 'Juguetes', 70),
('Set de Juguetes para Niños', 'Set completo de juguetes educativos para niños, incluye bloques, puzzles y figuras.', 70000, 'product15.jpg', 'Juguetes', 'Juguetes', 65),
('Pelota Interactiva para Perros', 'Pelota interactiva para perros con movimiento automático, luces LED y sonidos para entretenimiento.', 30000, 'product16.jpg', 'Juguetes', 'Juguetes', 80),
('Camión de Juguete Eléctrico', 'Camión de juguete eléctrico con control remoto, luces y sonidos, ideal para niños mayores de 3 años.', 250000, 'product17.jpg', 'Juguetes', 'Juguetes', 35),
('Set de Pintura para Niños', 'Set completo de pintura para niños con acuarelas, pinceles, lienzos y paleta de colores.', 40000, 'product18.jpg', 'Juguetes', 'Juguetes', 75),
('Pista de Carreras para Niños', 'Pista de carreras con múltiples vías, loops y accesorios. Incluye 2 carros de control remoto.', 90000, 'product19.jpg', 'Juguetes', 'Juguetes', 45),
('Juguete Musical para Bebés', 'Juguete musical para bebés con luces, sonidos suaves y texturas variadas para estimulación temprana.', 60000, 'product20.jpg', 'Juguetes', 'Juguetes', 55),

-- Productos de Belleza (10 productos)
('Set de Maquillaje Completo', 'Set completo de maquillaje profesional con sombras, labiales, base, corrector y todo lo necesario para un look perfecto.', 80000, 'product21.jpg', 'Belleza', 'Belleza', 50),
('Perfume Exquisito', 'Perfume de fragancia exclusiva y duradera, con notas florales y frutales. Presentación elegante de 100ml.', 150000, 'product22.jpg', 'Belleza', 'Belleza', 40),
('Crema Antiarrugas', 'Crema antiarrugas con ácido hialurónico y colágeno. Hidratación profunda y efecto reafirmante.', 45000, 'product23.jpg', 'Belleza', 'Belleza', 60),
('Secador de Cabello Profesional', 'Secador de cabello profesional con tecnología iónica, múltiples velocidades y temperatura ajustable.', 100000, 'product24.jpg', 'Belleza', 'Belleza', 45),
('Plancha para el Cabello', 'Plancha para el cabello profesional con placas de cerámica, temperatura ajustable y protección contra el calor.', 130000, 'product25.jpg', 'Belleza', 'Belleza', 50),
('Base de Maquillaje Profesional', 'Base de maquillaje profesional de larga duración, acabado natural y amplia gama de tonos disponibles.', 55000, 'product26.jpg', 'Belleza', 'Belleza', 55),
('Espejo con Luz LED', 'Espejo de aumento con luz LED ajustable, perfecto para maquillaje y cuidado personal. Incluye base estable.', 40000, 'product27.jpg', 'Belleza', 'Belleza', 70),
('Set de Cuidado Facial', 'Set completo de cuidado facial con limpiador, tónico, suero y crema hidratante. Piel radiante garantizada.', 60000, 'product28.jpg', 'Belleza', 'Belleza', 60),
('Mascarilla Facial Hidratante', 'Mascarilla facial hidratante con ingredientes naturales. Hidratación intensa y efecto inmediato.', 25000, 'product29.jpg', 'Belleza', 'Belleza', 80),
('Kit de Manicure y Pedicure', 'Kit completo de manicure y pedicure con todas las herramientas necesarias. Presentación elegante y organizada.', 35000, 'product30.jpg', 'Belleza', 'Belleza', 65);

-- ============================================
-- VERIFICACIÓN
-- ============================================
SELECT 
    categoria,
    COUNT(*) as total_productos,
    SUM(stock) as stock_total
FROM productos
GROUP BY categoria
ORDER BY categoria;


