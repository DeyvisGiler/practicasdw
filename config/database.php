<?php
// Configuración para XAMPP (entorno local)
$host = 'localhost';        // o '127.0.0.1'
$dbname = 'sistema_usuarios';
$username = 'root';         // Usuario por defecto de XAMPP
$password = '';             // Sin contraseña en XAMPP por defecto
$port = 3306;               // Puerto por defecto de MySQL

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>