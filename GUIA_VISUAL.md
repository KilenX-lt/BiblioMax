# BibliosMax - Guía Visual de Funcionalidades

## 🎨 Paleta de Colores

### Tema Claro
- **Color Primario**: #2C3E50 (Azul oscuro)
- **Color Secundario**: #E74C3C (Rojo vibrante)
- **Color de Acento**: #F39C12 (Naranja dorado)
- **Fondo Principal**: #F8F9FA (Gris muy claro)
- **Fondo Secundario**: #FFFFFF (Blanco)

### Tema Oscuro
- **Color Primario**: #ECF0F1 (Gris claro)
- **Color Secundario**: #E74C3C (Rojo vibrante)
- **Color de Acento**: #F39C12 (Naranja dorado)
- **Fondo Principal**: #1A1A1A (Negro oscuro)
- **Fondo Secundario**: #2C2C2C (Gris oscuro)

## 📱 Páginas Principales

### 1. Página de Inicio (index.php)

**Elementos Principales:**

```
┌─────────────────────────────────────────────────────────────┐
│  BibliosMax           [🌐] [🌙] [👤 Login/Register]       │
└─────────────────────────────────────────────────────────────┘
                                                                
         ███████████████████████████████████                    
         ███    BibliosMax              ███                    
         ███  Tu biblioteca digital    ███                    
         ███████████████████████████████████                    
                                                                
    ┌──────────────────────────────────────────────┐            
    │  🔍  Buscar libros, autores...        ⚙️  │            
    └──────────────────────────────────────────────┘            
           ↓ Sugerencias en tiempo real ↓                     
    ┌──────────────────────────────────────────────┐            
    │  → Cien Años de Soledad                      │            
    │    Gabriel García Márquez                    │            
    │  → Don Quijote de la Mancha                  │            
    │    Miguel de Cervantes                       │            
    └──────────────────────────────────────────────┘            
                                                                
    ┌───────┐  ┌───────┐  ┌───────┐  ┌───────┐                
    │ 📚    │  │ ✍️    │  │ 👥    │  │ 🌟    │                
    │ 500+  │  │ 150+  │  │ 1000+ │  │ 24/7  │                
    │Libros │  │Autores│  │Usuarios│  │Activo │                
    └───────┘  └───────┘  └───────┘  └───────┘                
```

**Funcionalidades:**
- Barra de navegación fija con logo animado
- Selector de idioma desplegable (ES, EN, FR, DE)
- Toggle de tema claro/oscuro
- Buscador central con autocompletado
- Botón de filtros avanzados
- Sección de estadísticas animadas
- Footer con enlaces útiles

### 2. Página de Autenticación (auth.php)

**Diseño:**

```
                    ← Volver al inicio

    ┌─────────────────────────────────────────┐
    │                                         │
    │          BibliosMax                     │
    │    Accede a miles de libros             │
    │                                         │
    │  ┌──────────┬──────────┐                │
    │  │ Iniciar  │Registrar │                │
    │  │ Sesión   │  se      │                │
    │  └──────────┴──────────┘                │
    │                                         │
    │  Usuario o Correo:                      │
    │  ┌─────────────────────────────────┐    │
    │  │                                 │    │
    │  └─────────────────────────────────┘    │
    │                                         │
    │  Contraseña:                            │
    │  ┌─────────────────────────────┬──┐     │
    │  │                             │👁️│     │
    │  └─────────────────────────────┴──┘     │
    │                                         │
    │  ☑ Recordarme    ¿Olvidaste contraseña?│
    │                                         │
    │  ┌─────────────────────────────────┐    │
    │  │     Iniciar Sesión              │    │
    │  └─────────────────────────────────┘    │
    │                                         │
    └─────────────────────────────────────────┘
```

**Campos del Registro:**
- Usuario (validación en tiempo real)
- Nombre
- Apellido
- Correo electrónico
- Edad (con advertencia si es menor de 18)
- Contraseña (con indicador de fortaleza)
- Confirmar contraseña

### 3. Menú de Usuario (Desplegable)

**Cuando el usuario está logueado:**

```
                                    ┌─────────────────────┐
                                    │  ┌─┐               │
                                    │  │U│ usuario_demo  │
                                    │  └─┘ demo@bibli... │
                                    ├─────────────────────┤
                                    │ ⚙️  Cuenta          │
                                    │ 📚 Mi Biblioteca    │
                                    │ 🚪 Cerrar Sesión    │
                                    └─────────────────────┘
```

## 🎭 Animaciones y Efectos

### Animaciones de Entrada
1. **Fade In**: Elementos aparecen gradualmente
2. **Slide In**: Elementos se deslizan desde arriba/abajo
3. **Scale**: Elementos crecen suavemente
4. **Stagger**: Animaciones escalonadas en listas

