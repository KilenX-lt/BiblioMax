# 🔧 Solución Rápida - BibliosMax

## ✅ Problema RESUELTO: Error de Conexión a MySQL

### El Error que tenías:
```
Error de conexión: SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: NO)
```

### ✨ Solución Aplicada:
He actualizado el archivo `includes/config.php` con tu contraseña de MySQL.

**Configuración actualizada:**
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '12345'); // ✅ Tu contraseña
define('DB_NAME', 'bibliosmax');
```

---

## 📋 Checklist de Instalación

Sigue estos pasos en orden:

### 1️⃣ Verificar que MySQL esté corriendo
- **Windows**: Busca "Servicios" → MySQL80 → debe estar "En ejecución"
- **Verificar en MySQL Workbench**: Deberías poder conectarte en el puerto 3306

### 2️⃣ Crear la Base de Datos
En MySQL Workbench:
```sql
-- Opción 1: Ejecutar todo el archivo database.sql
-- Abre el archivo y presiona el botón de rayo ⚡

-- O ejecutar manualmente:
CREATE DATABASE IF NOT EXISTS bibliosmax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliosmax;
-- Luego ejecuta el resto del script database.sql
```

### 3️⃣ Verificar que la base de datos existe
```sql
SHOW DATABASES;
-- Deberías ver "bibliosmax" en la lista

USE bibliosmax;
SHOW TABLES;
-- Deberías ver 8 tablas
```

### 4️⃣ Copiar los archivos
- Extrae `bibliosmax_actualizado.zip`
- Copia la carpeta completa a tu servidor web:
  - **XAMPP**: `C:\xampp\htdocs\bibliosmax\`
  - **WAMP**: `C:\wamp64\www\bibliosmax\`
  - **MAMP**: `/Applications/MAMP/htdocs/bibliosmax/`

### 5️⃣ Verificar la configuración
El archivo `includes/config.php` ya está configurado con:
- Usuario: `root`
- Contraseña: `12345`
- Base de datos: `bibliosmax`

### 6️⃣ Acceder a la aplicación
Abre tu navegador y ve a:
```
http://localhost/bibliosmax/
```

---

## 🐛 Otros Posibles Errores

### Error: "Base de datos no existe"
**Solución:**
```sql
CREATE DATABASE bibliosmax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Error: "Cannot find table 'usuarios'"
**Solución:** Ejecuta el archivo `database.sql` completo en MySQL Workbench

### Error: 404 - Página no encontrada
**Solución:**
- Verifica que los archivos estén en `htdocs/bibliosmax/`
- Asegúrate de que Apache esté corriendo
- La URL correcta es: `http://localhost/bibliosmax/` (con la barra final)

### Error: "Warning: session_start()"
**Solución:**
- En XAMPP, esto es normal y se puede ignorar
- O crea una carpeta `sessions` en el directorio del proyecto

### La página se ve sin estilos
**Solución:**
- Verifica que exista la carpeta `css/` con los archivos
- Revisa la consola del navegador (F12) para ver errores
- Asegúrate de estar accediendo desde `localhost` no desde `file://`

---

## 🎯 Verificación Rápida

Ejecuta estas consultas para verificar que todo está OK:

```sql
-- 1. Verificar que la base de datos existe
USE bibliosmax;

-- 2. Contar libros (debería ser 10)
SELECT COUNT(*) as total_libros FROM libros;

-- 3. Verificar usuario demo
SELECT usuario, correo FROM usuarios WHERE usuario = 'usuario_demo';

-- 4. Ver todos los géneros (debería ser 20)
SELECT COUNT(*) as total_generos FROM generos;
```

**Resultados esperados:**
- ✅ 10 libros
- ✅ 1 usuario demo
- ✅ 20 géneros

---

## 📞 Contacto de Emergencia

Si sigues teniendo problemas:

1. **Toma captura de pantalla del error exacto**
2. **Verifica qué línea del código causa el error**
3. **Revisa el archivo de logs de PHP:**
   - XAMPP: `C:\xampp\apache\logs\error.log`
   - WAMP: `C:\wamp64\logs\php_error.log`

---

## 🎉 Todo Debería Funcionar Ahora

Con el archivo actualizado (`bibliosmax_actualizado.zip`), la conexión debería funcionar perfectamente.

### Credenciales de Prueba:
- **Usuario**: usuario_demo
- **Contraseña**: test123

---

## 💡 Consejo Pro

Si cambias la contraseña de MySQL en el futuro, solo necesitas editar la línea 5 del archivo `includes/config.php`:

```php
define('DB_PASS', 'tu_nueva_contraseña');
```

¡Eso es todo! 🚀
