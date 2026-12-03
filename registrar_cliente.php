<?php

// Este archivo recibe los datos enviados desde cliente.php.

// Solo permite que se ejecute cuando el formulario envía datos por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cliente.php');
    exit;
}

// Incluye la conexión con MariaDB.
require 'conexion.php';

// Recibimos los datos del formulario.
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$correo = trim($_POST['correo'] ?? '');

// Verificamos que los campos no estén vacíos.
if ($nombre === '' || $apellido === '' || $correo === '') {
    exit('Completa todos los campos. <a href="cliente.php">Volver</a>');
}

// Verificamos la longitud de los datos.
// strlen() viene incluido normalmente en PHP y no requiere extensiones adicionales.
if (strlen($nombre) > 50 || strlen($apellido) > 50 || strlen($correo) > 100) {
    exit('Un campo supera la longitud permitida. <a href="cliente.php">Volver</a>');
}

// Preparamos la consulta SQL.
// Los signos ? representan los valores que se enviarán a MariaDB.
$consulta = mysqli_prepare(
    $conexion,
    'INSERT INTO cliente (nombre, apellido, correo) VALUES (?, ?, ?)'
);

// Verificamos que la consulta se haya preparado correctamente.
if (!$consulta) {
    exit('No fue posible preparar el registro. <a href="cliente.php">Volver</a>');
}

// Indicamos que nombre, apellido y correo son textos.
// s = string
mysqli_stmt_bind_param(
    $consulta,
    'sss',
    $nombre,
    $apellido,
    $correo
);

// Ejecutamos el INSERT.
if (!mysqli_stmt_execute($consulta)) {
    exit(
        'No fue posible guardar el registro. ' .
        mysqli_stmt_error($consulta) .
        ' <a href="cliente.php">Volver</a>'
    );
}

// Cerramos la consulta.
mysqli_stmt_close($consulta);

// Cerramos la conexión con MariaDB.
mysqli_close($conexion);

// Regresamos al módulo de clientes.
header('Location: cliente.php?guardado=1');
exit;