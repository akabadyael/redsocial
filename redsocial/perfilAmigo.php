<?php
// Obtener ID
$id = $_GET ['id'];

// Realizar conexión
require ('config/conexion.php');

// Validar sesión
include ('config/validarSesion.php');

// Realizar consulta
$datos = mysqli_query($conexion, "SELECT * FROM usuarios WHERE ID = ${id}");
$datos = mysqli_fetch_assoc($datos);

	include ('plantillas/header.php');
?>

	<main>
		<section id="perfil">
			<img src="<?php echo "$datos [FOTO_PERFIL]"; ?>">
			<h1> <?php echo "$datos [USUARIO]"; ?> </h1>
			<p> <?php echo "$datos[NOMBRE]"." "."$datos[APELLIDO]"; ?> </p>
			<p> <?php echo "$datos[DESCRIPCION]"; ?> </p>
			<p> <?php echo "$datos[INTERESES]"; ?> </p>
			</section>


			<section id = "fotos">
				<h2> Fotos </h2>
				<?php
				$misFotos = "SELECT * FROM fotos WHERE ID_USUARIO = ${id}";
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