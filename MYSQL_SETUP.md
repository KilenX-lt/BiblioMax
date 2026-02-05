# Instrucciones de Configuración - MySQL Workbench

## Instalación de MySQL Workbench

### Windows
1. Descargar MySQL Installer desde: https://dev.mysql.com/downloads/installer/
2. Ejecutar el instalador
3. Seleccionar "Developer Default" o "Custom" e incluir MySQL Workbench
4. Seguir las instrucciones del instalador
5. Configurar una contraseña para el usuario root

### macOS
1. Descargar MySQL Workbench desde: https://dev.mysql.com/downloads/workbench/
2. Abrir el archivo .dmg descargado
3. Arrastrar MySQL Workbench a la carpeta Aplicaciones
4. Instalar MySQL Server desde: https://dev.mysql.com/downloads/mysql/

### Linux (Ubuntu/Debian)
```bash
sudo apt update
sudo apt install mysql-workbench
sudo apt install mysql-server
```

## Configuración de la Base de Datos en MySQL Workbench

### Paso 1: Abrir MySQL Workbench
1. Iniciar MySQL Workbench
2. Hacer clic en la conexión "Local instance MySQL" (o crear una nueva conexión)
3. Ingresar la contraseña de root cuando se solicite

### Paso 2: Importar la Base de Datos

#### Método 1: Ejecutar el script SQL directamente
1. En MySQL Workbench, hacer clic en "File" → "Open SQL Script"
2. Navegar hasta la carpeta del proyecto y seleccionar `database.sql`
3. Hacer clic en el icono de rayo ⚡ (Execute) o presionar Ctrl+Shift+Enter
4. Esperar a que se complete la ejecución (debería crear la base de datos y todas las tablas)

#### Método 2: Usar Data Import
1. En MySQL Workbench, hacer clic en "Server" → "Data Import"
2. Seleccionar "Import from Self-Contained File"
3. Hacer clic en "..." y seleccionar el archivo `database.sql`
4. En "Default Target Schema", seleccionar "New..." y escribir "bibliosmax"
5. Hacer clic en "Start Import"

### Paso 3: Verificar la Instalación
1. En el panel izquierdo "Navigator", hacer clic en "Schemas"
2. Deberías ver la base de datos "bibliosmax"
3. Expandir "bibliosmax" → "Tables"
4. Verificar que existan las siguientes tablas:
   - compras
   - generos
   - historial_lectura
   - libros
   - mi_biblioteca
   - resenas
   - tokens_recuperacion
   - usuarios

### Paso 4: Verificar los Datos de Ejemplo
Ejecutar esta consulta para verificar que hay libros:
```sql
USE bibliosmax;
SELECT COUNT(*) as total_libros FROM libros;
```
Deberías ver que hay 10 libros.

Verificar que existe el usuario de prueba:
```sql
SELECT usuario, correo, edad FROM usuarios WHERE usuario = 'usuario_demo';
```

## Configuración de Usuario y Permisos (Opcional pero Recomendado)

Para mayor seguridad, puedes crear un usuario específico para la aplicación:

```sql
-- Crear usuario para la aplicación
CREATE USER 'bibliosmax_user'@'localhost' IDENTIFIED BY 'tu_contraseña_segura';

-- Otorgar permisos sobre la base de datos
GRANT ALL PRIVILEGES ON bibliosmax.* TO 'bibliosmax_user'@'localhost';

-- Aplicar cambios
FLUSH PRIVILEGES;
```

Luego, actualizar el archivo `includes/config.php`:
```php
define('DB_USER', 'bibliosmax_user');
define('DB_PASS', 'tu_contraseña_segura');
```

## Solución de Problemas

### Error: "Access denied for user 'root'@'localhost'"
- Verificar que la contraseña de root sea correcta
- En Windows, puedes resetear la contraseña desde MySQL Installer
- En Linux/Mac:
  ```bash
  sudo mysql_secure_installation
  ```

### Error: "Can't connect to MySQL server"
- Verificar que el servicio MySQL esté corriendo:
  - Windows: Servicios → MySQL → Iniciar
  - Linux: `sudo systemctl start mysql`
  - Mac: Preferencias del Sistema → MySQL → Start MySQL Server

### Error: "Table doesn't exist"
- Asegurarse de haber ejecutado completamente el script `database.sql`
- Verificar que estés usando la base de datos correcta: `USE bibliosmax;`

### Lentitud al importar
- El script debería ejecutarse en menos de 1 minuto
- Si tarda mucho, verificar que no haya otros procesos consumiendo recursos

## Comandos Útiles de MySQL

```sql
-- Ver todas las bases de datos
SHOW DATABASES;

-- Usar la base de datos
USE bibliosmax;

-- Ver todas las tablas
SHOW TABLES;

-- Ver estructura de una tabla
DESCRIBE libros;

-- Ver todos los usuarios
SELECT usuario, correo, edad FROM usuarios;

-- Ver todos los libros
SELECT titulo, autor, genero, precio FROM libros;

-- Agregar un nuevo libro manualmente
INSERT INTO libros (titulo, autor, genero, descripcion, precio, es_gratis)
VALUES ('Mi Libro', 'Autor Ejemplo', 'Ficción', 'Descripción del libro', 15.99, FALSE);

-- Cambiar contraseña de un usuario (la contraseña debe estar hasheada)
-- Para generar el hash, puedes usar la página de autenticación
UPDATE usuarios SET contrasena = '$2y$10$hash_aqui' WHERE usuario = 'usuario_demo';
```

## Respaldo de la Base de Datos

### Crear respaldo
```bash
# Desde línea de comandos
mysqldump -u root -p bibliosmax > backup_bibliosmax.sql
```

### Restaurar desde respaldo
```bash
mysql -u root -p bibliosmax < backup_bibliosmax.sql
```

### Desde MySQL Workbench
1. Server → Data Export
2. Seleccionar "bibliosmax"
3. Elegir ubicación para el respaldo
4. Click en "Start Export"

## Configuración de phpMyAdmin (Alternativa)

Si prefieres usar phpMyAdmin:

1. Acceder a phpMyAdmin (usualmente http://localhost/phpmyadmin)
2. Iniciar sesión con usuario root
3. Click en "Nueva" en el panel izquierdo
4. Nombrar la base de datos "bibliosmax"
5. Click en "Importar" en el menú superior
6. Seleccionar el archivo `database.sql`
7. Click en "Continuar"

## Recursos Adicionales

- Documentación oficial de MySQL: https://dev.mysql.com/doc/
- Tutoriales de MySQL Workbench: https://dev.mysql.com/doc/workbench/en/
- Foros de MySQL: https://forums.mysql.com/

## Contacto y Soporte

Si encuentras problemas durante la instalación:
1. Revisa los logs de MySQL en:
   - Windows: `C:\ProgramData\MySQL\MySQL Server 8.0\Data\`
   - Linux: `/var/log/mysql/`
   - Mac: `/usr/local/mysql/data/`

2. Busca errores específicos en Google o Stack Overflow
3. Contacta al desarrollador con el mensaje de error exacto

---

¡Buena suerte con la instalación! 🚀
