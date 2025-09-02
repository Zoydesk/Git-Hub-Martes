<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
</head>
<body>

    <!-- Encabezado -->
    <header>
        <h1>Mi Tienda Online</h1>
        <nav>
            <a href="index.php">Inicio</a> | 
            <a href="productos.php">Productos</a> | 
            <a href="carrito.php">Carrito</a>
        </nav>
    </header>

    <!-- Sección Carrito -->
    <section class="carrito">
        <h2>Carrito de Compras</h2>

        <!-- Tabla de productos en el carrito -->
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Producto 1</td>
                    <td><input type="number" value="1" min="1"></td>
                    <td>$20.00</td>
                    <td>$20.00</td>
                    <td><button>Eliminar</button></td>
                </tr>
                <tr>
                    <td>Producto 2</td>
                    <td><input type="number" value="1" min="1"></td>
                    <td>$15.00</td>
                    <td>$15.00</td>
                    <td><button>Eliminar</button></td>
                </tr>
                <tr>
                    <td>Producto 3</td>
                    <td><input type="number" value="1" min="1"></td>
                    <td>$30.00</td>
                    <td>$30.00</td>
                    <td><button>Eliminar</button></td>
                </tr>
            </tbody>
        </table>

        <!-- Resumen del carrito -->
        <div class="resumen">
            <p><strong>Total a pagar: $65.00</strong></p>
            <button>Vaciar Carrito</button>
        </div>

        <!-- Botones para continuar -->
        <div class="acciones">
            <button>Seguir Comprando</button>
            <button>Proceder al Pago</button>
        </div>
    </section>

    <!-- Pie de página -->
    <footer>
        <p>&copy; 2025 Mi Tienda Online. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
