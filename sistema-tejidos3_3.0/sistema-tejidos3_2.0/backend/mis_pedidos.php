<?php
include("conexion.php");

$correo = $_GET["correo"];

$sql = "SELECT p.* FROM pedido p
JOIN cliente c ON p.id_cliente = c.id_cliente
WHERE c.correo = '$correo'";

$res = $conn->query($sql);

$datos = [];

while($row = $res->fetch_assoc()){
    $datos[] = $row;
}

echo json_encode($datos);

$conn->close();
?>