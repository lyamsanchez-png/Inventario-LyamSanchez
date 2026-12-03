<?php

// Este archivo recibe los datos enviados desde vendedor.php.

// Solo permitimos que se ejecute mediante el formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: vendedor.php');
    exit;
}

// Incluimos la conexión con MariaDB.
require 'conexion.php';

// Recibimos los datos del formulario.
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$contacto = trim($_POST['contacto'] ?? '');

// Verificamos que todos los campos estén completos.
if (
    $nombre === '' ||
    $apellido === '' ||
    $contacto === ''
) {
    exit('Completa todos los campos.');
}

// Verificamos la longitud de los datos según la tabla vendedor.
if (
    strlen($nombre) > 50 ||
    strlen($apellido) > 50 ||
    strlen($contacto) > 50
) {
    exit('Un campo supera la longitud permitida.');
}

// Preparamos la consulta para insertar el nuevo vendedor.
$consulta = mysqli_prepare(
    $conexion,
    "INSERT INTO vendedor (nombre, apellido, contacto)
     VALUES (?, ?, ?)"
);

// Verificamos que la consulta se haya preparado correctamente.
if (!$consulta) {
    exit('No fue posible preparar el registro.');
}

// Asociamos las variables con los signos ? de la consulta.
// s = texto
mysqli_stmt_bind_param(
    $consulta,
    'sss',
    $nombre,
    $apellido,
    $contacto
);

// Ejecutamos la consulta y guardamos el registro.
if (!mysqli_stmt_execute($consulta)) {
    exit('No fue posible guardar el registro.');
}

// Cerramos la consulta.
mysqli_stmt_close($consulta);

// Cerramos la conexión con MariaDB.
mysqli_close($conexion);

// Regresamos a vendedor.php.
header('Location: vendedor.php?guardado=1');
exit;