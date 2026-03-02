<?php
$host = "db";
$user = "root";
$password = "root";
$database = "testdb";

$conn = new mysqli($host, $user, $password, $database);

echo "<body style='text-align: center; justify-items: center; align-items: center; flex: 1; background-color: azure;'></body>";

if ($conn->connect_error) {
    echo "<div style='position: static; flex: 1; margin-top: 15%;'><h2>Resultado de la conexion:</h2><p style='color:red;'>❌ Error de conexión a MySQL</p></div>";
} else {
    echo "<div style='position: static; flex: 1; margin-top: 15%;'><h2>Resultado de la conexion:</h2><p style='color:green;'>✅ Conexión exitosa a MySQL</p></div>";
}

$conn->close();
?>