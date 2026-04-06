<?php
include 'conexion.php';
$data = json_decode(file_get_contents('php://input'), true);

if(!empty($data)) {
    // 1. Calcular total
    $total = 0;
    foreach($data as $p) { $total += ($p['precio'] * $p['cantidad']); }

    // 2. Insertar en tabla VENTAS
    mysqli_query($conexion, "INSERT INTO ventas (total_venta) VALUES ($total)");
    $id_venta = mysqli_insert_id($conexion);

    // 3. Insertar detalles y descontar STOCK
    foreach($data as $p) {
        $codigo = $p['codigo'];
        $cant = $p['cantidad'];
        $precio = $p['precio'];

        // Guardar detalle
        mysqli_query($conexion, "INSERT INTO ventas_detalle (id_venta, codigo_producto, cantidad, precio_unitario) 
                                 VALUES ($id_venta, '$codigo', $cant, $precio)");
        
        // Restar del inventario
        mysqli_query($conexion, "UPDATE productos SET stock = stock - $cant WHERE codigo = '$codigo'");
    }

    echo json_encode(['success' => true]);
}
?>