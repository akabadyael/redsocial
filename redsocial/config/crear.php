<?php
//Ver datos que pasan por POST
/*
echo "<pre>";
var_dump($_POST);
echo "<pre>";
*/
// Conectar con la BD
require "conexion.php";

//Definir variables
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$edad = $_POST['edad'];
$nacimiento = $_POST['nacimiento'];
$genero = $_POST['genero'];
$nacionalidad = $_POST['nacionalidad'];
$intereses = "";
$descripcion = $_POST['descripcion'];
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$conf_contrasena = $_POST['conf_contrasena'];
$foto_perfil = "img/$usuario/perfil.jpg";

if (isset($_POST['intereses'])) {
    $intereses = implode (', ', $_POST['intereses']);
}

/*
echo ($nombre. $apellido. $correo. $edad. $nacimiento. $nacionalidad.
 $intereses. $descripcion. $usuario. $contrasena. $conf_contrasena);
*/

//Encriptar contraseña
$passwordHash = password_hash($contrasena, PASSWORD_DEFAULT);

// Consultar si el usuario existe
$consultaUsuario = "SELECT USUARIO FROM usuarios WHERE USUARIO = '$usuario'";
$consultaUsuario = mysqli_query($conexion, $consultaUsuario);
$consultaUsuario = mysqli_fetch_array($consultaUsuario);

if ($consultaUsuario){
    echo "El usuario ya existe";
    echo "<br> <a href='../registro.php'>Intentar de nuevo</a";

} else {
    //echo "el usuario NO existe";
    if ($contrasena == $conf_contrasena) {
    // echo "Las contraseñas son iguales";
    //Insertar datos
    //Crear consulta
$insertar = "INSERT INTO `Usuarios` (`ID`, `NOMBRE`, `APELLIDO`,
`CORREO`, `EDAD`, `NACIMIENTO`, `GENERO`, `NACIONALIDAD`,
 `INTERESES`, `DESCRIPCION`, `USUARIO`, `CONTRASENA`, `FOTO_PERFIL`) 
VALUES (NULL, '$nombre', '$apellido','$correo',
 '$edad', '$nacimiento', '$genero', '$nacionalidad', 
 '$intereses', '$descripcion', '$usuario', '$passwordHash', '$foto_perfil')";

        //Ejecutar la consulta
$insertar = mysqli_query ($conexion, $insertar);

        // Comprobación
if ($insertar){
    mkdir("../img/$usuario");
    copy("../img/default.jpg", "../img/$usuario/perfil.jpg");
    echo "Tu cuenta ha sido creada";
    echo "<br> <a href='../registro.php'>Intentar de nuevo</a>";
} else {
    echo "Tu cuenta no se creó";
}
} else {
        echo "Las contraseñas deben ser iguales";
        echo "<br> <a href='../registro.php'>Intentar de nuevo</a";
    }
}
