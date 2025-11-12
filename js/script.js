/* ============================================
   ARCHIVO: script.js
   DESCRIPCIÓN: Script principal de JavaScript para Pick Digital Tech
   FUNCIONALIDADES:
   - Validación de formularios (login, registro)
   - Gestión del carrito de compras (localStorage)
   - Modal de detalles de productos
   - Contadores de productos y carrito
   - Event listeners para botones de productos
   - Toggle de visibilidad de contraseñas
   ============================================ */

// ============================================
// VALIDACIÓN DE FORMULARIOS
// ============================================

// Validación del formulario de registro al enviar
if (document.getElementById("register-form")) {
    document.getElementById("register-form").addEventListener("submit", function(event) {
    let email = document.getElementById("email").value; // Obtener el valor del correo electrónico
    let password = document.getElementById("password").value; // Obtener el valor de la contraseña
    let confirmPassword = document.getElementById("confirm-password").value; // Obtener el valor de la confirmación de la contraseña
    let phone = document.getElementById("phone").value; // Obtener el valor del teléfono
    
    // Expresiones regulares para validar
    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|co)$/; // Expresión regular para validar el formato del correo
    let phonePattern = /^\d+$/; // Expresión regular para validar que el teléfono contenga solo números
    let passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/; // Expresión regular para validar la seguridad de la contraseña

    // Validación de correo electrónico
    if (!email.match(emailPattern)) { // Verificar si el correo coincide con el patrón
        alert("Por favor ingresa un correo electrónico válido."); // Alerta si el correo no es válido
        event.preventDefault(); // Previene el envío del formulario
        return; // Sale de la función si el correo no es válido
    }

    // Validación del número de teléfono (solo números)
    if (phone && !phone.match(phonePattern)) { // Si el teléfono es proporcionado y no contiene solo números
        alert("El número de teléfono debe contener solo números."); // Alerta si el número no es válido
        event.preventDefault(); // Previene el envío del formulario
        return; // Sale de la función si el número no es válido
    }

    // Validación de la contraseña
    if (password !== confirmPassword) { // Verificar si la contraseña no coincide con la confirmación
        alert("Las contraseñas no coinciden."); // Alerta si las contraseñas no coinciden
        event.preventDefault(); // Previene el envío del formulario
        return; // Sale de la función si las contraseñas no coinciden
    }

    // Validación de la contraseña segura
    if (!password.match(passwordPattern)) { // Verificar si la contraseña cumple con los requisitos de seguridad
        alert("La contraseña debe tener al menos 8 caracteres, una letra mayúscula, un número y un carácter especial (@, $, !, %, etc.)"); // Alerta si la contraseña no es segura
        event.preventDefault(); // Previene el envío del formulario
        return; // Sale de la función si la contraseña no es segura
    }
    });
}

// Mostrar/ocultar contraseñas
document.addEventListener('DOMContentLoaded', function() {
    // Toggle para campo de contraseña principal
    const togglePasswordBtn = document.getElementById("toggle-password");
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener("click", function() {
            const passwordField = document.getElementById("password");
            if (passwordField) {
                const type = passwordField.type === "password" ? "text" : "password";
                passwordField.type = type;
                
                // Actualizar icono SVG
                const svg = this.querySelector('svg');
                if (svg) {
                    if (type === "text") {
                        // Icono de ojo cerrado (ocultar)
                        svg.innerHTML = '<path d="M12 7C14.76 7 17 9.24 17 12C17 12.65 16.87 13.26 16.64 13.82L19.56 16.74C21.07 15.49 22.26 13.86 23.01 12C21.27 7.61 17 4.5 12 4.5C10.6 4.5 9.26 4.75 8 5.2L10.17 7.37C10.74 7.13 11.35 7 12 7ZM2 4.27L4.28 6.55L4.73 7C3.08 8.3 1.78 10.02 1 12C2.73 16.39 7 19.5 12 19.5C13.55 19.5 15.03 19.2 16.38 18.66L16.8 19.08L19.73 22L21 20.73L3.27 3L2 4.27ZM7.53 9.8L9.08 11.35C9.03 11.56 9 11.77 9 12C9 13.66 10.34 15 12 15C12.23 15 12.44 14.97 12.65 14.92L14.2 16.47C13.53 16.8 12.79 17 12 17C9.24 17 7 14.76 7 12C7 11.21 7.2 10.47 7.53 9.8ZM11.84 9.02L14.99 12.17L15.01 12.01C15.01 10.35 13.67 9.01 12.01 9.01L11.84 9.02Z" fill="#666"/>';
                    } else {
                        // Icono de ojo abierto (mostrar)
                        svg.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7S17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15S15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#666"/>';
                    }
                }
            }
        });
    }
    
    // Toggle para campo de confirmación de contraseña
    const toggleConfirmPasswordBtn = document.getElementById("toggle-confirm-password");
    if (toggleConfirmPasswordBtn) {
        toggleConfirmPasswordBtn.addEventListener("click", function() {
            const confirmPasswordField = document.getElementById("confirm-password");
            if (confirmPasswordField) {
                const type = confirmPasswordField.type === "password" ? "text" : "password";
                confirmPasswordField.type = type;
                
                // Actualizar icono SVG
                const svg = this.querySelector('svg');
                if (svg) {
                    if (type === "text") {
                        // Icono de ojo cerrado (ocultar)
                        svg.innerHTML = '<path d="M12 7C14.76 7 17 9.24 17 12C17 12.65 16.87 13.26 16.64 13.82L19.56 16.74C21.07 15.49 22.26 13.86 23.01 12C21.27 7.61 17 4.5 12 4.5C10.6 4.5 9.26 4.75 8 5.2L10.17 7.37C10.74 7.13 11.35 7 12 7ZM2 4.27L4.28 6.55L4.73 7C3.08 8.3 1.78 10.02 1 12C2.73 16.39 7 19.5 12 19.5C13.55 19.5 15.03 19.2 16.38 18.66L16.8 19.08L19.73 22L21 20.73L3.27 3L2 4.27ZM7.53 9.8L9.08 11.35C9.03 11.56 9 11.77 9 12C9 13.66 10.34 15 12 15C12.23 15 12.44 14.97 12.65 14.92L14.2 16.47C13.53 16.8 12.79 17 12 17C9.24 17 7 14.76 7 12C7 11.21 7.2 10.47 7.53 9.8ZM11.84 9.02L14.99 12.17L15.01 12.01C15.01 10.35 13.67 9.01 12.01 9.01L11.84 9.02Z" fill="#666"/>';
                    } else {
                        // Icono de ojo abierto (mostrar)
                        svg.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7S17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15S15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#666"/>';
                    }
                }
            }
        });
    }
    
    // Validación de confirmación de contraseña en registro
    const passwordField = document.getElementById("password");
    const confirmPasswordField = document.getElementById("confirm-password");
    if (passwordField && confirmPasswordField) {
        confirmPasswordField.addEventListener("input", function() {
            if (this.value !== passwordField.value) {
                this.setCustomValidity("Las contraseñas no coinciden");
            } else {
                this.setCustomValidity("");
            }
        });
    }
});

