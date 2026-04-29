<?php
// Obtener ID
$id = $_GET['id'];

//echo $id;

// Realizar conexion
require ('conexion.php');

//Validar la sesión
include ('validarSesion.php');

// Realizar la consulta
$consulta = "INSERT INTO amistad (ID_USUARIO1; ID_USUARIO2) VALUES ('$_SESSION[id]', '$id')";

//Insertar datos
$insertar = mysqli_query($conexion, $consulta);

// Comprobación
if ($insertar) {
    echo "Ahora tienes un nuevo amigo";
    echo "<br> <a href='../buscar.php'> Buscar más amigos</a>";
} else {
    echo "Hubo un error";
    echo "<br> <a href='../buscar.php'>Intentar de nuevo</a>";
}