# Grafik Universo

Plataforma web completa para estudio creativo con arquitectura modular en **PHP + MySQL + Bootstrap 5 + JS vanilla**.

## Estructura

- `assets/` estilos, scripts e imágenes.
- `includes/` conexión, funciones y layout compartido.
- `pages/` frontend funcional (cotización, pedidos, auth, calculadora, editor).
- `admin/` dashboard y CRUD de servicios/pedidos.
- `database/schema.sql` esquema y datos iniciales.
- `uploads/` archivos de usuario/pedidos.

## Instalación rápida

1. Importa `database/schema.sql` en MySQL.
2. Configura credenciales en `includes/config.php`.
3. Levanta con Apache/PHP (`php -S localhost:8000` para desarrollo local).
4. Registra un usuario y cambia `role` a `admin` desde la base de datos para acceder al panel admin.

## Seguridad implementada

- Prepared statements con PDO.
- Sanitización de entradas en backend.
- Hash de contraseñas (`password_hash` / `password_verify`).
- Validaciones frontend y backend.

## Escalabilidad

- Servicios dinámicos desde base de datos.
- Estados/progreso de pedidos.
- Cotización avanzada con archivos.
- Lógica de recomendación IA simulada y calculadora en tiempo real.
