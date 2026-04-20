<?php
include("conexion.php");

$data = json_decode(file_get_contents("php://input"), true);

$cliente = $data["cliente"];
$correo = $data["correo"];
$producto = $data["producto"];
$descripcion = $data["descripcion"];
$cantidad = $data["cantidad"];
$hilo = $data["hilo"];
$fecha = $data["fecha"];

$token = "NOVA-" . time();

// 🔥 BUSCAR ID CLIENTE
$sql = "SELECT id_cliente FROM cliente WHERE correo='$correo'";
$res = $conn->query($sql);

if($res->num_rows == 0){
    echo "Cliente no encontrado";
    exit;
}

$row = $res->fetch_assoc();
$id_cliente = $row["id_cliente"];

// 🔥 INSERTAR PEDIDO
$sql = "INSERT INTO pedido (id_cliente, id_producto, id_hilo, descripcion, cantidad, token, fecha_entrega)
VALUES ($id_cliente, 1, 1, '$descripcion', $cantidad, '$token', '$fecha')";

if($conn->query($sql)){
    echo json_encode([
        "ok" => true,
        "token" => $token
    ]);
}else{
    echo "Error";
}

$conn->close();
?>