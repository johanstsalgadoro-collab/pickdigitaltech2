/* ============================================
   ARCHIVO: pagos.js
   DESCRIPCIÓN: Funcionalidad JavaScript para la página de pagos
   FUNCIONALIDADES:
   - Cargar resumen del pedido
   - Manejar métodos de pago
   - Generar factura
   - Procesar pedido
   ============================================ */

// ============================================
// FUNCIÓN: Cargar resumen del pedido
// DESCRIPCIÓN: Muestra los productos del carrito en la página de pagos
// ============================================
function loadOrderSummary() {
    let cart = getCart(); // Obtener el carrito desde localStorage
    let orderItemsContainer = document.getElementById('order-items'); // Contenedor donde se mostrarán los items
    let orderTotalElement = document.getElementById('order-total'); // Elemento donde se mostrará el total
    
    // Verificar si no hay contenedor o el carrito está vacío
    if (!orderItemsContainer || cart.length === 0) {
        // Si no hay productos, redirigir al carrito
        window.location.href = '/pickdigitaltech2/php/carrito.php';
        return; // Salir de la función
    }
    
    let total = 0; // Variable para acumular el total
    orderItemsContainer.innerHTML = ''; // Limpiar el contenedor antes de agregar items
    
    // Iterar sobre cada item del carrito
    cart.forEach((item, index) => {
        let itemTotal = item.price * item.quantity; // Calcular subtotal del item (precio × cantidad)
        total += itemTotal; // Sumar al total general
        
        // Crear elemento div para mostrar el item
        let orderItem = document.createElement('div');
        orderItem.style.display = 'flex'; // Usar flexbox para distribuir elementos
        orderItem.style.justifyContent = 'space-between'; // Espacio entre nombre y precio
        orderItem.style.padding = '10px 0'; // Padding vertical
        orderItem.style.borderBottom = '1px solid #eee'; // Borde inferior para separar items
        // Agregar HTML con el nombre, cantidad y precio del item
        orderItem.innerHTML = `
            <div>
                <strong>${item.name}</strong> x ${item.quantity}
            </div>
            <div style="color: #6c9fd5; font-weight: bold;">
                $${itemTotal.toLocaleString('es-CO')}
            </div>
        `;
        orderItemsContainer.appendChild(orderItem); // Agregar el item al contenedor
    });
    
    // Si existe el elemento del total, actualizar su contenido
    if (orderTotalElement) {
        orderTotalElement.textContent = `$${total.toLocaleString('es-CO')}`; // Mostrar total formateado
    }
}

// ============================================
// FUNCIÓN: Manejar cambio de método de pago
// DESCRIPCIÓN: Muestra información según el método de pago seleccionado
// ============================================
function handlePaymentMethodChange() {
    let metodoPago = document.getElementById('metodo-pago').value; // Obtener el valor del select de método de pago
    let paymentInfo = document.getElementById('payment-method-info'); // Contenedor de información del método de pago
    let paymentInfoText = document.getElementById('payment-info-text'); // Elemento donde se muestra el texto informativo
    
    // Si el método seleccionado es efectivo
    if (metodoPago === 'efectivo') {
        paymentInfo.style.display = 'block'; // Mostrar el contenedor de información
        paymentInfoText.innerHTML = '<strong>Pago Contraentrega:</strong> El pago se realizará en efectivo al momento de recibir el producto.'; // Mostrar mensaje de pago contraentrega
    } 
    // Si el método seleccionado es tarjeta
    else if (metodoPago === 'tarjeta') {
        paymentInfo.style.display = 'block'; // Mostrar el contenedor de información
        paymentInfoText.innerHTML = '<strong>Pago con Tarjeta:</strong> Serás redirigido a una pasarela de pago segura para completar tu transacción.'; // Mostrar mensaje de pago con tarjeta
    } 
    // Si el método seleccionado es PayPal
    else if (metodoPago === 'paypal') {
        paymentInfo.style.display = 'block'; // Mostrar el contenedor de información
        paymentInfoText.innerHTML = '<strong>Pago con PayPal:</strong> Serás redirigido a PayPal para completar tu pago.'; // Mostrar mensaje de pago con PayPal
    } 
    // Si el método seleccionado es transferencia
    else if (metodoPago === 'transferencia') {
        paymentInfo.style.display = 'block'; // Mostrar el contenedor de información
        paymentInfoText.innerHTML = '<strong>Transferencia Bancaria:</strong> Recibirás los datos bancarios por correo electrónico para realizar la transferencia.'; // Mostrar mensaje de transferencia bancaria
    } 
    // Si no se selecciona ningún método
    else {
        paymentInfo.style.display = 'none'; // Ocultar el contenedor de información
    }
}

