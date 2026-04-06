<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNACK-A-ZO | Panel de Control</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #F38D1F;
            --dark: #333;
            --cream: #FDF9F0;
        }

        body {
            background-color: var(--cream);
            font-family: 'Poppins', sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .hero-admin {
            padding: 60px 20px;
        }

        .main-logo {
            max-width: 280px;
            filter: drop-shadow(5px 5px 0px rgba(0,0,0,0.1));
            margin-bottom: 20px;
        }

        h1 {
            font-family: 'Luckiest Guy', cursive;
            color: var(--orange);
            font-size: 3.5rem;
            text-shadow: 3px 3px 0px #000;
            margin-bottom: 40px;
        }

        /* Contenedor de los 3 botones */
        .dashboard-grid {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .btn-panel {
            background: white;
            text-decoration: none;
            color: var(--dark);
            width: 250px;
            padding: 40px 20px;
            border-radius: 30px;
            border: 5px solid var(--orange);
            box-shadow: 0 10px 0px var(--orange);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .btn-panel:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 0px #d17512;
            background-color: #fff9f2;
        }

        .btn-panel span.icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }

        .btn-panel span.text {
            font-family: 'Luckiest Guy', cursive;
            font-size: 1.5rem;
            color: var(--dark);
        }

        footer {
            margin-top: 50px;
            color: #888;
            font-size: 0.9rem;
            padding-bottom: 30px;
        }
    </style>
</head>
<body>

    <div class="hero-admin">
        <img src="imagen (2).png" alt="Snack-azo Logo" class="main-logo bounce">
        
        <h1>PANEL DE CONTROL</h1>

        <div class="dashboard-grid">
            
            <a href="ventas.php" class="btn-panel">
                <span class="icon">💰</span>
                <span class="text">VENTAS</span>
            </a>

            <a href="inventario.php" class="btn-panel">
                <span class="icon">📦</span>
                <span class="text">INVENTARIO</span>
            </a>

            <a href="reportes.php" class="btn-panel">
                <span class="icon">📊</span>
                <span class="text">REPORTES</span>
            </a>

        </div>
    </div>

    <footer>
        <p>© <?php echo date("Y"); ?> SNACK-A-ZO SYSTEM - ¡El sabor bajo control!</p>
    </footer>

</body>
</html>