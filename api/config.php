<?php
// Configuración SIN secretos: todo viene de variables de entorno (Vercel → Settings → Environment Variables).
// En local (Wamp) puedes crear api/config.local.php (está en .gitignore) que devuelva un arreglo
// con las mismas claves de config.example.php; si existe, tiene prioridad.
if (is_file(__DIR__ . '/config.local.php')) return require __DIR__ . '/config.local.php';

$e = fn(string $k, string $def = '') => getenv($k) !== false ? getenv($k) : $def;
return [
    'nombreSistema' => $e('APP_NOMBRE', 'Clinica Veterinaria'),
    'nombreCorto'   => 'CLINICA',
    'zona'          => 'America/Mexico_City',
    'clinica' => [
        'doctor'    => $e('CLINICA_DOCTOR', 'M. V. Z. Jorge Armando Ramírez Galicia'),
        'cedula'    => $e('CLINICA_CEDULA', '15080360'),
        'direccion' => $e('CLINICA_DIRECCION', 'Pedro María Anaya N° 38, 1er piso, Tizayuca, Hidalgo'),
        'telefono'  => $e('CLINICA_TELEFONO', '5639734020'),
    ],
    'db' => [
        'host' => $e('DB_HOST', 'localhost'),
        'port' => $e('DB_PORT', '3306'),
        'name' => $e('DB_NAME', 'clinica_veterinaria'),
        'user' => $e('DB_USER', 'root'),
        'pass' => $e('DB_PASS', ''),
    ],
    'admin' => [
        'usuario' => $e('ADMIN_USER', 'admin'),
        'hash'    => $e('ADMIN_HASH', ''),
    ],
    'colores' => [
        'principal' => '#8db5b1', 'secundario' => '#079484', 'acento' => '#bdccc8',
        'fondo' => '#EAF6FB', 'fondoContenido' => '#FAFBFC', 'borde' => '#E5F2F7', 'tarjeta' => '#F0F8FC',
    ],
];
