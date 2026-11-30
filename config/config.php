<?php
// Configuración de la base de datos.
// En local (XAMPP) usa localhost/root sin contraseña.
// En un hosting (Render, etc.) se pueden definir las variables de entorno
// DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASS para no escribir contraseñas aquí.
return [
    'host'     => getenv('DB_HOST') ?: 'localhost',
    'port'     => (int)(getenv('DB_PORT') ?: 3307 ?: 3306),
    'database' => getenv('DB_NAME') ?: 'proyecto_inventario',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
];
