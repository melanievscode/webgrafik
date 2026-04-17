CREATE DATABASE IF NOT EXISTS grafik_universo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grafik_universo;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS servicios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  tipo VARCHAR(80) NOT NULL,
  imagen VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  servicio_id INT NOT NULL,
  detalles JSON,
  estado VARCHAR(40) NOT NULL DEFAULT 'pendiente',
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  fecha DATETIME NOT NULL,
  progreso TINYINT NOT NULL DEFAULT 0,
  archivo VARCHAR(255) NULL,
  imagen_progreso VARCHAR(255) NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cotizaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  servicio_id INT NOT NULL,
  cantidad INT NOT NULL,
  medidas DECIMAL(10,2) NOT NULL,
  complejidad VARCHAR(20) NOT NULL,
  archivo VARCHAR(255) NULL,
  estimado DECIMAL(10,2) NOT NULL,
  fecha DATETIME NOT NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE
);

INSERT INTO servicios (nombre, descripcion, precio, tipo, imagen) VALUES
('Sublimación textil', 'Impresión por metros para textiles con alta calidad.', 12.50, 'sublimación', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=900&auto=format&fit=crop'),
('Branding e identidad visual', 'Diseño de marca integral para empresas.', 250.00, 'diseño', 'https://images.unsplash.com/photo-1616627981451-a12cf9f4f51b?q=80&w=900&auto=format&fit=crop'),
('Gestión de redes sociales', 'Planificación y diseño de contenidos digitales.', 180.00, 'redes sociales', 'https://images.unsplash.com/photo-1611162616305-c69b3fa7fbe0?q=80&w=900&auto=format&fit=crop');