// Evento hover en las tarjetas de productos
document.addEventListener('DOMContentLoaded', function() {
    let productCards = document.querySelectorAll('.product-card'); // Obtener todas las tarjetas de productos
    productCards.forEach(function(card) { // Iterar sobre cada tarjeta
        card.addEventListener("mouseover", function() { // Evento al pasar el ratón sobre la tarjeta
            card.style.transform = "scale(1.05)"; // Agrandar la tarjeta ligeramente
            card.style.boxShadow = "0 4px 20px rgba(0, 0, 0, 0.2)"; // Añadir sombra a la tarjeta
        });
        card.addEventListener("mouseout", function() { // Evento cuando el ratón sale de la tarjeta
            card.style.transform = "scale(1)"; // Restaurar el tamaño original de la tarjeta
            card.style.boxShadow = "0 2px 15px rgba(0, 0, 0, 0.1)"; // Restaurar la sombra original de la tarjeta
        });
    });
});

// Validación en tiempo real (se aplica conforme el usuario llena los campos)
if (document.getElementById("email")) {
    document.getElementById("email").addEventListener("input", function(event) {
    let email = event.target.value; // Obtener el valor del correo del evento
    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|co)$/; // Expresión regular para el correo
    let emailInput = document.getElementById("email"); // Obtener el campo de correo
    
    // Verificar si el correo es válido
    if (!email.match(emailPattern)) { // Si el correo no coincide con el patrón
        emailInput.setCustomValidity("El correo debe tener formato válido y finalizar en .com o .co"); // Establecer el mensaje de error personalizado
    } else {
        emailInput.setCustomValidity(""); // Si el correo es válido, eliminar cualquier mensaje de error
    }
    });
}

// Validación del número de teléfono en tiempo real
if (document.getElementById("phone")) {
    document.getElementById("phone").addEventListener("input", function(event) {
        let phone = event.target.value; // Obtener el valor del teléfono del evento
        let phonePattern = /^\d+$/; // Expresión regular para validar solo números en el teléfono
        let phoneInput = document.getElementById("phone"); // Obtener el campo de teléfono
        
        // Verificar si el número de teléfono tiene solo números
        if (phone && !phone.match(phonePattern)) { // Si el teléfono tiene caracteres no numéricos
            phoneInput.setCustomValidity("El número de teléfono debe contener solo números."); // Establecer el mensaje de error
        } else {
            phoneInput.setCustomValidity(""); // Si el teléfono es válido, eliminar cualquier mensaje de error
        }
    });
}

// ============ FUNCIONALIDAD DEL CARRITO ============

// Verificar si localStorage está disponible
function isLocalStorageAvailable() {
    try {
        const test = '__localStorage_test__';
        localStorage.setItem(test, test);
        localStorage.removeItem(test);
        return true;
    } catch (e) {
        console.warn('localStorage no está disponible, usando almacenamiento alternativo');
        return false;
    }
}

// Almacenamiento alternativo si localStorage no está disponible
let cartStorage = [];
if (!isLocalStorageAvailable()) {
    console.warn('localStorage no disponible. El carrito se perderá al recargar la página.');
}

// Obtener productos del carrito desde localStorage
function getCart() {
    try {
        if (isLocalStorageAvailable()) {
            let cart = localStorage.getItem('cart');
            return cart ? JSON.parse(cart) : [];
        } else {
            return cartStorage;
        }
    } catch (error) {
        console.error('Error al obtener el carrito:', error);
        return [];
    }
}

// ============================================
// FUNCIÓN: Guardar productos en el carrito en localStorage
// DESCRIPCIÓN: Guarda el carrito en localStorage o en memoria si no está disponible
// PARÁMETROS: cart (array) - Array de productos en el carrito
// ============================================
function saveCart(cart) {
    try { // Intentar guardar el carrito
        if (isLocalStorageAvailable()) { // Verificar si localStorage está disponible
            localStorage.setItem('cart', JSON.stringify(cart)); // Guardar el carrito como JSON en localStorage
            console.log('Carrito guardado en localStorage'); // Mensaje de confirmación en consola
        } else { // Si localStorage no está disponible
            cartStorage = cart; // Guardar el carrito en una variable global (se perderá al recargar)
            console.log('Carrito guardado en memoria (se perderá al recargar)'); // Mensaje de advertencia
        }
    } catch (error) { // Capturar cualquier error
        console.error('Error al guardar el carrito:', error); // Mostrar error en consola
        alert('Error al guardar el carrito. Por favor verifica que las cookies estén habilitadas.'); // Mostrar alerta al usuario
    }
}

