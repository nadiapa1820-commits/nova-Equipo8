<?php
include("conexion.php");

// Obtener datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Variables
$nombre = $data["nombre"];
$correo = $data["correo"];
$telefono = $data["telefono"];
$password = $data["pass"];

// VALIDACIÓN BACKEND
if(!$nombre || !$correo || !$telefono || !$password){
    echo "❌ Datos incompletos";
    exit;
}

// 🔐 Encriptar contraseña (MUY IMPORTANTE)
$password = password_hash($password, PASSWORD_DEFAULT);

// INSERTAR (AQUÍ ESTÁ EL CAMBIO IMPORTANTE)
$sql = "INSERT INTO cliente (nombre, correo, telefono, password)
        VALUES ('$nombre', '$correo', '$telefono', '$password')";

if($conn->query($sql)){
    echo "✅ Registro exitoso";
}else{
    echo "❌ Error al registrar";
}

$conn->close();
?>