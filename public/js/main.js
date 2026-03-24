/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * JavaScript Principal del Sistema
 */

// Configuración global
const CONFIG = {
    appUrl: window.location.origin + '/milagro_vida_sistema/public',
    sessionCheckInterval: 300000 // 5 minutos
};

// Verificar sesión periódicamente
setInterval(() => {
    fetch(`${CONFIG.appUrl}/index.php?controller=auth&action=checkSession`)
        .then(response => response.json())
        .then(data => {
            if (!data.active) {
                alert('Su sesión ha expirado. Será redirigido al login.');
                window.location.href = `${CONFIG.appUrl}/index.php?controller=auth&action=login`;
            }
        })
        .catch(error => console.error('Error verificando sesión:', error));
}, CONFIG.sessionCheckInterval);

// Inicializar DataTables con configuración por defecto
$(document).ready(function() {
    $('.data-table').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        },
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']]
    });
});

// Funciones helper
const Utils = {
    /**
     * Formatear fecha a formato local
     */
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('es-ES', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        });
    },
    
    /**
     * Formatear moneda
     */
    formatCurrency(amount) {
        return new Intl.NumberFormat('es-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    },
    
    /**
     * Mostrar notificación de éxito
     */
    showSuccess(message) {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: message,
            timer: 3000,
            showConfirmButton: false
        });
    },
    
    /**
     * Mostrar notificación de error
     */
    showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message
        });
    },
    
    /**
     * Confirmar acción
     */
    confirm(message, callback) {
        Swal.fire({
            title: '¿Está seguro?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2c5aa0',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                callback();
            }
        });
    },
    
    /**
     * Validar formulario
     */
    validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return false;
        }
        return true;
    },
    
    /**
     * Limpiar formulario
     */
    clearForm(formId) {
        const form = document.getElementById(formId);
        form.reset();
        form.classList.remove('was-validated');
    },
    
    /**
     * Hacer petición AJAX
     */
    async request(url, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            }
        };
        
        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }
        
        try {
            const response = await fetch(url, options);
            return await response.json();
        } catch (error) {
            console.error('Error en petición:', error);
            throw error;
        }
    }
};

// Funciones específicas para Personal
const Personal = {
    /**
     * Eliminar Personal
     */
    eliminar(id, nombre) {
        Utils.confirm(
            `¿Está seguro de eliminar al Personal ${nombre}? Esta acción no se puede deshacer.`,
            () => {
                fetch(`${CONFIG.appUrl}/index.php?controller=Personal&action=eliminar&id=${id}`, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Utils.showSuccess('Personal eliminado correctamente');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        Utils.showError(data.message || 'Error al eliminar Personal');
                    }
                })
                .catch(error => {
                    Utils.showError('Error de conexión');
                    console.error(error);
                });
            }
        );
    },
    
    /**
     * Ver detalles del Personal
     */
    verDetalles(id) {
        window.location.href = `${CONFIG.appUrl}/index.php?controller=Personal&action=ver&id=${id}`;
    },
    
    /**
     * Editar Personal
     */
    editar(id) {
        window.location.href = `${CONFIG.appUrl}/index.php?controller=Personal&action=editar&id=${id}`;
    }
};

// Funciones específicas para citas
const Citas = {
    /**
     * Cambiar estado de cita
     */
    cambiarEstado(id, nuevoEstado) {
        Utils.confirm(
            `¿Confirmar cambio de estado a "${nuevoEstado}"?`,
            () => {
                fetch(`${CONFIG.appUrl}/index.php?controller=citas&action=cambiarEstado`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id,
                        estado: nuevoEstado
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Utils.showSuccess('Estado actualizado correctamente');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        Utils.showError(data.message || 'Error al actualizar estado');
                    }
                })
                .catch(error => {
                    Utils.showError('Error de conexión');
                    console.error(error);
                });
            }
        );
    },
    
    /**
     * Cancelar cita
     */
    cancelar(id) {
        this.cambiarEstado(id, 'cancelada');
    },
    
    /**
     * Confirmar cita
     */
    confirmar(id) {
        this.cambiarEstado(id, 'confirmada');
    }
};

// Autocompletado de formularios
$(document).ready(function() {
    // Calcular edad automáticamente
    $('input[name="fecha_nacimiento"]').on('change', function() {
        const fechaNac = new Date($(this).val());
        const hoy = new Date();
        let edad = hoy.getFullYear() - fechaNac.getFullYear();
        const mes = hoy.getMonth() - fechaNac.getMonth();
        
        if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNac.getDate())) {
            edad--;
        }
        
        $('input[name="edad"]').val(edad);
    });
    
    // Formatear teléfonos
    $('input[type="tel"]').on('blur', function() {
        let valor = $(this).val().replace(/\D/g, '');
        if (valor.length === 10) {
            $(this).val(`(${valor.substr(0,3)}) ${valor.substr(3,3)}-${valor.substr(6,4)}`);
        }
    });
});

// Exportar funciones globales
window.Utils = Utils;
window.Personal = Personal;
window.Citas = Citas;

console.log('Sistema Milagro de Vida cargado correctamente');
