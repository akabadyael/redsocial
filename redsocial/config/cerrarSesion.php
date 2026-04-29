<?php
session_start();

// Vaciar la sesión
$_SESSION = array();

// Cerrar sesión
session_destroy();
header ('Location: ../index.php')
