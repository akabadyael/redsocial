<?php
// Realizar conexión
require ('config/conexion.php');

// Validar sesión
include ('config/validarSesion.php');

	include ('plantillas/header.php');
?>

	<main>
		<section id="perfil">
			<img src="<?php echo "$_SESSION[fotoperfil]"; ?>">
			<h1> <?php echo "$_SESSION[usuario]"; ?> </h1>
			<p> <?php echo "$_SESSION[correo]"; ?> </p>
			<p> <?php echo "$_SESSION[edad]"; ?> años </p>
			<p> Fecha de Nacimiento: <?php echo "$_SESSION[nacimiento]"; ?> </p>
			<p> Genero: <?php echo "$_SESSION[genero]"; ?> </p>
			<p> Nacionalidad: <?php echo "$_SESSION[nacionalidad]"; ?> </p>
			<p> Intereses: <?php echo "$_SESSION[intereses]"; ?> </p>
			<p> Descripcion: <?php echo "$_SESSION[descripcion]"; ?> </p>
			<p>ID: YSJ</p>
		</section>

		<section id="amigos">
			<h2>Mis Amigos</h2>
			<?php
			$datosAmigos = "SELECT * FROM usuarios WHERE USUARIO != '$usuario'
			AND ID IN (SELECT ID_USUARIO2 FROM amistad WHERE ID_USUARIO1 = $_SESSION [id]) LIMIT 3";
			$datosAmigos = mysqli_query ($conexion, $datosAmigos);
			while ($registro = mysqli_fetch_array ($datosAmigos)){
			?>
			<div class="amigo">
				<img src=" <?php $registo ['FOTO_PERFIL']?> "height="150">
				<h3><?php echo $registro ['NOMBRE']." ".$registro['APELLIDO'] ?></h3>
				<p><?php echo $registro ['DESCRIPCION'] ?></p>
				<a href="perfilAmigo.php?id=<?php echo $registro['ID']?>" class="boton">Ver Perfil</a>

				</div>
			<?php
			}
			?>

				<section id = "fotos">
				<h2> Fotos </h2>
				<?php
				$misFotos = "SELECT * FROM fotos WHERE ID_USUARIO = $_SESSION[id] LIMIT 3";
				$misFotos = mysqli_query ($conexion, $misFotos);
				while ($registro = mysqli_fetch_array ($misFotos)){
			?>
			<div class = "foto">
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