<?php
$host = "localhost";
$user = "root";
$pass = "scomp";
$db = "nova";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Error de conexión");
}
?>