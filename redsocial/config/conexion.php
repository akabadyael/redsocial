<?php
// Declarar variables
$servidor = "127.0.0.1";
$usuario = "root";
$contrasena = "";
$DB = "red_social";

//Crear la conexión
$conexion = mysqli_connect($servidor, $usuario, $contrasena, $DB);

//Comoprobar conexión
/*
if ($conexion) {
    echo "Se conecto";
} else {
    echo "No se conecto";
}
*/

if(mysqli_connect_errno()){
    echo "Error, no se pudo conectar" . mysqli_connect_error ();
    exit();
}