<?php
// Este archivo no tiene funcionalidad dinámica, solo la estructura HTML.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Tienda Online</title>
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

        /* Hero Section */
        .hero {
            background-color: #333;
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .hero .btn-primary {
            padding: 10px 20px;
            background-color: #ff6f61;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .hero .btn-primary:hover {
            background-color: #e55a4e;
        }

        /* Productos */
        .productos {
            text-align: center;
            padding: 50px 20px;
        }

        .productos h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
        }

        .product-grid {
            display: flex;
            justify-content: space-around;
            gap: 30px;
        }

        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 250px;
            padding: 20px;
            text-align: center;
        }

        .product-card img {
            max-width: 100%;
            border-radius: 8px;
        }

        .product-card h3 {
            font-size: 1.5em;
            margin-top: 15px;
        }

        .product-card p {
            margin-top: 10px;
            color: #555;
        }

        .product-card .btn-secondary {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .product-card .btn-secondary:hover {
            background-color: #555;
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

    <section class="hero">
        <div class="hero-content">
            <h1>Bienvenido a Mi Tienda Online</h1>
            <p>Descubre los mejores productos al mejor precio.</p>
            <a href="#" class="btn-primary">Ver Productos</a>
        </div>
    </section>

    <section class="productos">
        <h2>Productos Destacados</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="https://via.placeholder.com/200x200.png" alt="Producto 1">
                <h3>Producto 1</h3>
                <p>Descripción breve del producto 1.</p>
                <a href="#" class="btn-secondary">Ver más</a>
            </div>
            <div class="product-card">
                <img src="https://via.placeholder.com/200x200.png" alt="Producto 2">
                <h3>Producto 2</h3>
                <p>Descripción breve del producto 2.</p>
                <a href="#" class="btn-secondary">Ver más</a>
            </div>
            <div class="product-card">
                <img src="https://via.placeholder.com/200x200.png" alt="Producto 3">
                <h3>Producto 3</h3>
                <p>Descripción breve del producto 3.</p>
                <a href="#" class="btn-secondary">Ver más</a>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Mi Tienda Online. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
