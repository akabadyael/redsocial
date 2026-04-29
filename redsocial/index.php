<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Red Social</title>
	<link rel="stylesheet" type="text/css" href="css/normalize.css">
	<link rel="stylesheet" type="text/css" href="css/estilos.css">
</head>
<body>
	<header>
		<div class="logo">
			<img src="img/logo.jpg" alt="logotipo">
		</div>
	</header>

	<main>
		<form method="POST" action="config/iniciarSesion.php">
			<fieldset>
				<legend>Iniciar Sesión</legend>

				<label for="usuario">Usuario:</label>
				<input type="text" id="usuario" placeholder="Ingresa tu usuario" name="usuario">
				<br>
				<label for="contrasena">Contraseña:</label>
				<input type="password" id="contrasena" placeholder="Ingresa tu contraseña" name="contrasena">
			</fieldset>
			<br>
			<input type="submit" value="Iniciar sesión">
		</form>
		<br>
		<a href="registro.php">Crear Cuenta</a>
	</main>

<?php
	include ('plantillas/footer.php');
?>