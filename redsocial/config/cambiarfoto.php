<?php
/*
echo "<pre>";
var_dump ($_FILES);
echo "</pre>";
*/

// Validar la sesión
include ("validarSesion.php");

// Crear variables
$carpetaImagenes = "../img/".$usuario."/perfil.jpg";
$nombreImagen = $_FILES["fotoPerfil"]["tmp_name"];

/*
echo $carpetaImagenes;
echo $nombreImagen;
*/

// Cambiar Imagen
if (move_uploaded_file($nombreImagen, $carpetaImagenes)) {
echo "La imagen se ha actualizado"
echo "<br> <a href='../fotos.php'> Subir otra foto</a";
} else {
echo "Ha ocurrido un error";
echo "<br> <a href='../fotos.php'> Intentar de nuevo</a";
}