<?php
session_start();
$login = $_SESSION['login'];

if ($login){
    $usuario = $_SESSION['usuario'];
} else {
    header ('Location: index.php');
}