### Efectos Interactivos
1. **Hover en botones**: Elevación con sombra
2. **Hover en tarjetas**: Desplazamiento hacia arriba
3. **Click en dropdowns**: Apertura suave con rotación
4. **Scroll**: Navbar se comprime y cambia sombra

### Transiciones de Tema
- Cambio suave de colores (0.3s)
- Sin parpadeo
- Animación de icono (sol/luna)

## 🔍 Sistema de Búsqueda

**Flujo de Búsqueda:**

```
1. Usuario escribe en el buscador
                ↓
2. Espera 300ms (debounce)
                ↓
3. Envía petición AJAX a search.php
                ↓
4. PHP busca en base de datos
                ↓
5. Filtra según edad del usuario
                ↓
6. Devuelve JSON con resultados
                ↓
7. JavaScript muestra sugerencias
                ↓
8. Usuario hace clic en sugerencia
                ↓
9. Redirige a página del libro
```

## 🎯 Filtros Avanzados

**Modal de Filtros:**

```
    ┌─────────────────────────────────────┐
    │  Filtrar Búsqueda             ✕    │
    ├─────────────────────────────────────┤
    │                                     │
    │  Género:                            │
    │  ┌───────────────────────────────┐  │
    │  │ Todos los géneros        ▼   │  │
    │  └───────────────────────────────┘  │
    │                                     │
    │  Primera letra del título:          │
    │  ┌───────────────────────────────┐  │
    │  │ Todas                    ▼   │  │
    │  └───────────────────────────────┘  │
    │                                     │
    │  Fecha de publicación:              │
    │  ┌──────────┐  ┌──────────┐        │
    │  │  Desde   │  │  Hasta   │        │
    │  └──────────┘  └──────────┘        │
    │                                     │
    │  ┌──────────┐  ┌──────────┐        │
    │  │ Aplicar  │  │ Cancelar │        │
    │  └──────────┘  └──────────┘        │
    └─────────────────────────────────────┘
```

## 💾 Estructura de Base de Datos

**Tablas Principales:**

```
USUARIOS
├── id (PK)
├── usuario (UNIQUE)
├── nombre
├── apellido
├── correo (UNIQUE)
├── contrasena (hashed)
├── edad
├── avatar
├── tema (claro/oscuro)
└── idioma (es/en/fr/de)

LIBROS
├── id (PK)
├── titulo
├── autor
├── genero
├── descripcion
├── precio
├── es_gratis
├── mayores_edad
└── portada

MI_BIBLIOTECA
├── id (PK)
├── usuario_id (FK)
├── libro_id (FK)
└── categoria (ver_mas_tarde/vistos/favoritos/carrito)
```

## 🔐 Seguridad

**Medidas Implementadas:**

1. **Contraseñas**: Hasheadas con bcrypt (password_hash)
2. **SQL Injection**: Prepared statements (PDO)
3. **XSS**: htmlspecialchars en todas las salidas
4. **CSRF**: Tokens de sesión (implementable)
5. **Validación**: Cliente (JS) y Servidor (PHP)

## 📊 Flujo de Usuario

```
Visitante
    ↓
Visita index.php
    ↓
Busca libros → [Encuentra libro para adultos] → Requiere login
    ↓                                                    ↓
Login/Register                                    [Redirige a auth.php]
    ↓
Completa formulario
    ↓
[Menor de 18] → Acceso limitado
[Mayor de 18] → Acceso completo
    ↓
Navega por la biblioteca
    ↓
Agrega a favoritos/carrito
    ↓
Mi Biblioteca
    ↓
Gestiona su colección
```

## 🎨 Responsividad

**Breakpoints:**

- **Desktop**: > 1200px - Diseño completo
- **Tablet**: 768px - 1199px - Diseño adaptado
- **Mobile**: < 768px - Diseño compacto

**Adaptaciones en móvil:**
- Menú hamburguesa (si se implementa)
- Dropdowns de ancho completo
- Fuentes más pequeñas
- Botones más grandes (táctiles)
- Grid de 1 columna en estadísticas

## 🌟 Características Destacadas

### 1. Búsqueda Inteligente
- Autocompletado en tiempo real
- Búsqueda por título, autor o género
- Resultados ordenados por relevancia

### 2. Control de Edad
- Filtrado automático de contenido
- Advertencias visuales
- Restricciones basadas en perfil

### 3. Personalización
- Temas claro/oscuro
- Múltiples idiomas
- Preferencias guardadas

### 4. Animaciones Profesionales
- Transiciones suaves
- Efectos hover elaborados
- Feedback visual inmediato

### 5. Diseño Moderno
- Tipografía elegante (Playfair Display + Poppins)
- Paleta de colores armoniosa
- Espaciado generoso
- Bordes redondeados

---

Esta aplicación está lista para ser ampliada con:
- Catálogo completo de libros
- Lector integrado
- Sistema de compras
- Panel de administración
- API REST
- Y mucho más...

¡Disfruta de BibliosMax! 📚✨
