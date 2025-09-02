<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos - Mi Tienda Online</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Estilo base */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        /* Encabezado */
        header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Sección de productos */
        .productos {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .producto {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
            padding: 20px;
        }

        .producto img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease-in-out;
        }

        .producto img:hover {
            transform: scale(1.1);
        }

        .producto h3 {
            font-size: 1.8em;
            margin-top: 15px;
        }

        .producto p {
            font-size: 1.1em;
            color: #555;
            margin-top: 10px;
        }

        .producto .precio {
            font-size: 1.5em;
            color: #e55a4e;
            margin-top: 10px;
        }

        .producto button {
            background-color: #ff6f61;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1.1em;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            transition: background-color 0.3s ease;
        }

        .producto button:hover {
            background-color: #e55a4e;
        }

        /* Pie de página */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0;
            position: absolute;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- Encabezado -->
    <header>
        <h1>Mi Tienda Online</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="carrito.php">Carrito</a>
        </nav>
    </header>

    <!-- Sección Lista de Productos -->
    <section class="productos">
        <div class="producto">
            <img src="https://via.placeholder.com/300x200.png?text=Smartphone" alt="Smartphone">
            <h3>Smartphone Galaxy Z</h3>
            <p>Un smartphone de alta gama con cámara de 108MP y pantalla OLED de 6.7 pulgadas.</p>
            <p class="precio">$899.99</p>
            <button>Agregar al carrito</button>
        </div>

        <div class="producto">
            <img src="https://via.placeholder.com/300x200.png?text=Laptop" alt="Laptop">
            <h3>Laptop Dell XPS 13</h3>
            <p>Laptop ultra ligera y rápida, ideal para profesionales y estudiantes. Con procesador Intel i7.</p>
            <p class="precio">$1,199.00</p>
            <button>Agregar al carrito</button>
        </div>

        <div class="producto">
            <img src="https://via.placeholder.com/300x200.png?text=Auriculares" alt="Auriculares">
            <h3>Auriculares Sony WH-1000XM4</h3>
            <p>Auriculares inalámbricos con cancelación de ruido y hasta 30 horas de autonomía.</p>
            <p class="precio">$349.99</p>
            <button>Agregar al carrito</button>
        </div>

        <div class="producto">
            <img src="https://via.placeholder.com/300x200.png?text=Smartwatch" alt="Smartwatch">
            <h3>Smartwatch Garmin Fenix 6</h3>
            <p>Reloj inteligente con GPS integrado, resistencia al agua y seguimiento avanzado de salud.</p>
            <p class="precio">$499.00</p>
            <button>Agregar al carrito</button>
        </div>

        <div class="producto">
            <img src="https://via.placeholder.com/300x200.png?text=Tableta" alt="Tableta">
            <h3>Tableta Apple iPad Pro</h3>
            <p>Tableta potente con procesador M1, ideal para trabajo creativo y entretenimiento.</p>
            <p class="precio">$799.99</p>
            <button>Agregar al carrito</button>
        </div>

        <div class="producto">
            <img src="https://via.placeholder.com/300x200.png?text=Console" alt="Consola">
            <h3>PlayStation 5</h3>
            <p>Consola de videojuegos de última generación con soporte para 4K y retrocompatibilidad.</p>
            <p class="precio">$499.99</p>
            <button>Agregar al carrito</button>
        </div>
    </section>

    <!-- Pie de página -->
    <footer>
        <p>&copy; 2025 Mi Tienda Online. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
