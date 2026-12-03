<?php
require 'conexion.php';
// Ejecutamos la consulta SQL para mostrar los registros.
$resultado = mysqli_query($conexion, 'SELECT * FROM cliente ORDER BY id DESC');
if (!$resultado) { exit('No fue posible consultar los registros.'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clientes | Mi inventario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header><h1>Clientes</h1><p>Mi inventario · Nombre del grupo</p></header>
<main>
    <p><a href="index.php">← Volver al inicio</a></p>
    <?php if (isset($_GET['guardado']) && $_GET['guardado'] === '1'): ?>
        <p class="aviso">Registro guardado correctamente.</p>
    <?php endif; ?>
    <section class="caja">
        <!-- Puedes cambiar este título sin modificar la lógica. -->
        <h2>Registrar cliente</h2>
        <form action="registrar_cliente.php" method="post">
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" type="text" maxlength="50" required>
            <label for="apellido">Apellido</label>
            <input id="apellido" name="apellido" type="text" maxlength="50" required>
            <label for="correo">Correo</label>
            <input id="correo" name="correo" type="email" maxlength="100" required>
            <button type="submit">Guardar</button>
        </form>
    </section>
    <section class="caja">
        <h2>Registros de clientes</h2>
        <div class="tabla-contenedor">
            <table>
                <thead><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Correo</th></tr></thead>
                <tbody>
                <?php // Recorremos los registros obtenidos y escapamos los textos para mostrarlos como texto seguro. ?>
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $fila['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $fila['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $fila['apellido'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $fila['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php if (mysqli_num_rows($resultado) === 0): ?><p>Aún no hay registros.</p><?php endif; ?>
    </section>
</main>
</body>
</html>