// ============================================
// FUNCIÓN: Agregar producto al carrito
// DESCRIPCIÓN: Agrega un producto al carrito o incrementa su cantidad si ya existe
// PARÁMETROS: product (objeto) - Objeto con información del producto (id, name, price, image, description)
// ============================================
function addToCart(product) {
    console.log('Función addToCart llamada con:', product); // Registrar en consola el producto recibido
    
    // Validar que el producto tenga los campos necesarios
    if (!product || !product.name || !product.price) {
        console.error('Producto inválido:', product); // Mostrar error en consola
        alert('Error al agregar el producto. Por favor intenta de nuevo.'); // Mostrar alerta al usuario
        return; // Salir de la función si el producto es inválido
    }
    
    try { // Intentar agregar el producto al carrito
        let cart = getCart(); // Obtener el carrito actual desde localStorage
        console.log('Carrito actual:', cart); // Mostrar el carrito actual en consola
        
        // Buscar si el producto ya existe en el carrito
        let existingProduct = cart.find(item => item.id === product.id);
        
        if (existingProduct) { // Si el producto ya está en el carrito
            existingProduct.quantity += 1; // Incrementar la cantidad en 1
            console.log('Producto existente, cantidad aumentada a:', existingProduct.quantity); // Mostrar mensaje en consola
        } else { // Si el producto no está en el carrito
            product.quantity = 1; // Establecer cantidad inicial en 1
            cart.push(product); // Agregar el producto al array del carrito
            console.log('Nuevo producto agregado al carrito'); // Mostrar mensaje en consola
        }
        
        saveCart(cart); // Guardar el carrito actualizado en localStorage
        console.log('Carrito guardado:', cart); // Mostrar el carrito guardado en consola
        
        showNotification('Producto agregado al carrito'); // Mostrar notificación al usuario
        
        // Actualizar contador del carrito
        updateCartCounter(); // Actualizar el número que aparece en el icono del carrito
        
        // Actualizar contador en el producto
        updateProductCounter(product.id); // Actualizar el contador en la tarjeta del producto
    } catch (error) { // Capturar cualquier error
        console.error('Error al agregar al carrito:', error); // Mostrar error en consola
        alert('Error al agregar el producto al carrito. Por favor intenta de nuevo.'); // Mostrar alerta al usuario
    }
}

// ============================================
// FUNCIÓN: Obtener información del producto desde la tarjeta
// DESCRIPCIÓN: Extrae los datos del producto desde los elementos HTML de la tarjeta
// PARÁMETROS: card (elemento DOM) - Elemento HTML de la tarjeta del producto
// RETORNA: objeto|null - Objeto con datos del producto o null si hay error
// ============================================
function getProductFromCard(card) {
    try { // Intentar obtener los datos del producto
        // Primero intentar obtener datos de atributos data-* (más confiable)
        let btn = card.querySelector('.add-to-cart-btn, .details-btn'); // Buscar botón de agregar o detalles
        if (btn && btn.dataset.productId) { // Si existe el botón y tiene atributo data-product-id
            let product = { // Crear objeto con los datos del producto
                id: btn.dataset.productId, // ID del producto desde data-product-id
                name: btn.dataset.productName || '', // Nombre del producto (cadena vacía si no existe)
                price: parseFloat(btn.dataset.productPrice || 0), // Precio convertido a número (0 si no existe)
                image: btn.dataset.productImage || '', // Ruta de la imagen (cadena vacía si no existe)
                description: btn.dataset.productDescription || getProductDescription(btn.dataset.productName || '') // Descripción desde data-* o función getProductDescription
            };
            console.log('Producto obtenido desde data-*:', product); // Mostrar producto en consola
            return product; // Retornar el producto
        }
        
        // Fallback: obtener datos desde elementos HTML (si no hay atributos data-*)
        let img = card.querySelector('img'); // Buscar elemento de imagen
        let nameElement = card.querySelector('p'); // Buscar elemento de párrafo (nombre del producto)
        let priceElement = card.querySelector('span'); // Buscar elemento span (precio)
        
        console.log('Elementos encontrados:', {
            img: img ? 'Sí' : 'No',
            nameElement: nameElement ? nameElement.textContent : 'No',
            priceElement: priceElement ? priceElement.textContent : 'No'
        });
        
        if (!nameElement || !priceElement) {
            console.error('No se encontraron elementos de producto en la tarjeta');
            return null;
        }
        
        let name = nameElement.textContent.trim();
        let priceText = priceElement.textContent.trim();
        let price = parseInt(priceText.replace(/[^0-9]/g, ''));
        let id = card.id || name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
        
        // Obtener la ruta de la imagen
        let imageSrc = '';
        if (img) {
            // Intentar obtener la ruta completa
            imageSrc = img.src || img.getAttribute('src') || '';
            
            // Si estamos en un servidor HTTP, usar la ruta relativa tal cual
            if (imageSrc && !imageSrc.startsWith('http') && !imageSrc.startsWith('data:')) {
                // Si es una ruta relativa, mantenerla así
                imageSrc = img.getAttribute('src') || img.src;
            }
            
            console.log('Imagen encontrada:', imageSrc);
        } else {
            console.warn('No se encontró imagen en el producto');
        }
        
        let product = {
            id: id,
            name: name,
            price: price,
            image: imageSrc,
            description: getProductDescription(name)
        };
        
        console.log('Producto obtenido completo:', product);
        return product;
    } catch (error) {
        console.error('Error al obtener información del producto:', error);
        return null;
    }
}

