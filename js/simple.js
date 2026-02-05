// BibliosMax - Versión Simplificada (100% funcional)

console.log('✅ BibliosMax JS cargado correctamente');

// Función para abrir/cerrar dropdowns
function toggleDropdown(dropdownId) {
    console.log('Toggle dropdown:', dropdownId);
    
    const dropdown = document.getElementById(dropdownId);
    if (!dropdown) {
        console.error('❌ Dropdown no encontrado:', dropdownId);
        return;
    }
    
    // Cerrar otros dropdowns
    document.querySelectorAll('.dropdown').forEach(d => {
        if (d.id !== dropdownId) {
            d.classList.remove('active');
        }
    });
    
    // Toggle el dropdown actual
    dropdown.classList.toggle('active');
    console.log('Dropdown ahora está:', dropdown.classList.contains('active') ? 'ABIERTO' : 'CERRADO');
}

// Función para cambiar tema
function toggleTheme() {
    console.log('Cambiando tema...');
    
    const currentTheme = document.documentElement.getAttribute('data-theme') || 'claro';
    const newTheme = currentTheme === 'claro' ? 'oscuro' : 'claro';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    const icon = document.getElementById('theme-icon');
    if (icon) {
        icon.textContent = newTheme === 'claro' ? '🌙' : '☀️';
    }
    
    console.log('✅ Tema cambiado a:', newTheme);
}

// Función para cambiar idioma
function changeLanguage(lang) {
    console.log('Cambiando idioma a:', lang);
    
    localStorage.setItem('language', lang);
    
    // Cerrar dropdown
    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
    
    // Mostrar notificación
    alert('Idioma cambiado a: ' + lang + '\n(La traducción completa se implementará próximamente)');
}

// Función para cerrar sesión
async function logout() {
    if (confirm('¿Deseas cerrar tu sesión?')) {
        try {
            const response = await fetch('php/logout.php', { method: 'POST' });
            if (response.ok) {
                alert('Sesión cerrada correctamente');
                window.location.href = 'index.php';
            } else {
                throw new Error('Error al cerrar sesión');
            }
        } catch (error) {
            console.error('Error:', error);
            // Fallback: redireccionar directamente
            window.location.href = 'php/logout.php';
        }
    }
}

// Cerrar dropdowns al hacer clic fuera
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nav-icon') && !e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
    }
});

// Inicializar tema al cargar
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'claro';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    const icon = document.getElementById('theme-icon');
    if (icon) {
        icon.textContent = savedTheme === 'claro' ? '🌙' : '☀️';
    }
    
    console.log('✅ BibliosMax inicializado con tema:', savedTheme);
});

// Funcionalidad de búsqueda
let searchTimeout = null;

function initSearch() {
    const searchInput = document.getElementById('search-input');
    const suggestionsBox = document.getElementById('search-suggestions');
    
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    searchBooks(query);
                }, 300);
            } else {
                hideSuggestions();
            }
        });
        
        // Buscar al presionar Enter
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = this.value.trim();
                if (query.length >= 2) {
                    window.location.href = 'catalog.php?search=' + encodeURIComponent(query);
                }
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

async function searchBooks(query) {
    console.log('Buscando:', query);
    
    try {
        const response = await fetch('php/search.php?q=' + encodeURIComponent(query));
        const data = await response.json();
        
        console.log('Resultados:', data);
        
        if (data.success && data.results.length > 0) {
            showSuggestions(data.results);
        } else {
            hideSuggestions();
        }
    } catch (error) {
        console.error('Error en búsqueda:', error);
        hideSuggestions();
    }
}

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

function hideSuggestions() {
    const suggestionsBox = document.getElementById('search-suggestions');
    if (suggestionsBox) {
        suggestionsBox.classList.remove('active');
    }
}

function selectBook(bookId) {
    window.location.href = 'book.php?id=' + bookId;
}

// Función para mostrar filtros
function showFilters() {
    const modal = document.getElementById('filter-modal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Función para cerrar filtros
function closeFilters() {
    const modal = document.getElementById('filter-modal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Función para aplicar filtros
function applyFilters() {
    const genre = document.getElementById('filter-genre')?.value || '';
    const letter = document.getElementById('filter-letter')?.value || '';
    const dateFrom = document.getElementById('filter-date-from')?.value || '';
    const dateTo = document.getElementById('filter-date-to')?.value || '';
    
    const params = new URLSearchParams();
    if (genre) params.append('genre', genre);
    if (letter) params.append('letter', letter);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    
    const queryString = params.toString();
    window.location.href = queryString ? 'catalog.php?' + queryString : 'catalog.php';
}

// Inicializar búsqueda cuando cargue el DOM
document.addEventListener('DOMContentLoaded', function() {
    initSearch();
});

console.log('✅ Todas las funciones cargadas correctamente');
