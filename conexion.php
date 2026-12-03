<?php

// Datos para conectarse a MariaDB.
$servidor = 'localhost';
$usuario_bd = 'estudiante';
$clave_bd = '2222';
$nombre_bd = 'inventario';

// Conecta PHP con la base de datos.
mysqli_report(MYSQLI_REPORT_OFF);
$conexion = mysqli_connect($servidor, $usuario_bd, $clave_bd, $nombre_bd);

// Verifica si la conexión funcionó.
if (!$conexion) {
    exit('No fue posible conectar con la base de datos. Revisa conexion.php.');
}

// Permite trabajar correctamente con tildes y ñ.
mysqli_set_charset($conexion, 'utf8mb4');