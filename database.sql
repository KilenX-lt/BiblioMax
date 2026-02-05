-- Base de datos BibliosMax
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS bibliosmax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliosmax;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(150) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    edad INT NOT NULL,
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    tema VARCHAR(20) DEFAULT 'claro',
    idioma VARCHAR(10) DEFAULT 'es',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP NULL,
    INDEX idx_usuario (usuario),
    INDEX idx_correo (correo)
) ENGINE=InnoDB;

-- Tabla de libros
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(200) NOT NULL,
    genero VARCHAR(100) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    descripcion TEXT,
    fecha_publicacion DATE,
    portada VARCHAR(255) DEFAULT 'default-cover.jpg',
    precio DECIMAL(10, 2) DEFAULT 0.00,
    es_gratis BOOLEAN DEFAULT TRUE,
    mayores_edad BOOLEAN DEFAULT FALSE,
    idioma VARCHAR(50) DEFAULT 'Español',
    num_paginas INT,
    editorial VARCHAR(150),
    archivo_pdf VARCHAR(255),
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_titulo (titulo),
    INDEX idx_autor (autor),
    INDEX idx_genero (genero),
    INDEX idx_precio (precio),
    FULLTEXT idx_busqueda (titulo, autor, descripcion)
) ENGINE=InnoDB;

-- Tabla de géneros (para clasificación)
CREATE TABLE generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL,
    descripcion TEXT,
    icono VARCHAR(100)
) ENGINE=InnoDB;

-- Tabla de mi biblioteca (libros guardados por usuario)
CREATE TABLE mi_biblioteca (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    categoria ENUM('ver_mas_tarde', 'vistos', 'favoritos', 'carrito') NOT NULL,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_book_category (usuario_id, libro_id, categoria),
    INDEX idx_usuario_categoria (usuario_id, categoria)
) ENGINE=InnoDB;

-- Tabla de historial de lectura
CREATE TABLE historial_lectura (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    pagina_actual INT DEFAULT 1,
    porcentaje_leido DECIMAL(5, 2) DEFAULT 0.00,
    ultima_lectura TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_book (usuario_id, libro_id)
) ENGINE=InnoDB;

-- Tabla de compras
CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    precio_pagado DECIMAL(10, 2) NOT NULL,
    fecha_compra TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    metodo_pago VARCHAR(50),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    INDEX idx_usuario_compras (usuario_id),
    INDEX idx_fecha (fecha_compra)
) ENGINE=InnoDB;

-- Tabla de reseñas
CREATE TABLE resenas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    calificacion INT CHECK (calificacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha_resena TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_book_review (usuario_id, libro_id)
) ENGINE=InnoDB;

-- Tabla de tokens de recuperación de contraseña
CREATE TABLE tokens_recuperacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    token VARCHAR(100) UNIQUE NOT NULL,
    expiracion TIMESTAMP NOT NULL,
    usado BOOLEAN DEFAULT FALSE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_token (token)
) ENGINE=InnoDB;

-- Insertar géneros predefinidos
INSERT INTO generos (nombre, descripcion, icono) VALUES
('Ficción', 'Obras de literatura narrativa imaginativa', '📚'),
('No Ficción', 'Obras basadas en hechos reales', '📖'),
('Ciencia Ficción', 'Historias basadas en ciencia y tecnología futurista', '🚀'),
('Fantasía', 'Mundos mágicos e imaginarios', '🧙'),
('Romance', 'Historias de amor y relaciones', '💕'),
('Misterio', 'Novelas de suspenso e investigación', '🔍'),
('Terror', 'Historias de miedo y horror', '👻'),
('Thriller', 'Suspenso y acción intensa', '⚡'),
('Biografía', 'Historias de vidas reales', '👤'),
('Historia', 'Eventos y períodos históricos', '📜'),
('Ciencia', 'Divulgación científica', '🔬'),
('Filosofía', 'Pensamiento y reflexión', '💭'),
('Poesía', 'Obras poéticas', '✨'),
('Drama', 'Obras teatrales y dramáticas', '🎭'),
('Aventura', 'Historias de exploración y acción', '🗺️'),
('Juvenil', 'Literatura para jóvenes', '🎒'),
('Infantil', 'Libros para niños', '🧸'),
('Autoayuda', 'Desarrollo personal', '💪'),
('Cocina', 'Recetas y gastronomía', '👨‍🍳'),
('Arte', 'Obras sobre arte y creatividad', '🎨');

-- Insertar libros de ejemplo
INSERT INTO libros (titulo, autor, genero, descripcion, fecha_publicacion, precio, es_gratis, mayores_edad, idioma) VALUES
('Cien Años de Soledad', 'Gabriel García Márquez', 'Ficción', 'Obra maestra del realismo mágico que narra la historia de la familia Buendía', '1967-05-30', 0.00, TRUE, FALSE, 'Español'),
('Don Quijote de la Mancha', 'Miguel de Cervantes', 'Ficción', 'Las aventuras del ingenioso hidalgo Don Quijote', '1605-01-16', 0.00, TRUE, FALSE, 'Español'),
('1984', 'George Orwell', 'Ciencia Ficción', 'Distopía sobre un futuro totalitario', '1949-06-08', 12.99, FALSE, TRUE, 'Español'),
('El Principito', 'Antoine de Saint-Exupéry', 'Infantil', 'Fábula poética sobre la amistad y el amor', '1943-04-06', 0.00, TRUE, FALSE, 'Español'),
('Crónica de una Muerte Anunciada', 'Gabriel García Márquez', 'Ficción', 'Relato de un asesinato anunciado', '1981-01-01', 9.99, FALSE, TRUE, 'Español'),
('El Alquimista', 'Paulo Coelho', 'Ficción', 'Historia sobre seguir los sueños', '1988-01-01', 0.00, TRUE, FALSE, 'Español'),
('Harry Potter y la Piedra Filosofal', 'J.K. Rowling', 'Fantasía', 'El comienzo de la saga del joven mago', '1997-06-26', 14.99, FALSE, FALSE, 'Español'),
('Sapiens', 'Yuval Noah Harari', 'Historia', 'De animales a dioses: Una breve historia de la humanidad', '2011-01-01', 18.99, FALSE, FALSE, 'Español'),
('El Código Da Vinci', 'Dan Brown', 'Misterio', 'Thriller de misterio y conspiración', '2003-03-18', 13.99, FALSE, TRUE, 'Español'),
('Orgullo y Prejuicio', 'Jane Austen', 'Romance', 'Clásico de la literatura romántica', '1813-01-28', 0.00, TRUE, FALSE, 'Español');

-- Crear usuario de prueba (contraseña: "test123")
INSERT INTO usuarios (usuario, nombre, apellido, correo, contrasena, edad) VALUES
('usuario_demo', 'Demo', 'Usuario', 'demo@bibliosmax.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 25);
