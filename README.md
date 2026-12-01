# Clínica Veterinaria — Vercel + MySQL (Clever Cloud)

- `public/`  → frontend estático (HTML/CSS/JS)
- `api/`     → API PHP (runtime `vercel-php@0.7.4`, PHP 8.3)
- `database/`→ scripts SQL (schema → migracion_usuarios_permisos → migracion_vercel)
- `vercel.json` → configuración de despliegue

## Variables de entorno (se configuran en Vercel, NUNCA en el repo)
DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, ADMIN_USER, ADMIN_HASH
Opcionales: APP_NOMBRE, CLINICA_DOCTOR, CLINICA_CEDULA, CLINICA_DIRECCION, CLINICA_TELEFONO

## Local (Wamp)
Crea `api/config.local.php` (ignorado por git) copiando `api/config.example.php`.
Importa los 3 SQL en ese orden. Abre con `php -S localhost:8000 -t public` y proxy a api, o bien usa `vercel dev`.

## Persistencia
- Datos: MySQL en Clever Cloud.
- Sesiones: tabla `sesiones`.
- Fotos de pacientes: columna `pacientes.foto_data` (MEDIUMBLOB).
