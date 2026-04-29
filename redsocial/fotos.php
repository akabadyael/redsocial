<?php
// Realizar conexión
require ('config/conexion.php');

//Validar la sesión
include ('config/validasesion.php');

	include ('plantillas/header.php');
?>

	<main>
		<section id="perfil">
		<img src="<?php echo "$_SESSION[fotoperfil]"; ?>">
		<h1> <?php echo "$_SESSION[usuario]"; ?> </h1>
		<form method="POST" action="config/cambiarFoto.php" enctype="
		multipart/form-data">
			<label for="fotoperfil">Cambiar foto de perfil</label>
			<input type="file" name="fotoPerfil" id="fotoPerfil" 
			accept=".jpg, .jpeg, .png" required>
			<input type="submit" value="Cambiar">
		</form>
		</section>

		<section id="fotos">
			<h2>Mis Fotos</h2>

			<form method="POST" action="config/subirfoto.php" enctype="multipart/form-data">
				<label for="imagen">Subir imagen</label>
				<input type="file" name="imagen" id="imagen" accept=".jpg, .jpeg, .png" required>
				<input type="submit" value="Subir">
			</form>

			<br><br>
			
			<?php
			    $misFotos = "SELECT * FROM fotos WHERE ID_USUARIO = $_SESSION[id] LIMIT 3 ";
				$misFotos= mysqli_query ($conexion,$misFotos);
				while ($registro = mysqli_fetch_array($misFotos)) {
			?>
			<div class="foto">
			<a href="<?php echo "img/" .$usuario."/".$registro
			['NOMBRE _FOTO']; ?>" target="_blank"><img src= "<?php echo
			"img/" .$usuario."/".$registro[' NOMBRE_FOTO']; ?>"></a>
			
			</div>
			<?php
			}
			?>

		</section>
	</main>

<?php
	include ('plantillas/footer.php');
?>