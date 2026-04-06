<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes Snack-azo | Concentrado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --orange: #F38D1F; --cream: #FDF9F0; }
        body { background-color: var(--cream); font-family: 'Poppins', sans-serif; }
        h2, h5 { font-family: 'Luckiest Guy', cursive; color: var(--orange); }
        .card { border: 3px solid var(--orange); border-radius: 20px; background: white; }
        .stat-value { font-size: 2.5rem; font-weight: bold; color: #27ae60; }
        .btn-back { background: #333; color: white; border-radius: 10px; text-decoration: none; padding: 8px 20px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <img src="imagen (2).png" alt="Logo" style="height: 50px; margin-right: 15px;">
            <h2 class="m-0">CONCENTRADO DE VENTAS</h2>
        </div>
        <a href="index.php" class="btn-back">← VOLVER AL MENÚ</a>
    </div>

    <div class="row text-center mb-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-4">
                <h5>VENTAS DE HOY 📅</h5>
                <?php
                $hoy = date('Y-m-d');
                // Cambiado: total -> total_venta | fecha -> fecha_venta
                $q_hoy = "SELECT SUM(total_venta) as total_hoy FROM ventas WHERE DATE(fecha_venta) = '$hoy'";
                $res_hoy = mysqli_query($conexion, $q_hoy);
                $data_hoy = mysqli_fetch_assoc($res_hoy);
                $total_hoy = $data_hoy['total_hoy'] ?? 0;
                ?>
                <div class="stat-value">$<?php echo number_format($total_hoy, 2); ?></div>
            </div>
        </div>
        
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-4">
                <h5>VENTAS DEL MES 📊</h5>
                <?php
                $mes = date('m'); $anio = date('Y');
                // Cambiado: total -> total_venta | fecha -> fecha_venta
                $q_mes = "SELECT SUM(total_venta) as total_mes FROM ventas WHERE MONTH(fecha_venta) = '$mes' AND YEAR(fecha_venta) = '$anio'";
                $res_mes = mysqli_query($conexion, $q_mes);
                $data_mes = mysqli_fetch_assoc($res_mes);
                $total_mes = $data_mes['total_mes'] ?? 0;
                ?>
                <div class="stat-value" style="color: var(--orange);">$<?php echo number_format($total_mes, 2); ?></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Últimos Movimientos</h5>
            <table class="table table-hover">
                <thead style="background: var(--orange); color: white;">
                    <tr>
                        <th>ID Venta</th>
                        <th>Fecha y Hora</th>
                        <th>Total Cobrado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_detalle = "SELECT * FROM ventas ORDER BY fecha_venta DESC LIMIT 10";
                    $res_detalle = mysqli_query($conexion, $q_detalle);
                    while($v = mysqli_fetch_assoc($res_detalle)) {
                        echo "<tr>
                                <td>#{$v['id_venta']}</td>
                                <td>{$v['fecha_venta']}</td>
                                <td class='fw-bold text-success'>\${$v['total_venta']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>