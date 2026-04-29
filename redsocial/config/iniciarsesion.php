<?php
//CONECTAR A LA BD
require "conexion.php";

// Iniciar sesion
session_start();
$_SESSION['login'] = false; 

// Declarar variables
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// Consultar si el usuario existe
$consultaUsuario = "SELECT * from usuarios WHERE USUARIO = '$usuario'";
$consultaUsuario = mysqli_query($conexion, $consultaUsuario);
$consultaUsuario = mysqli_fetch_array($consultaUsuario);

if ($consultaUsuario){
    //echo "El usuario SI EXISTE";
    if (password_verify($contrasena,$consultaUsuario['CONTRASENA'
    ])){ 
         //echo"Contrseña CORRECTA";
        $_SESSION['login'] = true; 
        $_SESSION['id'] = $consultaUsuario['ID'];
        $_SESSION['usuario'] = $consultaUsuario['USUARIO'];
        $_SESSION['nombre'] = $consultaUsuario['NOMBRE'];
        $_SESSION['apellido'] = $consultaUsuario['APELLIDO'];
        $_SESSION['correo'] = $consultaUsuario['CORREO'];
        $_SESSION['edad'] = $consultaUsuario['EDAD'];
        $_SESSION['nacimiento'] = $consultaUsuario['NACIMIENTO'];
        $_SESSION['genero'] = $consultaUsuario['GENERO'];
        $_SESSION['nacionalidad'] = $consultaUsuario['NACIONALIDAD'];
        $_SESSION['intereses'] = $consultaUsuario['INTERESES'];
        $_SESSION['descripcion'] = $consultaUsuario['DESCRIPCION'];
        $_SESSION['fotoperfil'] = $consultaUsuario['FOTO_PERFIL'];
        header ('Location: ../2perfil.php');
    } else {
        echo "Contraseña INCORRECTA";
        echo "<br> <a href=='../index.php'>Intentar de nuevo</a>";
    }
} else {
    echo "El usuario NO EXISTE";
    echo "<br> <a href=='../index.php'>Intentar de nuevo</a>";
}

//Cerrar la conexion 
mysqli_close($conexion);