// Obtener descripción del producto (puedes personalizar esto)
function getProductDescription(name) {
    const descriptions = {
        'Rizadora Ondas De Sirena WAER': 'Rizadora profesional para crear ondas de sirena perfectas. Incluye diferentes accesorios y temperatura ajustable.',
        'Irrigador Oral Portátil': 'Irrigador dental portátil con tecnología de agua a presión. Ideal para una limpieza dental completa y saludable.',
        'Combo Waer Aguacate 2 en 1': 'Combo especial de productos de belleza con base de aguacate. Hidratación y cuidado intensivo.',
        'AirPods Max Inmantadas': 'Audífonos inalámbricos de alta calidad con cancelación de ruido activa. Sonido premium y comodidad superior.',
        'AirPods Max Inman1tadas': 'Audífonos inalámbricos de alta calidad con cancelación de ruido activa. Sonido premium y comodidad superior.',
        'AirPods Serie 4 Alta Calidad': 'Audífonos inalámbricos de última generación con excelente calidad de sonido y batería de larga duración.',
        'Hidrolavadora 6 Chorros Portátil': 'Hidrolavadora potente y portátil con 6 chorros ajustables. Perfecta para limpieza profunda en exteriores.',
        'Watch Onn Original Streaming': 'Reloj inteligente con funciones de streaming y conectividad. Ideal para deportistas y personas activas.',
        'Smartphone 4K': 'Smartphone de última generación con pantalla 4K, cámara profesional y rendimiento excepcional.',
        'Tablet 10 pulgadas': 'Tablet de 10 pulgadas con pantalla HD, perfecta para trabajo, entretenimiento y productividad.',
        'Smartwatch 2023': 'Reloj inteligente con seguimiento de actividad, notificaciones y conectividad completa.',
        'Consola de videojuegos': 'Consola de última generación con gráficos de alta calidad y biblioteca de juegos extensa.',
        'Audífonos Bluetooth': 'Audífonos inalámbricos con cancelación de ruido y excelente calidad de sonido.',
        'Cámara Digital 4K': 'Cámara digital profesional con grabación 4K y múltiples funciones avanzadas.',
        'Proyector LED Full HD': 'Proyector LED con resolución Full HD, ideal para cine en casa y presentaciones.',
        'Teclado Mecánico Gaming': 'Teclado mecánico diseñado para gamers con retroiluminación RGB y switches de alta calidad.',
        'Mouse Gamer RGB': 'Mouse gaming con iluminación RGB, sensor de alta precisión y diseño ergonómico.',
        'Disco Duro Externo 1TB': 'Disco duro externo de 1TB con conexión USB 3.0, perfecto para respaldo y almacenamiento.',
        'Robot Juguete Interactivo': 'Robot interactivo con múltiples funciones y sensores, ideal para niños y adultos.',
        'Juguete de Construcción': 'Set de construcción con múltiples piezas para desarrollar creatividad y habilidades motoras.',
        'Muñeca Interactiva': 'Muñeca interactiva con múltiples funciones y accesorios, perfecta para niños.',
        'Juego de Mesa Familiar': 'Juego de mesa para toda la familia, con múltiples modalidades y horas de diversión.',
        'Set de Juguetes para Niños': 'Set completo de juguetes educativos y divertidos para niños de todas las edades.',
        'Pelota Interactiva para Perros': 'Pelota interactiva para perros con tecnología de movimiento automático.',
        'Camión de Juguete Eléctrico': 'Camión de juguete eléctrico con control remoto y múltiples funciones.',
        'Set de Pintura para Niños': 'Set completo de pinturas y accesorios para desarrollar la creatividad artística.',
        'Pista de Carreras para Niños': 'Pista de carreras completa con coches y accesorios para horas de diversión.',
        'Juguete Musical para Bebés': 'Juguete musical educativo con luces y sonidos para estimular a los bebés.',
        'Set de Maquillaje Completo': 'Set completo de maquillaje profesional con múltiples productos y accesorios.',
        'Perfume Exquisito': 'Perfume de alta calidad con fragancia duradera y elegante, perfecto para ocasiones especiales.',
        'Crema Antiarrugas': 'Crema antiarrugas con ingredientes naturales y tecnología avanzada para el cuidado facial.',
        'Secador de Cabello Profesional': 'Secador de cabello profesional con tecnología iónica y múltiples configuraciones.',
        'Plancha para el Cabello': 'Plancha para el cabello con tecnología cerámica y temperatura ajustable.',
        'Base de Maquillaje Profesional': 'Base de maquillaje profesional de larga duración con acabado natural.',
        'Espejo con Luz LED': 'Espejo con iluminación LED ajustable, perfecto para aplicar maquillaje con precisión.',
        'Set de Cuidado Facial': 'Set completo de productos para el cuidado facial con ingredientes naturales.',
        'Mascarilla Facial Hidratante': 'Mascarilla facial hidratante con ingredientes naturales para una piel radiante.',
        'Kit de Manicure y Pedicure': 'Kit completo de manicure y pedicure con todas las herramientas necesarias.'
    };
    
    return descriptions[name] || 'Producto de alta calidad con excelente diseño y funcionalidad. Perfecto para satisfacer tus necesidades.';
}

