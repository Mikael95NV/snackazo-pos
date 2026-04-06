<?php
include 'conexion.php';
$codigo = $_GET['codigo'];

$res = mysqli_query($conexion, "SELECT * FROM productos WHERE codigo = '$codigo' AND stock > 0");
$producto = mysqli_fetch_assoc($res);

if($producto) {
    echo json_encode(['success' => true, 'producto' => $producto]);
} else {
    echo json_encode(['success' => false]);
}
?>