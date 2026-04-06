<?php
include 'conexion.php';

// Recibimos los datos del formulario (ya sin el campo stock)
$codigo = $_POST['codigo'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];

// Insertamos solo los 3 campos necesarios
// Si la columna 'stock' existe en la BD, se llenará con su valor por defecto (0 o NULL)
$sql = "INSERT INTO productos (codigo, descripcion, precio) 
        VALUES ('$codigo', '$descripcion', '$precio')";

if (mysqli_query($conexion, $sql)) {
    // Redirigimos de vuelta al inventario con un mensaje de éxito
    header("Location: inventario.php?success=1");
} else {
    echo "Error en el registro: " . $sql . "<br>" . mysqli_error($conexion);
}

mysqli_close($conexion);
?>