// Mostrar notificación
function showNotification(message) {
    let notification = document.getElementById('notification');
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'notification';
        notification.className = 'notification';
        document.body.appendChild(notification);
    }
    notification.textContent = message;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// ============ FUNCIONALIDAD DEL MODAL ============

// Crear modal de detalles
function createModal() {
    if (document.getElementById('product-modal')) return;
    
    let modal = document.createElement('div');
    modal.id = 'product-modal';
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-header">
                <img id="modal-image" src="" alt="Producto">
                <div class="modal-header-info">
                    <h2 id="modal-name"></h2>
                    <p class="modal-price" id="modal-price"></p>
                </div>
            </div>
            <div class="modal-body">
                <h3>Descripción</h3>
                <p id="modal-description"></p>
                <h3>Características</h3>
                <ul id="modal-features"></ul>
                <!-- Controles de cantidad desde el carrito -->
                <div id="modal-cart-controls" style="display: none; margin-top: 20px; padding-top: 20px; border-top: 2px solid #eee;">
                    <h3 style="color: #6c9fd5; margin-bottom: 15px;">Cantidad en el carrito</h3>
                    <div style="display: flex; align-items: center; gap: 15px; justify-content: center;">
                        <button class="quantity-btn" id="modal-decrease-btn" style="width: 40px; height: 40px;">-</button>
                        <span id="modal-quantity" style="font-size: 20px; font-weight: bold; min-width: 30px; text-align: center;">1</span>
                        <button class="quantity-btn" id="modal-increase-btn" style="width: 40px; height: 40px;">+</button>
                    </div>
                    <div style="margin-top: 15px; text-align: center;">
                        <button class="remove-btn" id="modal-remove-btn" style="width: auto; padding: 10px 20px;">Eliminar del Carrito</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="add-to-cart-btn" id="modal-add-to-cart">Agregar al Carrito</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Event listeners del modal
    let closeBtn = modal.querySelector('.close-modal');
    closeBtn.addEventListener('click', closeModal);
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
    
    // Botón agregar desde el modal
    modal.querySelector('#modal-add-to-cart').addEventListener('click', function() {
        let product = {
            id: modal.dataset.productId,
            name: document.getElementById('modal-name').textContent,
            price: parseInt(modal.dataset.productPrice),
            image: document.getElementById('modal-image').src,
            description: document.getElementById('modal-description').textContent
        };
        addToCart(product);
        closeModal();
    });
    
    // Botones de cantidad desde el modal
    modal.querySelector('#modal-increase-btn').addEventListener('click', function() {
        let cartIndex = parseInt(modal.dataset.cartIndex);
        if (!isNaN(cartIndex)) {
            increaseQuantity(cartIndex);
            updateModalCartInfo(modal);
        }
    });
    
    modal.querySelector('#modal-decrease-btn').addEventListener('click', function() {
        let cartIndex = parseInt(modal.dataset.cartIndex);
        if (!isNaN(cartIndex)) {
            decreaseQuantity(cartIndex);
            updateModalCartInfo(modal);
        }
    });
    
    // Botón eliminar desde el modal
    modal.querySelector('#modal-remove-btn').addEventListener('click', function() {
        let cartIndex = parseInt(modal.dataset.cartIndex);
        if (!isNaN(cartIndex)) {
            if (confirm('¿Estás seguro de que deseas eliminar este producto del carrito?')) {
                // Obtener el ID del producto antes de eliminarlo
                let cart = getCart();
                let productId = cart[cartIndex] ? cart[cartIndex].id : null;
                
                removeFromCart(cartIndex);
                closeModal();
                
                // Forzar actualización de contadores después de cerrar el modal
                // Usar un timeout más largo para asegurar que el DOM se actualice
                setTimeout(function() {
                    updateCartCounter();
                    // Si tenemos el ID del producto, actualizarlo específicamente
                    if (productId) {
                        updateProductCounter(productId);
                    }
                    // Actualizar todos los contadores para asegurar sincronización
                    updateAllProductCounters();
                }, 200);
            }
        }
    });
}

// Actualizar información del carrito en el modal
function updateModalCartInfo(modal) {
    let cartIndex = parseInt(modal.dataset.cartIndex);
    if (!isNaN(cartIndex)) {
        let cart = getCart();
        if (cart[cartIndex]) {
            let item = cart[cartIndex];
            document.getElementById('modal-quantity').textContent = item.quantity;
            
            // Si la cantidad llega a 0, cerrar el modal
            if (item.quantity <= 0) {
                closeModal();
                // Recargar el carrito si estamos en la página del carrito
                if (window.location.pathname.includes('carrito.html') || window.location.pathname.includes('carrito.php') || window.location.href.includes('carrito.html') || window.location.href.includes('carrito.php') || window.location.pathname.includes('php/carrito.php') || window.location.href.includes('php/carrito.php')) {
                    loadCart();
                }
                return;
            }
            
            // Actualizar contadores
            updateCartCounter();
            updateProductCounter(item.id);
            
            // Si estamos en la página del carrito, recargar la vista
            if (window.location.pathname.includes('carrito.html') || window.location.href.includes('carrito.html') || window.location.pathname.includes('carrito.php') || window.location.href.includes('carrito.php') || window.location.pathname.includes('php/carrito.php') || window.location.href.includes('php/carrito.php')) {
                loadCart();
            }
        }
    }
}

