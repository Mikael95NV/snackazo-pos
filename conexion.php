<?php
// Configuración de conexión a la base de datos en la nube (Clever Cloud)
$host = "bhg7hngmnhc4uitdfqsa-mysql.services.clever-cloud.com";
$user = "uvhg3ezpza8hrur8";
$pass = "V3fQr7epETkQlNORvcsl"; // Tu contraseña recién obtenida
$db   = "bhg7hngmnhc4uitdfqsa";
$port = "3306";

// Crear la conexión
$conexion = mysqli_connect($host, $user, $pass, $db, $port);

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("Error de conexión remota: " . mysqli_connect_error());
}

// Configurar el juego de caracteres a UTF-8 para acentos y Ñs
mysqli_set_charset($conexion, "utf8");

// Si llegas aquí, ¡estás conectado con éxito!
?>