<?php
// config.php
// Configuración de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'servistech');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuración de la aplicación
define('APP_NAME', 'ServisTech');
define('APP_URL', 'http://localhost');

// Intentar conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Si no hay base de datos, usar datos simulados
    $pdo = null;
}
?>