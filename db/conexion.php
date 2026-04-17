<?php
// Configuración de los datos de XAMPP por defecto
$host = "localhost";
$user = "root";       // XAMPP usa 'root' por defecto
$password = "";       // XAMPP no tiene contraseña por defecto
$dbname = "sistema_visitantes_db";

// Creamos la conexión usando MySQLi
$conexion = new mysqli($host, $user, $password, $dbname);

// Verificamos si hay algún error en la conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Opcional: Descomenta la siguiente línea temporalmente para probar que funciona
//echo "¡Conexión exitosa a la base de datos!";
?>