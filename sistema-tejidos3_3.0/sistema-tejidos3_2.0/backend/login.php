<?php
include("conexion.php");

$data = json_decode(file_get_contents("php://input"), true);

$correo = $data["correo"];
$pass = $data["pass"];

if(!$correo || !$pass){
    echo json_encode(["tipo" => "error"]);
    exit;
}

// ADMIN
$sql_admin = "SELECT * FROM admin WHERE correo = '$correo'";
$res_admin = $conn->query($sql_admin);

if($res_admin && $res_admin->num_rows > 0){
    $admin = $res_admin->fetch_assoc();

    if(password_verify($pass, $admin["password"])){
        echo json_encode(["tipo" => "admin"]);
        exit;
    }
}

// CLIENTE
$sql_cliente = "SELECT * FROM cliente WHERE correo = '$correo'";
$res_cliente = $conn->query($sql_cliente);

if($res_cliente && $res_cliente->num_rows > 0){
    $cliente = $res_cliente->fetch_assoc();

    if(password_verify($pass, $cliente["password"])){
        echo json_encode([
            "tipo" => "cliente",
            "nombre" => $cliente["nombre"]
        ]);
        exit;
    }
}

// ERROR FINAL
echo json_encode(["tipo" => "error"]);

$conn->close();
?>