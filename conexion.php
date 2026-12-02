<?php
require_once __DIR__ . '/env_loader.php';

$host = getenv('DB_HOST') ?: '';
$db   = getenv('DB_NAME') ?: 'plataforma_db';
$user = getenv('DB_USER') ?: '';
$pass = getenv('DB_PASS') ?: '';
$port = (int) (getenv('DB_PORT') ?: 3306);

$conn = mysqli_init();
$conn->ssl_set(NULL, NULL, NULL, NULL, NULL);
if (!$conn->real_connect($host, $user, $pass, $db, $port, NULL, MYSQLI_CLIENT_SSL)) {
    die("Error de conexión a la BD: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");