// Mostrar modal con detalles del producto
function showProductModal(product, fromCart = false, cartIndex = null) {
    if (!product || !product.name || !product.price) {
        console.error('Producto inválido:', product);
        alert('Error al mostrar los detalles del producto. Por favor intenta de nuevo.');
        return;
    }
    
    try {
        createModal();
        let modal = document.getElementById('product-modal');
        
        if (!modal) {
            console.error('No se pudo crear el modal');
            return;
        }
        
        document.getElementById('modal-image').src = product.image || '';
        document.getElementById('modal-name').textContent = product.name;
        document.getElementById('modal-price').textContent = `$${product.price.toLocaleString('es-CO')}`;
        document.getElementById('modal-description').textContent = product.description || 'Sin descripción disponible';
        
        // Características del producto
        let features = [
            'Garantía de calidad',
            'Envío gratis',
            'Pago seguro',
            'Devolución sin problemas'
        ];
        
        let featuresList = document.getElementById('modal-features');
        if (featuresList) {
            featuresList.innerHTML = features.map(f => `<li>${f}</li>`).join('');
        }
        
        modal.dataset.productId = product.id;
        modal.dataset.productPrice = product.price;
        
        // Verificar si el producto ya está en el carrito
        let cart = getCart();
        let productInCart = null;
        let productCartIndex = null;
        
        // Si no viene del carrito, buscar el producto en el carrito
        if (!fromCart || cartIndex === null) {
            productCartIndex = cart.findIndex(item => item.id === product.id);
            if (productCartIndex !== -1) {
                productInCart = cart[productCartIndex];
            }
        } else {
            // Si viene del carrito, usar el índice proporcionado
            productCartIndex = cartIndex;
            if (cart[productCartIndex]) {
                productInCart = cart[productCartIndex];
            }
        }
        
        // Controles del modal
        let cartControls = document.getElementById('modal-cart-controls');
        let addToCartBtn = document.getElementById('modal-add-to-cart');
        
        // Si el producto está en el carrito, mostrar controles de cantidad
        if (productInCart && productCartIndex !== null && productCartIndex !== -1) {
            // Mostrar controles del carrito
            cartControls.style.display = 'block';
            addToCartBtn.style.display = 'none';
            
            modal.dataset.cartIndex = productCartIndex;
            document.getElementById('modal-quantity').textContent = productInCart.quantity;
        } else {
            // Ocultar controles del carrito, mostrar botón agregar
            cartControls.style.display = 'none';
            addToCartBtn.style.display = 'inline-block';
            modal.dataset.cartIndex = '';
        }
        
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Error al mostrar el modal:', error);
        alert('Error al mostrar los detalles del producto.');
    }
}

// Cerrar modal
function closeModal() {
    let modal = document.getElementById('product-modal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
}

// ============ EVENT LISTENERS PARA BOTONES ============

// Usar delegación de eventos para mayor confiabilidad
function initializeEventListeners() {
    console.log('Inicializando event listeners...');
    
    // Usar delegación de eventos en el documento
    document.addEventListener('click', function(e) {
        // Verificar si el click fue en un botón de agregar
        if (e.target.classList.contains('add-to-cart-btn') || e.target.closest('.add-to-cart-btn')) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Click detectado en botón Agregar');
            
            let button = e.target.classList.contains('add-to-cart-btn') ? e.target : e.target.closest('.add-to-cart-btn');
            let productCard = button.closest('.product-card');
            
            if (!productCard) {
                console.error('No se encontró la tarjeta del producto');
                alert('Error: No se pudo encontrar la información del producto');
                return;
            }
            
            let product = getProductFromCard(productCard);
            console.log('Producto obtenido:', product);
            
            if (product && product.name && product.price) {
                console.log('Agregando producto al carrito:', product);
                addToCart(product);
            } else {
                console.error('Producto inválido:', product);
                alert('Error al obtener la información del producto. Por favor intenta de nuevo.');
            }
        }
        
        // Verificar si el click fue en un botón de detalles
        if (e.target.classList.contains('details-btn') || e.target.closest('.details-btn')) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Click detectado en botón Detalles');
            
            let button = e.target.classList.contains('details-btn') ? e.target : e.target.closest('.details-btn');
            let productCard = button.closest('.product-card');
            
            if (!productCard) {
                console.error('No se encontró la tarjeta del producto');
                alert('Error: No se pudo encontrar la información del producto');
                return;
            }
            
            let product = getProductFromCard(productCard);
            console.log('Producto para detalles:', product);
            
            if (product && product.name && product.price) {
                console.log('Mostrando detalles del producto:', product);
                showProductModal(product);
            } else {
                console.error('Producto inválido:', product);
                alert('Error al obtener la información del producto. Por favor intenta de nuevo.');
            }
        }
    });
    
    // También agregar listeners directos como respaldo
    setTimeout(function() {
        let addButtons = document.querySelectorAll('.add-to-cart-btn');
        let detailsButtons = document.querySelectorAll('.details-btn');
        
        console.log('Botones encontrados - Agregar:', addButtons.length, 'Detalles:', detailsButtons.length);
        
        addButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Click directo en botón Agregar');
                
                let productCard = button.closest('.product-card');
                if (productCard) {
                    let product = getProductFromCard(productCard);
                    if (product && product.name && product.price) {
                        addToCart(product);
                    }
                }
            });
        });
        
        detailsButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Click directo en botón Detalles');
                
                let productCard = button.closest('.product-card');
                if (productCard) {
                    let product = getProductFromCard(productCard);
                    if (product && product.name && product.price) {
                        showProductModal(product);
                    }
                }
            });
        });
        
        console.log('Event listeners directos agregados');
    }, 100);
    
    console.log('Event listeners inicializados correctamente');
}

