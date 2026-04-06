<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario - Snack-azo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --orange: #F38D1F;
            --dark-orange: #d17512;
            --cream: #FDF9F0;
        }
        
        body {
            background-color: var(--cream);
            font-family: 'Poppins', sans-serif;
        }

        h2, .card-title {
            font-family: 'Luckiest Guy', cursive;
            color: var(--orange);
            letter-spacing: 1px;
        }

        .btn-snack {
            background-color: var(--orange);
            color: white;
            font-family: 'Luckiest Guy', cursive;
            border: none;
            box-shadow: 0 4px 0 var(--dark-orange);
            transition: 0.2s;
        }

        .btn-snack:hover {
            background-color: var(--dark-orange);
            color: white;
            transform: translateY(2px);
            box-shadow: 0 2px 0 var(--dark-orange);
        }

        .btn-back {
            background-color: #333;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            text-decoration: none;
            padding: 8px 20px;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #000;
            color: #fff;
            transform: translateX(-5px);
        }

        .card {
            border: 3px solid var(--orange);
            border-radius: 20px;
        }

        .table-dark {
            background-color: var(--orange) !important;
            border-color: var(--orange);
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <a href="index.php" class="btn-back mb-4">← VOLVER AL MENÚ</a>

    <div class="text-center mb-4">
        <img src="imagen (2).png" alt="Logo Snack-azo" style="max-height: 100px;">
        <h2 class="mt-2">📦 Gestión de Productos</h2>
    </div>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title text-center">Nuevo Producto</h5>
                    <form action="guardar_producto.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Código</label>
                            <input type="text" name="codigo" class="form-control" placeholder="Ej. SNACK-01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Ej. Papas Preparadas" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Precio ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" placeholder="0.00" required>
                        </div>
                        <button type="submit" class="btn btn-snack w-100">Guardar en Menú</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Productos Registrados</h5>
                    <div class="table-responsive">
                        <table class="table table-hover mt-3 text-center">
                            <thead class="table-dark text-white">
                                <tr>
                                    <th>Código</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM productos";
                                $resultado = mysqli_query($conexion, $query);
                                while($row = mysqli_fetch_assoc($resultado)) { ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo $row['codigo']; ?></td>
                                        <td><?php echo $row['descripcion']; ?></td>
                                        <td class="text-success fw-bold">$<?php echo number_format($row['precio'], 2); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning fw-bold" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEditar" 
                                                    data-codigo="<?php echo $row['codigo']; ?>"
                                                    data-descripcion="<?php echo $row['descripcion']; ?>"
                                                    data-precio="<?php echo $row['precio']; ?>">
                                                ✏️ Editar
                                            </button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border: 3px solid var(--orange); border-radius: 20px;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarLabel">Editar Información</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="editar_producto.php" method="POST">
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Código (ID Único)</label>
                <input type="text" id="edit_codigo" name="codigo" class="form-control bg-light" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <input type="text" id="edit_descripcion" name="descripcion" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Precio de Venta ($)</label>
                <input type="number" step="0.01" id="edit_precio" name="precio" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-snack">Actualizar Producto</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Esta función detecta cuál botón de editar se presionó y llena el modal con esos datos
    const modalEditar = document.getElementById('modalEditar');
    modalEditar.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        
        // Obtenemos los datos de los atributos data-*
        const codigo = button.getAttribute('data-codigo');
        const descripcion = button.getAttribute('data-descripcion');
        const precio = button.getAttribute('data-precio');

        // Los asignamos a los inputs del formulario dentro del modal
        document.getElementById('edit_codigo').value = codigo;
        document.getElementById('edit_descripcion').value = descripcion;
        document.getElementById('edit_precio').value = precio;
    });
</script>

</body>
</html>