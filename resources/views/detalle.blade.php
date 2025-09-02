<?php
// Este archivo es un detalle de producto estático para un producto aleatorio.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Fuentes y base */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
        }

        /* Encabezado */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 20px;
        }

        header .logo img {
            max-width: 150px;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* Detalle de Producto */
        .detalle-producto {
            display: flex;
            justify-content: space-around;
            padding: 50px 20px;
            background-color: white;
        }

        .detalle-producto img {
            max-width: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .detalle-info {
            max-width: 500px;
            margin-left: 30px;
        }

        .detalle-info h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        .detalle-info p {
            color: #555;
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .detalle-info .precio {
            font-size: 1.5em;
            color: #ff6f61;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .detalle-info .btn-primary {
            padding: 12px 30px;
            background-color: #ff6f61;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }

        .detalle-info .btn-primary:hover {
            background-color: #e55a4e;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <img src="https://via.placeholder.com/150x50.png?text=Mi+Tienda" alt="Logo de la tienda">
        </div>
        <nav>
            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="#">Productos</a></li>
                <li><a href="#">Nosotros</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <section class="detalle-producto">
        <img src="https://via.placeholder.com/400x400.png" alt="Producto Aleatorio">
        <div class="detalle-info">
            <h1>Producto Aleatorio</h1>
            <p>Este es un producto de ejemplo, con una breve descripción de lo que ofrece. Es ideal para quienes buscan calidad y buen precio en sus compras.</p>
            <div class="precio">$99.99</div>
            <a href="#" class="btn-primary">Agregar al carrito</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Mi Tienda Online. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