// Actualizar contador del carrito en el header
function updateCartCounter() {
    let cart = getCart();
    let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    // Buscar o crear el contador del carrito
    let cartBtn = document.querySelector('.cart-btn');
    if (cartBtn) {
        let counter = cartBtn.querySelector('.cart-counter');
        if (!counter) {
            counter = document.createElement('span');
            counter.className = 'cart-counter';
            cartBtn.appendChild(counter);
        }
        
        if (totalItems > 0) {
            counter.textContent = totalItems;
            counter.style.display = 'flex';
        } else {
            counter.style.display = 'none';
        }
    }
}

// Actualizar contador en cada producto
function updateProductCounter(productId) {
    let cart = getCart();
    let product = cart.find(item => item.id === productId);
    let quantity = product ? product.quantity : 0;
    
    // Buscar todas las tarjetas de producto con este ID
    let productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        let cardId = card.id || '';
        let cardName = card.querySelector('p')?.textContent.trim() || '';
        
        // Buscar botón con data-product-id para identificar el producto
        let btn = card.querySelector('.add-to-cart-btn, .details-btn');
        let btnProductId = btn && btn.dataset.productId ? btn.dataset.productId : null;
        
        // Verificar si es el mismo producto (por ID de tarjeta, nombre, o data-product-id)
        let isMatch = false;
        if (btnProductId && btnProductId === String(productId)) {
            isMatch = true;
        } else if (cardId === String(productId)) {
            isMatch = true;
        } else if (product && cardName === product.name) {
            isMatch = true;
        } else if (!product && cardId === String(productId)) {
            // Si el producto no está en el carrito pero el ID coincide, también es un match
            isMatch = true;
        }
        
        if (isMatch) {
            // Buscar o crear el contador del producto
            let counter = card.querySelector('.product-counter');
            if (!counter) {
                counter = document.createElement('span');
                counter.className = 'product-counter';
                counter.id = 'counter-' + productId;
                
                // Agregar el contador a la tarjeta
                let productButtons = card.querySelector('.product-buttons');
                if (productButtons) {
                    productButtons.appendChild(counter);
                }
            }
            
            if (quantity > 0) {
                counter.textContent = quantity;
                counter.style.display = 'flex';
            } else {
                counter.style.display = 'none';
                counter.textContent = '';
            }
        }
    });
    
    // También buscar contadores por ID directo (por si tienen id="counter-{productId}")
    let counterById = document.getElementById('counter-' + productId);
    if (counterById) {
        if (quantity > 0) {
            counterById.textContent = quantity;
            counterById.style.display = 'flex';
        } else {
            counterById.style.display = 'none';
            counterById.textContent = '';
        }
    }
}

// Actualizar todos los contadores de productos
function updateAllProductCounters() {
    let cart = getCart();
    let cartProductIds = cart.map(item => item.id); // Obtener todos los IDs de productos en el carrito
    
    // Actualizar contadores de productos que están en el carrito
    cart.forEach(item => {
        updateProductCounter(item.id);
    });
    
    // Ocultar contadores de productos que ya no están en el carrito
    // Buscar todos los contadores de productos en la página
    let allCounters = document.querySelectorAll('.product-counter');
    allCounters.forEach(counter => {
        // Intentar encontrar el ID del producto asociado a este contador
        let productCard = counter.closest('.product-card');
        if (productCard) {
            // Buscar el botón con data-product-id
            let btn = productCard.querySelector('.add-to-cart-btn, .details-btn');
            if (btn && btn.dataset.productId) {
                let productId = btn.dataset.productId;
                // Si el producto no está en el carrito, ocultar el contador
                if (!cartProductIds.includes(productId)) {
                    counter.style.display = 'none';
                    counter.textContent = '';
                }
            } else {
                // Si no hay data-product-id, intentar por ID de la tarjeta o nombre
                let cardId = productCard.id || '';
                let cardName = productCard.querySelector('p')?.textContent.trim() || '';
                // Si no encontramos el producto en el carrito, ocultar el contador
                let foundInCart = cart.some(item => item.id === cardId || item.name === cardName);
                if (!foundInCart) {
                    counter.style.display = 'none';
                    counter.textContent = '';
                }
            }
        }
    });
}

// Esperar a que el DOM esté cargado
function init() {
    console.log('Inicializando aplicación...');
    console.log('localStorage disponible:', isLocalStorageAvailable());
    
    initializeEventListeners();
    
    // Verificar que los botones existan
    const addButtons = document.querySelectorAll('.add-to-cart-btn');
    const detailsButtons = document.querySelectorAll('.details-btn');
    console.log('Botones encontrados - Agregar:', addButtons.length, 'Detalles:', detailsButtons.length);
    
    // Actualizar contador del carrito
    updateCartCounter();
    
    // Actualizar contadores de productos
    updateAllProductCounters();
    
    // Cargar carrito si estamos en la página del carrito
    if (window.location.pathname.includes('carrito.html') || window.location.href.includes('carrito.html')) {
        loadCart();
    }
    
    console.log('Aplicación inicializada correctamente');
}

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    // El DOM ya está cargado
    init();
}

// ============ FUNCIONALIDAD DE LA PÁGINA DEL CARRITO ============

