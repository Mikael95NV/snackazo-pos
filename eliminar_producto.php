<?php
include 'conexion.php';

if(isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    
    // Eliminamos el producto usando su código único
    $sql = "DELETE FROM productos WHERE codigo = '$codigo'";
    
    if(mysqli_query($conexion, $sql)) {
        // Redireccionamos de vuelta al inventario
        header("Location: inventario.php");
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
}
?>