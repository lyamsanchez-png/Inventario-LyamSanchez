<?php

require 'conexion.php';

// Consultamos todos los registros de la tabla vendedor.
$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM vendedor ORDER BY id DESC"
);

// Si la consulta falla, detenemos la página.
if (!$resultado) {
    exit('No fue posible consultar los registros de vendedores.');
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vendedores | Mi inventario</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header>
    <h1>Vendedores</h1>
    <p>Mi inventario · Nombre del grupo</p>
</header>

<main>

    <p>
        <a href="index.php">← Volver al inicio</a>
    </p>

    <?php if (isset($_GET['guardado']) && $_GET['guardado'] === '1'): ?>

        <p class="aviso">
            Registro guardado correctamente.
        </p>

    <?php endif; ?>


    <section class="caja">

        <h2>Registrar vendedor</h2>

        <form action="registrar_vendedor.php" method="post">

            <label for="nombre">Nombre</label>
            <input
                id="nombre"
                name="nombre"
                type="text"
                maxlength="50"
                required
            >

            <label for="apellido">Apellido</label>
            <input
                id="apellido"
                name="apellido"
                type="text"
                maxlength="50"
                required
            >

            <label for="contacto">Contacto</label>
            <input
                id="contacto"
                name="contacto"
                type="text"
                maxlength="50"
                required
            >

            <button type="submit">
                Guardar
            </button>

        </form>

    </section>


    <section class="caja">

        <h2>Registros de vendedores</h2>

        <div class="tabla-contenedor">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Contacto</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>

                        <tr>

                            <td>
                                <?= $fila['id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila['nombre']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila['apellido']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila['contacto']) ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>


        <?php if (mysqli_num_rows($resultado) === 0): ?>

            <p>Aún no hay registros de vendedores.</p>

        <?php endif; ?>

    </section>

</main>

</body>

</html>