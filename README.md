# BibliosMax - Biblioteca Digital

## 📚 Descripción

BibliosMax es una plataforma de biblioteca digital completa con gestión de usuarios, búsqueda inteligente de libros, sistema de autenticación y personalización de preferencias.

## ✨ Características

### Funcionalidades Principales

- **Sistema de Autenticación Completo**
  - Inicio de sesión con usuario o correo
  - Registro de nuevos usuarios
  - Recuperación de contraseña
  - Validación de edad (restricción de contenido para menores)

- **Búsqueda Inteligente**
  - Sugerencias en tiempo real mientras escribes
  - Filtros por género, letra, fecha de publicación
  - Búsqueda por título, autor o género

- **Gestión de Biblioteca Personal**
  - Ver más tarde
  - Vistos
  - Favoritos
  - Carrito de compras

- **Personalización**
  - Tema claro/oscuro
  - Selector de idiomas (ES, EN, FR, DE)
  - Avatar personalizable
  - Configuración de cuenta

- **Sistema de Libros**
  - Libros gratuitos y de pago
  - Restricción de contenido por edad
  - Categorización por géneros
  - Historial de lectura

## 🚀 Instalación

### Requisitos

- **Servidor Web**: Apache o Nginx
- **PHP**: Versión 7.4 o superior
- **MySQL**: Versión 5.7 o superior (o MariaDB)
- **Extensiones PHP requeridas**:
  - PDO
  - PDO_MySQL
  - mbstring
  - JSON

### Pasos de Instalación

1. **Clonar o copiar el proyecto**
   ```bash
   # Copiar todos los archivos a tu directorio web
   # Por ejemplo: /var/www/html/bibliosmax/ o C:/xampp/htdocs/bibliosmax/
   ```

2. **Crear la base de datos**
   
   Opción A - Usando MySQL Workbench:
   - Abrir MySQL Workbench
   - Conectar a tu servidor MySQL
   - Abrir el archivo `database.sql`
   - Ejecutar el script completo

   Opción B - Usando línea de comandos:
   ```bash
   mysql -u root -p < database.sql
   ```

   Opción C - Usando phpMyAdmin:
   - Acceder a phpMyAdmin
   - Crear una nueva base de datos llamada "bibliosmax"
   - Importar el archivo `database.sql`

3. **Configurar la conexión a la base de datos**
   
   Editar el archivo `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');      // Host de tu MySQL
   define('DB_USER', 'root');           // Tu usuario MySQL
   define('DB_PASS', '');               // Tu contraseña MySQL
   define('DB_NAME', 'bibliosmax');     // Nombre de la base de datos
   ```

4. **Configurar permisos (Linux/Mac)**
   ```bash
   chmod -R 755 /ruta/a/bibliosmax/
   chmod -R 777 /ruta/a/bibliosmax/uploads/  # Si tienes carpeta de uploads
   ```

5. **Acceder a la aplicación**
   ```
   http://localhost/bibliosmax/
   ```

## 👤 Usuario de Prueba

La base de datos incluye un usuario de demostración:

- **Usuario**: usuario_demo
- **Contraseña**: test123
- **Correo**: demo@bibliosmax.com

## 📁 Estructura del Proyecto

```
bibliosmax/
│
├── css/
│   ├── style.css          # Estilos principales
│   ├── auth.css           # Estilos de autenticación
│   └── dropdown.css       # Estilos de dropdowns y modales
│
├── js/
│   ├── main.js            # JavaScript principal
│   ├── dropdown.js        # Funcionalidades de dropdowns
│   └── auth.js            # Funcionalidades de autenticación
│
├── php/
│   ├── login.php          # Procesar inicio de sesión
│   ├── register.php       # Procesar registro
│   ├── logout.php         # Cerrar sesión
│   ├── search.php         # Búsqueda de libros
│   └── update_preferences.php  # Actualizar preferencias
│
├── includes/
│   ├── config.php         # Configuración de BD
│   └── functions.php      # Funciones auxiliares
│
├── index.php              # Página principal
├── auth.php               # Página de autenticación
├── database.sql           # Script de base de datos
└── README.md              # Este archivo
```

## 🎨 Características de Diseño

- **Animaciones Suaves**: Transiciones y efectos visuales elegantes
- **Diseño Responsive**: Adaptable a móviles, tablets y escritorio
- **Tema Personalizable**: Modo claro y oscuro
- **Tipografía Premium**: Uso de Playfair Display y Poppins
- **Componentes Modernos**: Dropdowns, modales y notificaciones

## 🔒 Seguridad

- Contraseñas hasheadas con bcrypt
- Protección contra inyección SQL con prepared statements
- Sanitización de entradas de usuario
- Sesiones seguras con HttpOnly
- Validación de datos en cliente y servidor

## 🌐 Idiomas Soportados

- Español (ES) - Por defecto
- Inglés (EN)
- Francés (FR)
- Alemán (DE)

## 📖 Géneros de Libros Incluidos

- Ficción
- No Ficción
- Ciencia Ficción
- Fantasía
- Romance
- Misterio
- Terror
- Thriller
- Biografía
- Historia
- Ciencia
- Filosofía
- Poesía
- Drama
- Aventura
- Juvenil
- Infantil
- Autoayuda
- Cocina
- Arte

## 🛠️ Tecnologías Utilizadas

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Fuentes**: Google Fonts (Playfair Display, Poppins)

## 📝 Próximas Características

- Sistema de compras integrado
- Lector de libros en línea
- Sistema de reseñas y calificaciones
- Recomendaciones personalizadas
- Panel de administración
- API REST para aplicaciones móviles

## 🐛 Solución de Problemas

### Error de conexión a la base de datos
- Verificar que MySQL esté corriendo
- Comprobar credenciales en `includes/config.php`
- Asegurarse de que la base de datos existe

### Las animaciones no funcionan
- Verificar que JavaScript esté habilitado
- Comprobar la consola del navegador para errores
- Limpiar caché del navegador

### Los estilos no se cargan
- Verificar rutas de archivos CSS
- Comprobar permisos de lectura en archivos
- Verificar que el servidor web esté sirviendo archivos estáticos

## 📧 Soporte

Para soporte y preguntas:
- Email: soporte@bibliosmax.com
- GitHub Issues: [Reportar un problema]

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la Licencia MIT.

## 👨‍💻 Autor

Desarrollado con ❤️ para los amantes de la lectura.

---

© 2026 BibliosMax. Todos los derechos reservados.
