<?php

echo "<pre>";
var_dump($_FILES);
echo "</pre>";

// Realizar Conexión
require ('conexion.php');

//Validar la sesion
include ('validarSesion.php');

// Crear Variables
$imagen = $_FILES ['imagen'];
$carpetaImagenes = "../img/".$usuario."/";
$nombreImagen = $imagen ['name'];

/*
echo $carpetaImagenes;
echo $nombreImagen;
*/

// Copiar Imagen
move_uploaded_file ($imagen['tmp_name'], $carpetaImagenes.$nombreImagen);

// Crear consulta
$consulta = "INSERT INTO `fotos` (`ID_FOTO`, `ID_USUARIO`, `NOMBRE_FOTO`) VALUES (NULL,'$_SESSION[id]','$nombreImagen')";

//Insertar los datos
$insertar = mysqli_query($conexion, $consulta);

// Comprobación
if ($insertar) {
    echo "La imagen se ha subido con exito";
    echo "<br> <a href='../fotos.php'>Subir otra foto</a>";
} else {
    echo "Ha ocurrido un error";
    echo "<br> <a href='../fotos.php'>Intentar de nuevo</a>";
}

//Cerrar Conexión
mysqli_close($conexion);

