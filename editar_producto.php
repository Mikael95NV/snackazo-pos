<?php
include 'conexion.php';

$codigo = $_POST['codigo'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];

// Usamos el código para encontrar el registro y actualizar descripción y precio
$sql = "UPDATE productos SET 
        descripcion = '$descripcion', 
        precio = '$precio' 
        WHERE codigo = '$codigo'";

if (mysqli_query($conexion, $sql)) {
    header("Location: inventario.php?edit_success=1");
} else {
    echo "Error al actualizar: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>