// ============================================
// FUNCIÓN: Generar factura
// DESCRIPCIÓN: Crea el HTML de la factura con los datos del pedido
// PARÁMETROS: formData (objeto) - Datos del formulario de pago
// RETORNA: objeto - Objeto con número de factura, fecha, HTML y total
// ============================================
function generateInvoice(formData) {
    let cart = getCart(); // Obtener el carrito desde localStorage
    let total = 0; // Variable para acumular el total
    
    // Calcular total iterando sobre cada item del carrito
    cart.forEach(item => {
        total += item.price * item.quantity; // Sumar precio × cantidad de cada item
    });
    
    // Generar número de factura único usando timestamp
    let invoiceNumber = 'FAC-' + Date.now(); // FAC- seguido del timestamp actual
    
    // Fecha actual formateada en español de Colombia
    let now = new Date(); // Crear objeto Date con la fecha/hora actual
    let fecha = now.toLocaleDateString('es-CO', { // Formatear fecha en español de Colombia
        year: 'numeric', // Año completo (ej: 2024)
        month: 'long', // Mes completo (ej: enero)
        day: 'numeric', // Día del mes (ej: 15)
        hour: '2-digit', // Hora en formato de 2 dígitos (ej: 09)
        minute: '2-digit' // Minutos en formato de 2 dígitos (ej: 30)
    });
    
    // Crear contenido de la factura
    let invoiceHTML = `
        <div style="border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px;">
            <p><strong>Número de Factura:</strong> ${invoiceNumber}</p>
            <p><strong>Fecha:</strong> ${fecha}</p>
        </div>
        
        <div style="margin-bottom: 20px;">
            <h3 style="color: #6c9fd5;">Datos del Cliente</h3>
            <p><strong>Nombre:</strong> ${formData.nombre}</p>
            <p><strong>Teléfono:</strong> ${formData.telefono}</p>
            <p><strong>Correo:</strong> ${formData.email}</p>
            <p><strong>Dirección:</strong> ${formData.direccion}</p>
            <p><strong>Barrio:</strong> ${formData.barrio}</p>
            <p><strong>Ciudad:</strong> ${formData.ciudad}</p>
            <p><strong>Referencias:</strong> ${formData.descripcion}</p>
        </div>
        
        <div style="margin-bottom: 20px;">
            <h3 style="color: #6c9fd5;">Método de Pago</h3>
            <p><strong>${formData.metodoPago === 'efectivo' ? 'Efectivo (Contraentrega)' : 
                formData.metodoPago === 'tarjeta' ? 'Tarjeta de Crédito/Débito' :
                formData.metodoPago === 'paypal' ? 'PayPal' :
                'Transferencia Bancaria'}</strong></p>
        </div>
        
        <div style="margin-bottom: 20px;">
            <h3 style="color: #6c9fd5;">Detalle de Productos</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f4f4f4;">
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #ddd;">Producto</th>
                        <th style="padding: 10px; text-align: center; border-bottom: 2px solid #ddd;">Cantidad</th>
                        <th style="padding: 10px; text-align: right; border-bottom: 2px solid #ddd;">Precio Unitario</th>
                        <th style="padding: 10px; text-align: right; border-bottom: 2px solid #ddd;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    cart.forEach(item => {
        let itemTotal = item.price * item.quantity;
        invoiceHTML += `
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee;">${item.name}</td>
                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #eee;">${item.quantity}</td>
                <td style="padding: 10px; text-align: right; border-bottom: 1px solid #eee;">$${item.price.toLocaleString('es-CO')}</td>
                <td style="padding: 10px; text-align: right; border-bottom: 1px solid #eee;">$${itemTotal.toLocaleString('es-CO')}</td>
            </tr>
        `;
    });
    
    invoiceHTML += `
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="padding: 10px; text-align: right; font-weight: bold; border-top: 2px solid #ddd;">Total:</td>
                        <td style="padding: 10px; text-align: right; font-weight: bold; font-size: 18px; color: #6c9fd5; border-top: 2px solid #ddd;">$${total.toLocaleString('es-CO')}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div style="background-color: #f0f8ff; padding: 15px; border-radius: 5px; margin-top: 20px;">
            <p style="margin: 0; color: #6c9fd5;"><strong>¡Gracias por tu compra!</strong></p>
            <p style="margin: 5px 0 0 0;">${formData.metodoPago === 'efectivo' ? 
                'Tu pedido será entregado y el pago se realizará contraentrega. Recibirás un correo con los detalles de tu pedido.' :
                'Tu pedido ha sido procesado exitosamente. Recibirás un correo con los detalles de tu pedido y la confirmación del pago.'}</p>
        </div>
    `;
    
    return {
        number: invoiceNumber,
        date: fecha,
        html: invoiceHTML,
        total: total
    };
}

// Procesar pago
function processPayment(event) {
    event.preventDefault();
    
    // Obtener datos del formulario
    let formData = {
        nombre: document.getElementById('nombre').value,
        telefono: document.getElementById('telefono').value,
        email: document.getElementById('email').value,
        direccion: document.getElementById('direccion').value,
        barrio: document.getElementById('barrio').value,
        ciudad: document.getElementById('ciudad').value,
        descripcion: document.getElementById('descripcion').value,
        metodoPago: document.getElementById('metodo-pago').value
    };
    
    // Validar que hay productos en el carrito
    let cart = getCart();
    if (cart.length === 0) {
        alert('Tu carrito está vacío. Por favor agrega productos antes de continuar.');
        window.location.href = '/pickdigitaltech2/php/carrito.php';
        return;
    }
    
    // Calcular total
    let total = 0;
    let productos = cart.map(item => {
        // Usar las propiedades correctas del carrito (name, price, quantity)
        let precio = parseFloat(item.price || item.precio || 0);
        let cantidad = parseInt(item.quantity || item.cantidad || 1);
        let subtotal = precio * cantidad;
        total += subtotal;
        return {
            nombre: item.name || item.nombre || 'Producto sin nombre',
            precio: precio,
            cantidad: cantidad,
            subtotal: subtotal
        };
    });
    
    // Preparar datos para enviar al servidor
    let pedidoData = {
        nombre: formData.nombre,
        email: formData.email,
        telefono: formData.telefono,
        direccion: formData.direccion,
        barrio: formData.barrio,
        ciudad: formData.ciudad,
        descripcion: formData.descripcion || '',
        metodo_pago: formData.metodoPago,
        productos: productos,
        total: total
    };
    
    console.log('Datos del pedido a enviar:', pedidoData);
    console.log('Productos:', productos);
    console.log('Total:', total);
    
    // Enviar pedido al servidor
    fetch('/pickdigitaltech2/php/procesar_pedido.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(pedidoData)
    })
    .then(response => {
        console.log('Respuesta del servidor:', response);
        return response.json().then(data => {
            return { ok: response.ok, status: response.status, data: data };
        });
    })
    .then(result => {
        console.log('Datos recibidos:', result.data);
        
        // Verificar si hay error de sesión
        if (!result.ok || (result.data && !result.data.success && result.data.message && result.data.message.includes('iniciar sesión'))) {
            alert('Debes iniciar sesión para realizar un pedido. Serás redirigido a la página de inicio de sesión.');
            window.location.href = '/pickdigitaltech2/php/login.php?redirect=pagos';
            return;
        }
        
        if (result.data && result.data.success) {
            // Generar factura
            let invoice = generateInvoice(formData);
            
            // Mostrar factura
            document.getElementById('payment-form').style.display = 'none';
            document.getElementById('order-summary').style.display = 'none';
            
            let invoiceDiv = document.getElementById('invoice');
            document.getElementById('invoice-date').textContent = invoice.date;
            document.getElementById('invoice-content').innerHTML = invoice.html;
            
            // Agregar número de factura si viene del servidor
            if (result.data.numero_factura) {
                let invoiceHeader = invoiceDiv.querySelector('h2');
                if (invoiceHeader) {
                    invoiceHeader.innerHTML += '<p style="font-size: 16px; margin-top: 10px; color: #666;">Número de Factura: <strong>' + result.data.numero_factura + '</strong></p>';
                }
            }
            
            invoiceDiv.style.display = 'block';
            
            // Limpiar carrito después de procesar el pago
            saveCart([]);
            updateCartCounter();
            
            // Scroll a la factura
            invoiceDiv.scrollIntoView({ behavior: 'smooth' });
            
            alert('¡Pedido procesado correctamente! Número de factura: ' + result.data.numero_factura);
        } else {
            console.error('Error del servidor:', result.data);
            alert('Error al procesar el pedido: ' + (result.data.message || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        alert('Error al procesar el pedido. Por favor verifica la consola del navegador (F12) y intenta nuevamente.');
    });
}

// Validaciones en tiempo real
function setupValidations() {
    // Validar nombre (solo letras)
    document.getElementById('nombre').addEventListener('input', function(e) {
        let value = e.target.value;
        let errorElement = document.getElementById('nombre-error');
        let pattern = /^[A-Za-záéíóúÁÉÍÓÚñÑ\s]*$/;
        
        if (value && !pattern.test(value)) {
            errorElement.textContent = 'Solo se permiten letras y espacios';
            errorElement.style.display = 'block';
            e.target.setCustomValidity('Solo se permiten letras y espacios');
        } else {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
            e.target.setCustomValidity('');
        }
    });
    
    // Validar teléfono (solo números, 7-10 dígitos)
    document.getElementById('telefono').addEventListener('input', function(e) {
        let value = e.target.value;
        let errorElement = document.getElementById('telefono-error');
        let pattern = /^[0-9]{7,10}$/;
        
        if (value && !pattern.test(value)) {
            errorElement.textContent = 'Ingrese un número válido (7 a 10 dígitos)';
            errorElement.style.display = 'block';
            e.target.setCustomValidity('Teléfono inválido');
        } else {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
            e.target.setCustomValidity('');
        }
    });
    
    // Validar email
    document.getElementById('email').addEventListener('input', function(e) {
        let value = e.target.value;
        let errorElement = document.getElementById('email-error');
        let pattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        
        if (value && !pattern.test(value)) {
            errorElement.textContent = 'Ingrese un correo electrónico válido';
            errorElement.style.display = 'block';
            e.target.setCustomValidity('Correo inválido');
        } else {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
            e.target.setCustomValidity('');
        }
    });
    
    // Validar dirección (formato colombiano)
    document.getElementById('direccion').addEventListener('input', function(e) {
        let value = e.target.value;
        let errorElement = document.getElementById('direccion-error');
        // Formato colombiano flexible: Calle/Carrera/Avenida + número + # + número opcional + - número opcional
        // Acepta: Calle 123 #45-67, Carrera 7 #45-12, Avenida 30 #45A-67B, etc.
        let pattern = /^(Calle|Carrera|Avenida|Avenida Calle|Avenida Carrera|Transversal|Diagonal|Circular|Cll|Cra|Av|Avenida Calle|Avenida Carrera)\s+[0-9]+[A-Za-z]?(\s+#\s*[0-9]+[A-Za-z]?(\s*-\s*[0-9]+[A-Za-z]?)?)?$/i;
        
        if (value && value.trim().length > 0) {
            if (!pattern.test(value)) {
                errorElement.textContent = 'Formato: Calle/Carrera/Avenida + número + # + número (Ej: Calle 123 #45-67)';
                errorElement.style.display = 'block';
                e.target.setCustomValidity('Dirección inválida');
            } else {
                errorElement.textContent = '';
                errorElement.style.display = 'none';
                e.target.setCustomValidity('');
            }
        } else {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
        }
    });
    
    // Validar barrio
    document.getElementById('barrio').addEventListener('input', function(e) {
        let value = e.target.value;
        let errorElement = document.getElementById('barrio-error');
        
        if (value && value.length < 2) {
            errorElement.textContent = 'Ingrese un barrio válido';
            errorElement.style.display = 'block';
        } else {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
        }
    });
    
    // Validar ciudad (solo letras)
    document.getElementById('ciudad').addEventListener('input', function(e) {
        let value = e.target.value;
        let errorElement = document.getElementById('ciudad-error');
        let pattern = /^[A-Za-záéíóúÁÉÍÓÚñÑ\s]*$/;
        
        if (value && !pattern.test(value)) {
            errorElement.textContent = 'Solo se permiten letras y espacios';
            errorElement.style.display = 'block';
            e.target.setCustomValidity('Solo se permiten letras y espacios');
        } else {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
            e.target.setCustomValidity('');
        }
    });
}

// Inicializar página de pagos
document.addEventListener('DOMContentLoaded', function() {
    // Cargar resumen del pedido
    loadOrderSummary();
    
    // Configurar validaciones
    setupValidations();
    
    // Event listener para cambio de método de pago
    document.getElementById('metodo-pago').addEventListener('change', handlePaymentMethodChange);
    
    // Event listener para el formulario
    document.getElementById('payment-form').addEventListener('submit', processPayment);
    
    // Actualizar contador del carrito
    updateCartCounter();
});

