<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta - Snack-azo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --orange: #F38D1F;
            --dark-orange: #d17512;
            --cream: #FDF9F0;
        }
        body { background-color: var(--cream); font-family: 'Poppins', sans-serif; margin: 0; }
        
        /* Estilos de títulos Cartoon */
        h5, .navbar-brand, .total-box { 
            font-family: 'Luckiest Guy', cursive; 
            color: var(--orange); 
            letter-spacing: 1px;
            margin: 0;
        }

        /* Navbar estilo PC (oscuro, con borde naranja) */
        .navbar { 
            background-color: #333 !important; 
            border-bottom: 4px solid var(--orange); 
            padding: 0.5rem 1rem;
        }
        .navbar-brand { font-size: 1.5rem; display: flex; align-items: center; }

        /* Tarjetas con borde naranja */
        .card { 
            border: 3px solid var(--orange); 
            border-radius: 20px; 
            overflow: hidden;
            background-color: white;
        }
        .card-body { padding: 1rem; }

        /* Contenedor de la Tabla de Ventas */
        .tabla-ventas { 
            max-height: 350px; 
            overflow-y: auto; 
            background: white; 
        }
        @media (min-width: 768px) {
            .tabla-ventas { max-height: 480px; }
        }
        
        /* Caja del Total (Verde, grande) */
        .total-box { font-size: 3rem; color: #27ae60; text-shadow: 1px 1px 0px #000; line-height: 1; }
        @media (min-width: 768px) { .total-box { font-size: 4rem; } }

        /* Botones personalizados estilo Snack-azo */
        .btn-snack {
            background-color: var(--orange);
            color: white;
            font-family: 'Luckiest Guy', cursive;
            border: none;
            box-shadow: 0 4px 0 var(--dark-orange);
            transition: 0.2s;
        }
        .btn-snack:hover { transform: translateY(2px); box-shadow: 0 2px 0 var(--dark-orange); color: white; }

        /* Botón de Pagar (Verde grande) */
        .btn-finalizar {
            background-color: #27ae60;
            color: white;
            font-family: 'Luckiest Guy', cursive;
            font-size: 1.8rem;
            border: none;
            box-shadow: 0 5px 0 #1e8449;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-finalizar:hover { background-color: #1e8449; transform: translateY(2px); color: white; }

        /* Estilos de la Tabla (Encabezado Naranja Fijo) */
        .table-dark-snack { 
            background-color: var(--orange) !important; 
            color: white; 
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .table-dark-snack th { border: none; font-family: 'Luckiest Guy', cursive; letter-spacing: 0.5px;}

        /* Botón de Volver/Atrás (Oscuro) */
        .btn-back {
            background-color: #555;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            text-decoration: none;
            padding: 8px 20px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
        }
        .btn-back:hover { background-color: #000; color: white; transform: translateX(-3px); }

        /* Botón de Inventario (Icono) */
        .btn-inv {
            background-color: #333;
            color: var(--orange);
            border: 2px solid var(--orange);
            border-radius: 10px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: 0.3s;
        }
        .btn-inv:hover { background-color: var(--orange); color: white; transform: rotate(15deg); }

        /* Ajustes para Móvil (Ocultar columna Precio Unitario) */
        @media (max-width: 450px) {
            .col-precio { display: none; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container-fluid px-3 d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="#">
            <img src="imagen (2).png" alt="Logo" style="height: 40px; margin-right: 10px;"> 
            <span class="d-none d-sm-inline">SNACK-AZO</span> POS
        </a>
        
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn-back" title="Volver al Menú Principal">
                <span class="d-none d-sm-inline">← VOLVER</span>
                <span class="d-inline d-sm-none">←</span>
            </a>
            <a href="inventario.php" class="btn-inv" title="Ir a Gestión de Inventario">
                📦
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-3">
    <div class="row g-3">
        
        <div class="col-lg-4 col-md-5 order-2 order-md-1">
            
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="mb-2">🔍 BUSCAR PRODUCTO</h5>
                    <div class="input-group">
                        <input type="text" id="codigo_busqueda" class="form-control form-control-lg fw-bold" placeholder="Escanea código..." autofocus>
                        <button class="btn btn-snack px-3" onclick="buscarProducto()">OK</button>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center p-4">
                    <h5 class="mb-2">TOTAL A PAGAR</h5>
                    <div class="total-box my-2" id="total_venta">$0.00</div>
                    <button class="btn btn-finalizar btn-lg w-100 mt-3 p-3" onclick="finalizarVenta()">
                        💰 PAGAR / FINALIZAR
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7 order-1 order-md-2">
            <div class="card shadow-sm mb-3">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center px-2 mb-2">
                        <h5 class="m-0">🧾 TICKET DE VENTA</h5>
                        <img src="imagen (2).png" alt="Mini Logo" style="height: 30px;">
                    </div>
                    <div class="tabla-ventas p-1">
                        <table class="table table-hover align-middle mb-0" id="tabla_ticket">
                            <thead class="table-dark-snack text-center">
                                <tr>
                                    <th style="width: 10%;">Cant.</th>
                                    <th style="width: 50%;" class="text-start">Producto</th>
                                    <th style="width: 15%;" class="col-precio">Precio</th>
                                    <th style="width: 15%;">Total</th>
                                    <th style="width: 10%;"></th>
                                </tr>
                            </thead>
                            <tbody id="cuerpo_ticket" class="fw-bold text-center" style="font-size: 0.95rem;">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let carrito = [];

document.getElementById('codigo_busqueda').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') buscarProducto();
});

function buscarProducto() {
    let codigo = document.getElementById('codigo_busqueda').value;
    if(!codigo) return;

    fetch(`buscar_producto.php?codigo=${codigo}`)
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            agregarAlCarrito(data.producto);
        } else {
            alert("⚠️ Producto no encontrado en el menú.");
        }
        document.getElementById('codigo_busqueda').value = '';
        document.getElementById('codigo_busqueda').focus();
    });
}

function agregarAlCarrito(prod) {
    let existe = carrito.find(p => p.codigo === prod.codigo);
    if(existe) {
        existe.cantidad++;
    } else {
        carrito.push({...prod, cantidad: 1});
    }
    renderizarTabla();
}

function renderizarTabla() {
    let html = '';
    let total = 0;
    carrito.forEach((p, index) => {
        let subtotal = p.precio * p.cantidad;
        total += subtotal;
        html += `<tr class="border-bottom">
            <td><span class="badge bg-secondary p-2" style="font-size: 1rem;">${p.cantidad}</span></td>
            <td class="text-start" style="min-width: 150px;">${p.descripcion}</td>
            <td class="col-precio">$${parseFloat(p.precio).toFixed(2)}</td>
            <td class="text-success">$${subtotal.toFixed(2)}</td>
            <td class="text-end">
                <button class="btn btn-outline-danger btn-sm fw-bold px-3 py-1" onclick="eliminarDelCarrito(${index})" title="Quitar 1 unidad">
                    &minus;
                </button>
            </td>
        </tr>`;
    });
    document.getElementById('cuerpo_ticket').innerHTML = html;
    document.getElementById('total_venta').innerText = `$${total.toFixed(2)}`;
    
    // Auto-scroll al último producto agregado
    const divTabla = document.querySelector('.tabla-ventas');
    divTabla.scrollTop = divTabla.scrollHeight;
}

function eliminarDelCarrito(index) {
    if(carrito[index].cantidad > 1) {
        carrito[index].cantidad--;
    } else {
        carrito.splice(index, 1);
    }
    renderizarTabla();
}

function finalizarVenta() {
    if(carrito.length === 0) return alert("¡El ticket está vacío! Agrega snacks primero 🍿");

    fetch('procesar_venta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(carrito)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert("¡Venta cobrada con éxito! $$$ 🚀");
            carrito = [];
            renderizarTabla();
        } else {
            alert("⚠️ Error al guardar la venta. Intenta de nuevo.");
        }
    });
}
</script>
</body>
</html>