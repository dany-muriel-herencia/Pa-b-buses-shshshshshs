// Funciones JavaScript para mejorar la experiencia de usuario

// Validación de formularios
function validarDNI(dni) {
    const regex = /^[0-9]{8}$/;
    return regex.test(dni);
}

// Mostrar toast notification
function mostrarToast(mensaje, tipo = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast-notification alert alert-${tipo}`;
    toast.innerHTML = `
        <strong>${tipo === 'success' ? '✅' : tipo === 'error' ? '❌' : 'ℹ️'}</strong>
        ${mensaje}
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideInRight 0.3s ease-out reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Confirmar acción
function confirmarAccion(mensaje, callback) {
    if (confirm(mensaje)) {
        callback();
    }
}

// Formatear precio
function formatearPrecio(precio) {
    return 'S/ ' + parseFloat(precio).toFixed(2);
}

// Validar fecha futura
function esFechaFutura(fecha) {
    const fechaSeleccionada = new Date(fecha);
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    return fechaSeleccionada >= hoy;
}

// Auto-completar campos de prueba (DEV only)
function llenarDatosPrueba() {
    document.querySelector('input[name="dni"]').value = '12345678';
    document.querySelector('input[name="nombre"]').value = 'Juan Pérez';
    document.querySelector('input[name="email"]').value = 'juan@test.com';
}

// Smooth scroll
document.addEventListener('DOMContentLoaded', function() {
    // Agregar animaciones de entrada
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s both`;
    });

    // Validar fecha en formularios de búsqueda
    const fechaInputs = document.querySelectorAll('input[type="date"]');
    fechaInputs.forEach(input => {
        const hoy = new Date().toISOString().split('T')[0];
        input.setAttribute('min', hoy);
    });
});

// Búsqueda en tiempo real
function buscarEnTabla(inputId, tablaId) {
    const input = document.getElementById(inputId);
    const tabla = document.getElementById(tablaId);
    const filas = tabla.getElementsByTagName('tr');
    
    input.addEventListener('keyup', function() {
        const filtro = this.value.toUpperCase();
        
        for (let i = 1; i < filas.length; i++) {
            const fila = filas[i];
            const texto = fila.textContent || fila.innerText;
            
            if (texto.toUpperCase().indexOf(filtro) > -1) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        }
    });
}
