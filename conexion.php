<?php
// ---------------------------------------------------------------
// Elige el tipo de base de datos:
//   'mysql'  -> MySQL con DBngin (o MAMP, Laragon, etc.)
//   'sqlite' -> no requiere instalar nada; crea el archivo practica.sqlite
// ---------------------------------------------------------------
$driver = 'mysql';

// Datos para MySQL (DBngin: usuario root y contraseña vacía)
$host    = '127.0.0.1';   // usa 127.0.0.1, no 'localhost'
$puerto  = '3306';
$db      = 'practica_php';
$usuario = 'root';
$clave   = '';

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    if ($driver === 'sqlite') {
        $pdo = new PDO('sqlite:' . __DIR__ . '/practica.sqlite', null, null, $opciones);
        // Crea la tabla automáticamente la primera vez
        $pdo->exec('CREATE TABLE IF NOT EXISTS usuarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            apellido TEXT NOT NULL,
            correo TEXT NOT NULL,
            telefono TEXT DEFAULT NULL,
            mensaje TEXT DEFAULT NULL,
            creado_en TEXT DEFAULT CURRENT_TIMESTAMP
        )');
    } else {
        $dsn = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";
        $pdo = new PDO($dsn, $usuario, $clave, $opciones);
    }
} catch (PDOException $e) {
    http_response_code(500);
    die('Error de conexión a la base de datos. Revisa conexion.php y que DBngin esté iniciado.');
}
