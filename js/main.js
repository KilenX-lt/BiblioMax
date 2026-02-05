// BibliosMax - JavaScript Principal

// Variables globales
let currentTheme = localStorage.getItem('theme') || 'claro';
let currentLanguage = localStorage.getItem('language') || 'es';
let searchTimeout = null;

// Inicializar la aplicación
document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    initLanguage();
    initSearch();
    initScrollEffects();
    initAnimations();
    initDropdowns();
});

// Inicializar tema
function initTheme() {
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeIcon();
}

// Cambiar tema
function toggleTheme() {
    currentTheme = currentTheme === 'claro' ? 'oscuro' : 'claro';
    document.documentElement.setAttribute('data-theme', currentTheme);
    localStorage.setItem('theme', currentTheme);
    updateThemeIcon();
    
    // Guardar en el servidor si el usuario está logueado
    saveUserPreference('tema', currentTheme);
}

function updateThemeIcon() {
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) {
        themeIcon.textContent = currentTheme === 'claro' ? '🌙' : '☀️';
    }
}

// Inicializar idioma
function initLanguage() {
    updateLanguage(currentLanguage);
}

// Cambiar idioma
function changeLanguage(lang) {
    currentLanguage = lang;
    localStorage.setItem('language', lang);
    updateLanguage(lang);
    
    // Guardar en el servidor si el usuario está logueado
    saveUserPreference('idioma', lang);
    
    // Cerrar el dropdown
    closeAllDropdowns();
}

function updateLanguage(lang) {
    // Aquí se actualizarían todos los textos según el idioma
    // Por ahora solo actualizamos el placeholder del buscador
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        const placeholders = {
            'es': 'Buscar libros, autores, géneros...',
            'en': 'Search books, authors, genres...'
        };
        searchInput.placeholder = placeholders[lang] || placeholders['es'];
    }
}

// Guardar preferencia del usuario
async function saveUserPreference(key, value) {
    try {
        const response = await fetch('php/update_preferences.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ [key]: value })
        });
        
        if (!response.ok) {
            console.error('Error al guardar preferencia');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Inicializar búsqueda
function initSearch() {
    const searchInput = document.getElementById('search-input');
    const suggestionsBox = document.getElementById('search-suggestions');
    
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            
            // Limpiar el timeout anterior
            clearTimeout(searchTimeout);
            
            if (query.length >= 2) {
                // Esperar 300ms antes de buscar
                searchTimeout = setTimeout(() => {
                    searchBooks(query);
                }, 300);
            } else {
                hideSuggestions();
            }
        });
        
        // Cerrar sugerencias al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-container')) {
                hideSuggestions();
            }
        });
    }
}

// Buscar libros
async function searchBooks(query) {
    try {
        const response = await fetch(`php/search.php?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.success && data.results.length > 0) {
            showSuggestions(data.results);
        } else {
            hideSuggestions();
        }
    } catch (error) {
        console.error('Error en la búsqueda:', error);
        hideSuggestions();
    }
}

// Mostrar sugerencias
function showSuggestions(results) {
    const suggestionsBox = document.getElementById('search-suggestions');
    if (!suggestionsBox) return;
    
    let html = '';
    results.forEach(book => {
        html += `
            <div class="suggestion-item" onclick="selectBook(${book.id})">
                <div class="suggestion-title">${book.titulo}</div>
                <div class="suggestion-author">${book.autor}</div>
            </div>
        `;
    });
    
    suggestionsBox.innerHTML = html;
    suggestionsBox.classList.add('active');
}

// Ocultar sugerencias
function hideSuggestions() {
    const suggestionsBox = document.getElementById('search-suggestions');
    if (suggestionsBox) {
        suggestionsBox.classList.remove('active');
    }
}

// Seleccionar libro
function selectBook(bookId) {
    window.location.href = `book.php?id=${bookId}`;
}

// Inicializar efectos de scroll
function initScrollEffects() {
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar?.classList.add('scrolled');
        } else {
            navbar?.classList.remove('scrolled');
        }
        
        // Animaciones al hacer scroll
        animateOnScroll();
    });
}

// Animar elementos al hacer scroll
function animateOnScroll() {
    const elements = document.querySelectorAll('.stat-card, .info-section');
    
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementBottom = element.getBoundingClientRect().bottom;
        
        if (elementTop < window.innerHeight && elementBottom > 0) {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }
    });
}

// Inicializar animaciones
function initAnimations() {
    // Agregar clases de animación a elementos
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
}

// Inicializar dropdowns
function initDropdowns() {
    // Cerrar dropdowns al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            closeAllDropdowns();
        }
    });
}

// Toggle dropdown
function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    if (!dropdown) return;
    
    const isActive = dropdown.classList.contains('active');
    
    // Cerrar todos los dropdowns
    closeAllDropdowns();
    
    // Abrir el dropdown actual si no estaba activo
    if (!isActive) {
        dropdown.classList.add('active');
    }
}

// Cerrar todos los dropdowns
function closeAllDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.classList.remove('active');
    });
}

// Mostrar filtros
function showFilters() {
    const filterModal = document.getElementById('filter-modal');
    if (filterModal) {
        filterModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Cerrar filtros
function closeFilters() {
    const filterModal = document.getElementById('filter-modal');
    if (filterModal) {
        filterModal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Aplicar filtros
function applyFilters() {
    const genre = document.getElementById('filter-genre')?.value;
    const letter = document.getElementById('filter-letter')?.value;
    const dateFrom = document.getElementById('filter-date-from')?.value;
    const dateTo = document.getElementById('filter-date-to')?.value;
    
    const params = new URLSearchParams();
    if (genre) params.append('genre', genre);
    if (letter) params.append('letter', letter);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    
    window.location.href = `catalog.php?${params.toString()}`;
}

// Cerrar sesión
async function logout() {
    try {
        const response = await fetch('php/logout.php', {
            method: 'POST'
        });
        
        if (response.ok) {
            window.location.href = 'index.php';
        }
    } catch (error) {
        console.error('Error al cerrar sesión:', error);
    }
}

// Mostrar modal de edad restringida
function showAgeRestrictionModal() {
    const modal = `
        <div class="modal-overlay" id="age-modal">
            <div class="modal-content">
                <div class="modal-icon">🔞</div>
                <h2>Contenido Restringido</h2>
                <p>Este libro es solo para mayores de 18 años. Por favor, inicia sesión para acceder.</p>
                <div class="modal-actions">
                    <button class="btn btn-primary" onclick="window.location.href='auth.php'">
                        Iniciar Sesión
                    </button>
                    <button class="btn btn-secondary" onclick="closeModal('age-modal')">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modal);
}

// Cerrar modal
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.remove();
    }
}

// Utilidades
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Validación de formularios
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePassword(password) {
    return password.length >= 6;
}

// Mostrar notificación
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Smooth scroll
function smoothScrollTo(targetId) {
    const target = document.getElementById(targetId);
    if (target) {
        target.scrollIntoView({ behavior: 'smooth' });
    }
}
