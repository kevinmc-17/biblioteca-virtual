<?php
/**
 * Configuración de conexión a PostgreSQL
 * Compatible con Railway y otras plataformas
 * Railway proporciona DATABASE_URL como variable de entorno
 */

// Configuración de la base de datos desde variables de entorno (Railway)
// Si DATABASE_URL está disponible, la usamos; si no, usamos variables individuales
if (getenv('DATABASE_URL')) {
    // Parsear DATABASE_URL de Railway
    // Formato: postgresql://user:password@host:port/database
    $databaseUrl = parse_url(getenv('DATABASE_URL'));
    define('DB_HOST', $databaseUrl['host']);
    define('DB_PORT', isset($databaseUrl['port']) ? $databaseUrl['port'] : 5432);
    define('DB_USER', $databaseUrl['user']);
    define('DB_PASS', $databaseUrl['pass'] ?? '');
    define('DB_NAME', ltrim($databaseUrl['path'], '/'));
} else {
    // Configuración local o desde variables de entorno individuales
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_PORT', getenv('DB_PORT') ?: 5432);
    define('DB_USER', getenv('DB_USER') ?: 'postgres');
    define('DB_PASS', getenv('DB_PASS') ?: '');
    define('DB_NAME', getenv('DB_NAME') ?: 'biblioteca_virtual');
}

// Configuración de la aplicación
define('ADMIN_PASSWORD', 'cte12345'); // Contraseña del panel de administración

// Headers para CORS y JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

/**
 * Función para conectar a la base de datos PostgreSQL
 */
function conectarDB() {
    try {
        // Construir DSN para PostgreSQL
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        // Establecer encoding UTF-8
        $pdo->exec("SET client_encoding TO 'UTF8'");
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Error de conexión a la base de datos: ' . $e->getMessage()
        ]);
        exit();
    }
}

/**
 * Función para responder con JSON
 */
function responderJSON($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

/**
 * Función para validar email de Gmail
 */
function validarEmailGmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) && 
           preg_match('/^[a-zA-Z0-9._-]+@gmail\.com$/', $email);
}

/**
 * Función para hash de contraseña (simple, compatible con el sistema actual)
 * Esta función replica el comportamiento de hashPassword en JavaScript
 */
function hashPassword($password) {
    $hash = 0;
    $len = strlen($password);
    for ($i = 0; $i < $len; $i++) {
        $char = ord($password[$i]);
        $hash = (($hash << 5) - $hash) + $char;
        // En PHP, necesitamos usar & 0xFFFFFFFF para mantener el comportamiento de 32 bits
        $hash = $hash & 0xFFFFFFFF;
    }
    // Convertir a base 36 y asegurar que sea positivo
    $hash = abs($hash);
    return base_convert($hash, 10, 36);
}