// Cargar y mostrar productos del carrito
function loadCart() {
    console.log('Cargando carrito...');
    let cart = getCart();
    console.log('Productos en el carrito:', cart);
    
    let cartItemsContainer = document.getElementById('cart-items');
    let totalElement = document.getElementById('total');
    
    if (!cartItemsContainer) {
        console.error('No se encontró el contenedor del carrito (cart-items)');
        return;
    }
    
    if (!cart || cart.length === 0) {
        console.log('El carrito está vacío');
        
        // Eliminar el botón "Seguir comprando" si existe
        let existingContinueBtn = document.querySelector('.continue-shopping-container');
        if (existingContinueBtn) {
            existingContinueBtn.remove();
        }
        
        cartItemsContainer.innerHTML = `
            <div class="cart-empty">
                <p>Tu carrito está vacío</p>
                <button type="button" class="continue-shopping-btn" onclick="window.location.href='index.php'" style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; text-decoration: none;">Ir a comprar</button>
            </div>
        `;
        if (totalElement) {
            totalElement.textContent = '$0';
        }
        return;
    }
    
    let total = 0;
    cartItemsContainer.innerHTML = '';
    
    cart.forEach((item, index) => {
        if (!item || !item.name || !item.price) {
            console.warn('Producto inválido en el carrito:', item);
            return;
        }
        
        let itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        // Escapar caracteres especiales en el HTML
        let safeName = item.name.replace(/"/g, '&quot;');
        let safeImage = (item.image || '').replace(/"/g, '&quot;');
        
        let cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
            <img src="${safeImage}" alt="${safeName}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'120\' height=\'120\'%3E%3Crect fill=\'%23ddd\' width=\'120\' height=\'120\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3ESin imagen%3C/text%3E%3C/svg%3E';">
            <div class="cart-item-details">
                <h3>${safeName}</h3>
                <p>Precio unitario: $${item.price.toLocaleString('es-CO')}</p>
                <div class="cart-item-quantity">
                    <label>Cantidad:</label>
                    <button class="quantity-btn" onclick="decreaseQuantity(${index})">-</button>
                    <input type="number" class="quantity-input" value="${item.quantity}" min="1" 
                           onchange="updateQuantity(${index}, this.value)">
                    <button class="quantity-btn" onclick="increaseQuantity(${index})">+</button>
                    <span style="margin-left: 20px; font-weight: bold; color: #6c9fd5;">Subtotal: $${itemTotal.toLocaleString('es-CO')}</span>
                </div>
            </div>
            <div class="cart-item-buttons">
                <button class="details-btn" onclick="showProductDetailsFromCart(${index})">Detalles</button>
                <button class="remove-btn" onclick="removeFromCart(${index})">Eliminar</button>
            </div>
        `;
        cartItemsContainer.appendChild(cartItem);
    });
    
    // Agregar botón "Seguir comprando" antes del resumen (solo una vez)
    let existingContinueBtn = document.querySelector('.continue-shopping-container');
    if (!existingContinueBtn) {
        let continueShoppingBtn = document.createElement('div');
        continueShoppingBtn.className = 'continue-shopping-container';
        continueShoppingBtn.style.textAlign = 'center';
        continueShoppingBtn.style.marginBottom = '20px';
        continueShoppingBtn.innerHTML = `
            <button type="button" class="continue-shopping-btn" onclick="window.location.href='index.php'" style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #6c9fd5 0%, #4f79b8 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; text-decoration: none;">← Seguir Comprando</button>
        `;
        
        // Insertar el botón antes del resumen
        let summaryDiv = document.querySelector('.cart-summary');
        if (summaryDiv && summaryDiv.parentNode) {
            summaryDiv.parentNode.insertBefore(continueShoppingBtn, summaryDiv);
        }
    }
    
    // Mostrar total
    if (totalElement) {
        totalElement.textContent = `$${total.toLocaleString('es-CO')}`;
    }
    
    // Actualizar botón de checkout
    let checkoutBtn = document.querySelector('.checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.disabled = cart.length === 0;
    }
    
    console.log('Carrito cargado correctamente. Total:', total);
}

// Aumentar cantidad
function increaseQuantity(index) {
    let cart = getCart();
    if (cart[index]) {
        cart[index].quantity += 1;
        saveCart(cart);
        loadCart();
        updateCartCounter();
        updateProductCounter(cart[index].id);
    }
}

// Disminuir cantidad
function decreaseQuantity(index) {
    let cart = getCart();
    if (cart[index] && cart[index].quantity > 1) {
        cart[index].quantity -= 1;
        saveCart(cart);
        loadCart();
        updateCartCounter();
        updateProductCounter(cart[index].id);
    }
}

// Actualizar cantidad
function updateQuantity(index, quantity) {
    let cart = getCart();
    if (cart[index] && quantity > 0) {
        cart[index].quantity = parseInt(quantity);
        saveCart(cart);
        loadCart();
        updateCartCounter();
        updateProductCounter(cart[index].id);
    }
}

// Eliminar producto del carrito
function removeFromCart(index) {
    let cart = getCart();
    if (cart[index]) {
        let productId = cart[index].id;
        cart.splice(index, 1);
        saveCart(cart);
        
        // Actualizar contadores
        updateCartCounter();
        // Actualizar el contador del producto eliminado (debe quedar en 0 y ocultarse)
        updateProductCounter(productId);
        // También actualizar todos los contadores para asegurar que estén sincronizados
        updateAllProductCounters();
        
        // Recargar vista del carrito si estamos en la página del carrito
        if (window.location.pathname.includes('carrito.html') || window.location.pathname.includes('carrito.php') || window.location.href.includes('carrito.html') || window.location.href.includes('carrito.php') || window.location.pathname.includes('php/carrito.php') || window.location.href.includes('php/carrito.php')) {
            loadCart();
        }
        
        showNotification('Producto eliminado del carrito');
    }
}

// Mostrar detalles del producto desde el carrito
function showProductDetailsFromCart(index) {
    let cart = getCart();
    if (cart[index]) {
        let product = cart[index];
        showProductModal(product, true, index);
    } else {
        alert('Error al cargar los detalles del producto');
    }
}

