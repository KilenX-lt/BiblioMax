// Funcionalidades de Dropdowns

// Variables globales para dropdowns
let activeDropdown = null;

// Inicializar dropdowns
document.addEventListener('DOMContentLoaded', function() {
    // Cerrar dropdowns al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.nav-icon') && !e.target.closest('.dropdown')) {
            closeAllDropdowns();
        }
    });
    
    // Cerrar dropdowns al presionar ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAllDropdowns();
            closeFilters();
            closeAllModals();
        }
    });
    
    // Prevenir el cierre del dropdown al hacer clic dentro
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
});

// Toggle dropdown específico
function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    if (!dropdown) return;
    
    const wasActive = dropdown.classList.contains('active');
    
    // Cerrar todos los dropdowns
    closeAllDropdowns();
    
    // Abrir el dropdown actual si no estaba activo
    if (!wasActive) {
        dropdown.classList.add('active');
        activeDropdown = dropdownId;
        
        // Agregar animación de entrada
        dropdown.style.animation = 'fadeIn 0.3s ease';
    } else {
        activeDropdown = null;
    }
}

// Cerrar todos los dropdowns
function closeAllDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.classList.remove('active');
    });
    activeDropdown = null;
}

// Mostrar modal de filtros
function showFilters() {
    const modal = document.getElementById('filter-modal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Cerrar filtros
function closeFilters() {
    const modal = document.getElementById('filter-modal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Cerrar todos los modales
function closeAllModals() {
    const modals = document.querySelectorAll('.modal-overlay');
    modals.forEach(modal => {
        modal.classList.remove('active');
    });
    document.body.style.overflow = 'auto';
}

// Aplicar filtros de búsqueda
function applyFilters() {
    const genre = document.getElementById('filter-genre')?.value || '';
    const letter = document.getElementById('filter-letter')?.value || '';
    const dateFrom = document.getElementById('filter-date-from')?.value || '';
    const dateTo = document.getElementById('filter-date-to')?.value || '';
    
    // Construir la URL con los parámetros
    const params = new URLSearchParams();
    
    if (genre) params.append('genre', genre);
    if (letter) params.append('letter', letter);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    
    const queryString = params.toString();
    const url = queryString ? `catalog.php?${queryString}` : 'catalog.php';
    
    window.location.href = url;
}

// Limpiar filtros
function clearFilters() {
    document.getElementById('filter-genre').value = '';
    document.getElementById('filter-letter').value = '';
    document.getElementById('filter-date-from').value = '';
    document.getElementById('filter-date-to').value = '';
}

// Mostrar modal genérico
function showModal(title, message, buttons = []) {
    const modalId = 'generic-modal-' + Date.now();
    
    let buttonsHTML = '';
    if (buttons.length > 0) {
        buttonsHTML = '<div class="modal-actions">';
        buttons.forEach(button => {
            buttonsHTML += `<button class="btn ${button.class}" onclick="${button.action}">${button.text}</button>`;
        });
        buttonsHTML += '</div>';
    }
    
    const modalHTML = `
        <div class="modal-overlay active" id="${modalId}">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>${title}</h2>
                    <button class="close-btn" onclick="closeModal('${modalId}')">✕</button>
                </div>
                <p>${message}</p>
                ${buttonsHTML}
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    document.body.style.overflow = 'hidden';
    
    return modalId;
}

// Cerrar modal específico
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.remove();
            document.body.style.overflow = 'auto';
        }, 300);
    }
}

// Confirmar acción
function confirmAction(message, onConfirm, onCancel = null) {
    const modalId = showModal(
        '¿Estás seguro?',
        message,
        [
            {
                text: 'Confirmar',
                class: 'btn-primary',
                action: `${onConfirm}; closeModal('${modalId}');`
            },
            {
                text: 'Cancelar',
                class: 'btn-secondary',
                action: onCancel ? `${onCancel}; closeModal('${modalId}');` : `closeModal('${modalId}');`
            }
        ]
    );
}

// Mostrar alerta
function showAlert(message, type = 'info') {
    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
    };
    
    const modalId = showModal(
        icons[type] + ' ' + type.charAt(0).toUpperCase() + type.slice(1),
        message,
        [
            {
                text: 'Aceptar',
                class: 'btn-primary',
                action: `closeModal('${modalId}');`
            }
        ]
    );
}

// Funcionalidad de menú de usuario
function initUserMenu() {
    const userMenuTrigger = document.querySelector('.user-menu-trigger');
    const userDropdown = document.getElementById('user-dropdown');
    
    if (userMenuTrigger && userDropdown) {
        userMenuTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown('user-dropdown');
        });
    }
}

// Cerrar sesión con confirmación
async function logout() {
    confirmAction(
        '¿Deseas cerrar tu sesión?',
        async function() {
            try {
                const response = await fetch('php/logout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.ok) {
                    showNotification('Sesión cerrada correctamente', 'success');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1000);
                } else {
                    showNotification('Error al cerrar sesión', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Error de conexión', 'error');
            }
        }
    );
}

// Animación de dropdowns
function animateDropdown(dropdown) {
    if (!dropdown) return;
    
    const items = dropdown.querySelectorAll('.dropdown-content a');
    items.forEach((item, index) => {
        item.style.animation = `fadeIn 0.3s ease ${index * 0.05}s both`;
    });
}

// Observar cambios en dropdowns
const dropdownObserver = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            const dropdown = mutation.target;
            if (dropdown.classList.contains('active')) {
                animateDropdown(dropdown);
            }
        }
    });
});

// Inicializar observador de dropdowns
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdownObserver.observe(dropdown, { attributes: true });
    });
    
    initUserMenu();
});
